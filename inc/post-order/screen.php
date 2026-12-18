<?php
/**
 * inc/post-order/screen.php: Posts, Order in subjects (3.0.345).
 *
 * Three tabs in the Theme Options dress:
 *   Order     pick a subject or tag, drag its articles into order (or move
 *             them with the arrow buttons), switch the order on for readers.
 *   Subjects  every term that has an order, shown or waiting.
 *   Settings  which taxonomies can be ordered, where a new article goes,
 *             and clearing every order.
 *
 * Styles: assets/css/admin-options.css and assets/css/post-order-admin.css.
 * Script: assets/js/post-order-admin.js (with WordPress's own sortable).
 *
 * @package Bismika_Allahuma
 * @since   3.0.345
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_ORDER_PAGE = 'bismika-post-order';

/** Who may set an order: editors. Settings need an administrator. */
function bismika_order_cap() {
	return 'edit_others_posts';
}

function bismika_order_tabs() {
	$tabs = array(
		'order'    => __( 'Order', 'bismika' ),
		'subjects' => __( 'Subjects', 'bismika' ),
	);
	if ( current_user_can( 'manage_options' ) ) {
		$tabs['settings'] = __( 'Settings', 'bismika' );
	}
	return $tabs;
}

function bismika_order_url( array $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => BISMIKA_ORDER_PAGE ), $args ), admin_url( 'edit.php' ) );
}

add_action( 'admin_menu', static function () {
	add_posts_page( __( 'Order in subjects', 'bismika' ), __( 'Order in subjects', 'bismika' ), bismika_order_cap(), BISMIKA_ORDER_PAGE, 'bismika_order_render' );
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
	if ( 'posts_page_' . BISMIKA_ORDER_PAGE !== $hook ) {
		return;
	}
	wp_enqueue_style( 'bismika-admin-options', BISMIKA_URI . '/assets/css/admin-options.css', array(), BISMIKA_VERSION );
	if ( function_exists( 'bismika_colours' ) ) {
		$c = bismika_colours();
		wp_add_inline_style( 'bismika-admin-options', sprintf( '.ba-options-wrap{--ba-deep:%1$s;--ba-accent:%2$s;--ba-light:%3$s;--ba-text:%4$s}', $c['dark'], $c['accent'], $c['light'], $c['text'] ) );
	}
	wp_enqueue_style( 'bismika-post-order-admin', BISMIKA_URI . '/assets/css/post-order-admin.css', array( 'bismika-admin-options' ), BISMIKA_VERSION );
	wp_enqueue_script( 'bismika-post-order-admin', BISMIKA_URI . '/assets/js/post-order-admin.js', array( 'jquery', 'jquery-ui-sortable' ), BISMIKA_VERSION, true );
	wp_localize_script( 'bismika-post-order-admin', 'bismikaOrder', array(
		'unsaved' => __( 'Unsaved changes', 'bismika' ),
		'saved'   => __( 'Order saved', 'bismika' ),
		'leave'   => __( 'The new order is not saved yet.', 'bismika' ),
		'clear'   => __( 'Clear every order on the site? Subject pages go back to newest first.', 'bismika' ),
		'moved'   => __( 'Moved to position %d.', 'bismika' ),
	) );
} );

/* ---------------------------------------------------------------
 * Saving
 * ------------------------------------------------------------- */
add_action( 'admin_init', static function () {
	if ( empty( $_POST['bismika_order_action'] ) ) {
		return;
	}
	$action = sanitize_key( wp_unslash( $_POST['bismika_order_action'] ) );
	check_admin_referer( 'bismika_order_' . $action );

	if ( 'save' === $action ) {
		if ( ! current_user_can( bismika_order_cap() ) ) {
			wp_die( esc_html__( 'You may not set the order of articles.', 'bismika' ), 403 );
		}
		$term = get_term( isset( $_POST['term'] ) ? absint( $_POST['term'] ) : 0 );
		if ( ! $term instanceof WP_Term || ! in_array( $term->taxonomy, bismika_order_taxonomies(), true ) ) {
			wp_die( esc_html__( 'That subject cannot be ordered.', 'bismika' ), 400 );
		}
		$raw  = isset( $_POST['order'] ) ? sanitize_text_field( wp_unslash( $_POST['order'] ) ) : '';
		$ids  = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
		$seq  = bismika_order_sequence( $term, bismika_order_statuses() );
		/* Only articles filed under the term are kept, in the order sent; any the form missed follow. */
		$ids  = array_values( array_intersect( array_unique( $ids ), $seq ) );
		$ids  = array_merge( $ids, array_values( array_diff( $seq, $ids ) ) );
		bismika_order_store( $term->term_id, $ids );
		if ( ! empty( $_POST['shown'] ) ) {
			update_term_meta( $term->term_id, BISMIKA_ORDER_ON, 1 );
		} else {
			delete_term_meta( $term->term_id, BISMIKA_ORDER_ON );
		}
		set_transient( 'bismika_order_notice_' . get_current_user_id(), 'saved', 30 );
		wp_safe_redirect( bismika_order_url( array( 'tab' => 'order', 'term' => $term->term_id ) ) );
		exit;
	}

	if ( 'reset' === $action ) {
		if ( ! current_user_can( bismika_order_cap() ) ) {
			wp_die( esc_html__( 'You may not set the order of articles.', 'bismika' ), 403 );
		}
		$term_id = isset( $_POST['term'] ) ? absint( $_POST['term'] ) : 0;
		bismika_order_store( $term_id, array() );
		delete_term_meta( $term_id, BISMIKA_ORDER_ON );
		set_transient( 'bismika_order_notice_' . get_current_user_id(), 'reset', 30 );
		wp_safe_redirect( bismika_order_url( array( 'tab' => 'order', 'term' => $term_id ) ) );
		exit;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Only an administrator may change these settings.', 'bismika' ), 403 );
	}

	if ( 'settings' === $action ) {
		$avail = array_keys( bismika_order_available_taxonomies() );
		$taxes = isset( $_POST['taxonomies'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['taxonomies'] ) ) : array();
		update_option( BISMIKA_ORDER_OPTION, array(
			'taxonomies' => array_values( array_intersect( $taxes, $avail ) ),
			'new'        => isset( $_POST['new'] ) && 'last' === $_POST['new'] ? 'last' : 'first',
		), false );
		set_transient( 'bismika_order_notice_' . get_current_user_id(), 'settings', 30 );
		wp_safe_redirect( bismika_order_url( array( 'tab' => 'settings' ) ) );
		exit;
	}

	if ( 'clear' === $action && ! empty( $_POST['confirm'] ) ) {
		global $wpdb;
		$terms = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT term_id FROM {$wpdb->termmeta} WHERE meta_key IN (%s, %s)", BISMIKA_ORDER_META, BISMIKA_ORDER_ON ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		foreach ( $terms as $term_id ) {
			bismika_order_store( (int) $term_id, array() );
			delete_term_meta( (int) $term_id, BISMIKA_ORDER_ON );
		}
		set_transient( 'bismika_order_notice_' . get_current_user_id(), 'cleared', 30 );
		wp_safe_redirect( bismika_order_url( array( 'tab' => 'settings' ) ) );
		exit;
	}
	wp_safe_redirect( bismika_order_url( array( 'tab' => 'settings' ) ) );
	exit;
} );

/* ---------------------------------------------------------------
 * Screen
 * ------------------------------------------------------------- */

/** Terms that hold an order, shown or not. */
function bismika_order_terms_with_order() {
	global $wpdb;
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT term_id FROM {$wpdb->termmeta} WHERE meta_key = %s", BISMIKA_ORDER_META ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$out = array();
	foreach ( $ids as $id ) {
		$t = get_term( (int) $id );
		if ( $t instanceof WP_Term ) {
			$out[] = $t;
		}
	}
	usort( $out, static function ( $a, $b ) {
		return strcasecmp( $a->name, $b->name );
	} );
	return $out;
}

function bismika_order_render() {
	if ( ! current_user_can( bismika_order_cap() ) ) {
		return;
	}
	$tabs   = bismika_order_tabs();
	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'order'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$active = isset( $tabs[ $active ] ) ? $active : 'order';
	$notice = get_transient( 'bismika_order_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'bismika_order_notice_' . get_current_user_id() );
	}
	$notices = array(
		'saved'    => __( 'Order saved.', 'bismika' ),
		'reset'    => __( 'Order removed: the subject lists its articles newest first.', 'bismika' ),
		'settings' => __( 'Settings saved.', 'bismika' ),
		'cleared'  => __( 'Every order cleared.', 'bismika' ),
	);
	?>
	<div class="wrap ba-options-wrap bismika-order-wrap">
		<div class="ba-options-header">
			<div class="ba-options-brand">
				<?php if ( defined( 'BISMIKA_LOGO_URL' ) ) : ?><img src="<?php echo esc_url( BISMIKA_LOGO_URL ); ?>" alt="" width="40" height="40"><?php endif; ?>
				<div>
					<h1><?php esc_html_e( 'Order in subjects', 'bismika' ); ?></h1>
					<p><?php esc_html_e( 'Set the order in which a subject or tag page lists its articles.', 'bismika' ); ?></p>
				</div>
			</div>
			<span class="ba-options-version">v<?php echo esc_html( BISMIKA_VERSION ); ?></span>
		</div>
		<hr class="wp-header-end">
		<?php if ( ! bismika_order_enabled() ) : ?>
			<div class="ba-status ba-status--warning"><p><?php esc_html_e( 'The separate plugin ReOrder Posts within Categories is still on, so the theme’s order waits. The next administrator page copies its orders here and switches it off.', 'bismika' ); ?></p></div>
		<?php endif; ?>
		<?php if ( $notice && isset( $notices[ $notice ] ) ) : ?>
			<div class="ba-notice ba-notice-success" role="status"><p><?php echo esc_html( $notices[ $notice ] ); ?></p></div>
		<?php endif; ?>
		<div class="ba-options-body">
			<nav class="ba-tabs" aria-label="<?php esc_attr_e( 'Sections', 'bismika' ); ?>">
				<?php foreach ( $tabs as $slug => $label ) : ?>
					<a class="ba-tab<?php echo $slug === $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( bismika_order_url( array( 'tab' => $slug ) ) ); ?>"<?php echo $slug === $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php
			if ( 'subjects' === $active ) {
				bismika_order_render_subjects();
			} elseif ( 'settings' === $active ) {
				bismika_order_render_settings();
			} else {
				bismika_order_render_order();
			}
			?>
		</div>
	</div>
	<?php
}

/** The Order tab. */
function bismika_order_render_order() {
	$taxes = bismika_order_taxonomies();
	if ( ! $taxes ) {
		echo '<div class="ba-tab-panel is-active"><div class="ba-status ba-status--info"><p>' . esc_html__( 'No taxonomy is switched on for ordering. Choose one on the Settings tab.', 'bismika' ) . '</p></div></div>';
		return;
	}
	$term_id = isset( $_GET['term'] ) ? absint( $_GET['term'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$term    = $term_id ? get_term( $term_id ) : null;
	if ( $term instanceof WP_Term && ! in_array( $term->taxonomy, $taxes, true ) ) {
		$term = null;
	}
	?>
	<div class="ba-tab-panel is-active">
		<form class="bismika-order-pick" method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
			<input type="hidden" name="page" value="<?php echo esc_attr( BISMIKA_ORDER_PAGE ); ?>">
			<input type="hidden" name="tab" value="order">
			<label class="ba-label" for="bismika-order-term"><?php esc_html_e( 'Subject or tag', 'bismika' ); ?></label>
			<div class="bismika-order-pick__row">
				<select id="bismika-order-term" name="term" data-autosubmit>
					<option value=""><?php esc_html_e( 'Choose one', 'bismika' ); ?></option>
					<?php foreach ( $taxes as $tax ) : $tobj = get_taxonomy( $tax ); ?>
						<optgroup label="<?php echo esc_attr( $tobj->labels->name ); ?>">
							<?php
							$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => true, 'orderby' => 'name' ) );
							foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) :
								$mark = bismika_order_ids( $t->term_id ) ? ( bismika_order_shown( $t->term_id ) ? ' ●' : ' ○' ) : '';
								?>
								<option value="<?php echo esc_attr( $t->term_id ); ?>"<?php selected( $term && $term->term_id === $t->term_id ); ?>><?php echo esc_html( html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ) . ' (' . number_format_i18n( $t->count ) . ')' . $mark ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
				<button type="submit" class="ba-btn-ghost bismika-order-go"><?php esc_html_e( 'Open', 'bismika' ); ?></button>
			</div>
			<p class="ba-field-hint"><?php esc_html_e( '● an order readers see; ○ an order kept but not shown.', 'bismika' ); ?></p>
		</form>
		<?php if ( $term ) { bismika_order_render_list( $term ); } ?>
	</div>
	<?php
}

/**
 * The list of one term's articles.
 *
 * @param WP_Term $term Term.
 */
function bismika_order_render_list( WP_Term $term ) {
	$seq    = bismika_order_sequence( $term, bismika_order_statuses() );
	$stored = bismika_order_ids( $term->term_id );
	$shown  = bismika_order_shown( $term->term_id );
	$name   = html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' );
	if ( count( $seq ) < 2 ) {
		echo '<div class="ba-status ba-status--info"><p>' . esc_html__( 'This subject has fewer than two articles, so there is nothing to order.', 'bismika' ) . '</p></div>';
		return;
	}
	if ( $seq ) {
		update_meta_cache( 'post', $seq );
		_prime_post_caches( $seq, false, false );
	}
	?>
	<form class="bismika-order" method="post" action="">
		<?php wp_nonce_field( 'bismika_order_save' ); ?>
		<input type="hidden" name="bismika_order_action" value="save">
		<input type="hidden" name="term" value="<?php echo esc_attr( $term->term_id ); ?>">
		<input type="hidden" name="order" value="<?php echo esc_attr( implode( ',', $seq ) ); ?>" data-order>

		<div class="bismika-order__head">
			<div>
				<h2 class="bismika-order__title"><?php echo esc_html( $name ); ?></h2>
				<p class="ba-field-hint">
					<?php
					/* translators: %s: number of articles */
					echo esc_html( sprintf( _n( '%s article', '%s articles', count( $seq ), 'bismika' ), number_format_i18n( count( $seq ) ) ) );
					echo ' · ';
					echo $stored ? esc_html__( 'hand-set order', 'bismika' ) : esc_html__( 'newest first, no order set yet', 'bismika' );
					?>
					· <a href="<?php echo esc_url( get_term_link( $term ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View the subject page', 'bismika' ); ?></a>
				</p>
			</div>
			<label class="ba-switch">
				<input type="checkbox" name="shown" value="1"<?php checked( $shown ); ?>>
				<span class="ba-switch__track" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Readers see this order', 'bismika' ); ?></span>
			</label>
		</div>

		<div class="bismika-order__tools" role="toolbar" aria-label="<?php esc_attr_e( 'Order tools', 'bismika' ); ?>">
			<button type="button" class="ba-btn-ghost" data-move="top" disabled><?php esc_html_e( 'Selected to top', 'bismika' ); ?></button>
			<button type="button" class="ba-btn-ghost" data-move="bottom" disabled><?php esc_html_e( 'Selected to bottom', 'bismika' ); ?></button>
			<span class="bismika-order__sep" aria-hidden="true"></span>
			<button type="button" class="ba-btn-ghost" data-sort="date"><?php esc_html_e( 'Newest first', 'bismika' ); ?></button>
			<button type="button" class="ba-btn-ghost" data-sort="title"><?php esc_html_e( 'Title A to Z', 'bismika' ); ?></button>
			<span class="bismika-order__state" data-state aria-live="polite"></span>
		</div>

		<p class="ba-field-hint bismika-order__help"><?php esc_html_e( 'Drag an article by its handle, or use the arrows. Tick several to move them together. Shift-click ticks a run.', 'bismika' ); ?></p>

		<ol class="bismika-order__list" data-list>
			<?php
			foreach ( $seq as $i => $id ) :
				$post = get_post( $id );
				if ( ! $post ) {
					continue;
				}
				$thumb  = get_the_post_thumbnail_url( $post, 'thumbnail' );
				$status = get_post_status( $post );
				$title  = html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' );
				?>
				<li class="bismika-order__item" data-id="<?php echo esc_attr( $id ); ?>" data-date="<?php echo esc_attr( get_post_time( 'U', true, $post ) ); ?>" data-title="<?php echo esc_attr( strtolower( remove_accents( $title ) ) ); ?>">
					<span class="bismika-order__handle" aria-hidden="true" title="<?php esc_attr_e( 'Drag', 'bismika' ); ?>"></span>
					<label class="bismika-order__pick"><input type="checkbox" data-pick><span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: title */ __( 'Select %s', 'bismika' ), $title ) ); ?></span></label>
					<span class="bismika-order__num" data-num><?php echo esc_html( $i + 1 ); ?></span>
					<span class="bismika-order__thumb"<?php echo $thumb ? ' style="background-image:url(' . esc_url( $thumb ) . ')"' : ''; ?>></span>
					<span class="bismika-order__text">
						<a class="bismika-order__name" href="<?php echo esc_url( get_edit_post_link( $post ) ); ?>"><?php echo esc_html( $title ); ?></a>
						<span class="bismika-order__meta">
							<?php echo esc_html( get_the_date( '', $post ) ); ?>
							<?php if ( 'future' === $status ) : ?><span class="bismika-order__tag"><?php esc_html_e( 'Scheduled', 'bismika' ); ?></span><?php endif; ?>
							<?php if ( 'private' === $status ) : ?><span class="bismika-order__tag"><?php esc_html_e( 'Private', 'bismika' ); ?></span><?php endif; ?>
							<?php if ( $stored && ! in_array( (int) $id, $stored, true ) ) : ?><span class="bismika-order__tag bismika-order__tag--new"><?php esc_html_e( 'Not placed yet', 'bismika' ); ?></span><?php endif; ?>
						</span>
					</span>
					<span class="bismika-order__arrows">
						<button type="button" class="bismika-order__arrow" data-step="-1" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: title */ __( 'Move %s up', 'bismika' ), $title ) ); ?>">&#8593;</button>
						<button type="button" class="bismika-order__arrow" data-step="1" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: title */ __( 'Move %s down', 'bismika' ), $title ) ); ?>">&#8595;</button>
					</span>
				</li>
			<?php endforeach; ?>
		</ol>

		<div class="ba-options-footer bismika-order__footer">
			<?php if ( $stored ) : ?>
				<button type="submit" class="ba-btn-ghost" form="bismika-order-reset"><?php esc_html_e( 'Remove this order', 'bismika' ); ?></button>
			<?php endif; ?>
			<button type="submit" class="ba-btn-save"><?php esc_html_e( 'Save order', 'bismika' ); ?></button>
		</div>
	</form>
	<?php if ( $stored ) : ?>
		<form id="bismika-order-reset" method="post" action="">
			<?php wp_nonce_field( 'bismika_order_reset' ); ?>
			<input type="hidden" name="bismika_order_action" value="reset">
			<input type="hidden" name="term" value="<?php echo esc_attr( $term->term_id ); ?>">
		</form>
	<?php endif; ?>
	<?php
}

/** The Subjects tab. */
function bismika_order_render_subjects() {
	$terms = bismika_order_terms_with_order();
	echo '<div class="ba-tab-panel is-active">';
	if ( ! $terms ) {
		echo '<div class="ba-status ba-status--info"><p>' . esc_html__( 'No subject or tag has an order yet. Every page lists its articles newest first.', 'bismika' ) . '</p></div></div>';
		return;
	}
	?>
	<table class="ba-report bismika-order-table">
		<thead><tr>
			<th scope="col"><?php esc_html_e( 'Subject or tag', 'bismika' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Kind', 'bismika' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Placed', 'bismika' ); ?></th>
			<th scope="col"><?php esc_html_e( 'Readers see it', 'bismika' ); ?></th>
		</tr></thead>
		<tbody>
		<?php foreach ( $terms as $t ) : $tax = get_taxonomy( $t->taxonomy ); $on = bismika_order_active( $t ); ?>
			<tr>
				<td><a href="<?php echo esc_url( bismika_order_url( array( 'tab' => 'order', 'term' => $t->term_id ) ) ); ?>"><?php echo esc_html( html_entity_decode( $t->name, ENT_QUOTES, 'UTF-8' ) ); ?></a></td>
				<td><?php echo esc_html( $tax ? $tax->labels->singular_name : $t->taxonomy ); ?></td>
				<td><?php echo esc_html( number_format_i18n( count( bismika_order_ids( $t->term_id ) ) ) ); ?></td>
				<td><span class="bismika-order-pill<?php echo $on ? ' is-on' : ''; ?>"><?php echo $on ? esc_html__( 'Shown', 'bismika' ) : esc_html__( 'Waiting', 'bismika' ); ?></span></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	</div>
	<?php
}

/** The Settings tab. */
function bismika_order_render_settings() {
	$s     = bismika_order_settings();
	$avail = bismika_order_available_taxonomies();
	?>
	<div class="ba-tab-panel is-active bismika-order-settings">
		<form method="post" action="">
			<?php wp_nonce_field( 'bismika_order_settings' ); ?>
			<input type="hidden" name="bismika_order_action" value="settings">
			<fieldset class="ba-group">
				<legend class="ba-section-title"><?php esc_html_e( 'What can be ordered', 'bismika' ); ?></legend>
				<div class="ba-checks">
					<?php foreach ( $avail as $name => $tax ) : ?>
						<label class="ba-check"><input type="checkbox" name="taxonomies[]" value="<?php echo esc_attr( $name ); ?>"<?php checked( in_array( $name, $s['taxonomies'], true ) ); ?>> <?php echo esc_html( $tax->labels->name ); ?></label>
					<?php endforeach; ?>
				</div>
				<p class="ba-field-hint"><?php esc_html_e( 'A switched-off kind keeps its orders; its pages go back to newest first until it is switched on again.', 'bismika' ); ?></p>
			</fieldset>
			<fieldset class="ba-group">
				<legend class="ba-section-title"><?php esc_html_e( 'New articles', 'bismika' ); ?></legend>
				<div class="ba-checks">
					<label class="ba-check"><input type="radio" name="new" value="first"<?php checked( 'first', $s['new'] ); ?>> <?php esc_html_e( 'Join an ordered subject at the top', 'bismika' ); ?></label>
					<label class="ba-check"><input type="radio" name="new" value="last"<?php checked( 'last', $s['new'] ); ?>> <?php esc_html_e( 'Join an ordered subject at the bottom', 'bismika' ); ?></label>
				</div>
				<p class="ba-field-hint"><?php esc_html_e( 'Applies when an article is published or scheduled, or filed under an ordered subject later.', 'bismika' ); ?></p>
			</fieldset>
			<div class="ba-options-footer">
				<button type="submit" class="ba-btn-save"><?php esc_html_e( 'Save Changes', 'bismika' ); ?></button>
			</div>
		</form>
		<form method="post" action="" class="bismika-order-clear" data-confirm-clear>
			<?php wp_nonce_field( 'bismika_order_clear' ); ?>
			<input type="hidden" name="bismika_order_action" value="clear">
			<fieldset class="ba-group">
				<legend class="ba-section-title"><?php esc_html_e( 'Clear every order', 'bismika' ); ?></legend>
				<label class="ba-check"><input type="checkbox" name="confirm" value="1" required> <?php esc_html_e( 'Remove the order of every subject and tag. Their pages go back to newest first.', 'bismika' ); ?></label>
				<p><button type="submit" class="ba-btn-danger"><?php esc_html_e( 'Clear every order', 'bismika' ); ?></button></p>
			</fieldset>
		</form>
	</div>
	<?php
}
