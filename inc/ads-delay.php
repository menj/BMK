<?php
/**
 * inc/ads-delay.php: Google's ad scripts load on the first interaction (3.0.146).
 *
 * PageSpeed Insights (1 December 2026) put the AdSense and funding-choices
 * scripts, about 420 KiB, among the largest costs of the first load: main-thread
 * time, unused JavaScript and the layout shift of units inserted above the
 * page. The page now holds those scripts back and loads them on the first
 * scroll, wheel, touch, click, key press or mouse move, or after 20 seconds
 * for a visitor who only reads. The ad slots and the Auto ads code stay in
 * the page; they queue and are filled once the library arrives.
 *
 * Only a script that would run at once is held back. A script that consent
 * has already blocked (type="text/plain") is left to the consent code.
 *
 * @package Bismika_Allahuma
 * @since   3.0.146
 */

defined( 'ABSPATH' ) || exit;

/** Whether this request prints a page the delay applies to. */
function bismika_ads_delay_on() {
	if ( is_admin() || is_feed() || is_robots() || is_trackback() || is_embed() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_customize_preview() || is_404() ) {
		return false;
	}
	return (bool) apply_filters( 'bismika_ads_delay', true );
}

add_action( 'template_redirect', static function () {
	if ( ! bismika_ads_delay_on() ) {
		return;
	}
	ob_start( 'bismika_ads_delay_html' );
}, 0 );

/**
 * Hold back the ad scripts in a finished page.
 *
 * @param string $html The page.
 * @return string
 */
function bismika_ads_delay_html( $html ) {
	if ( false === stripos( (string) $html, '<html' ) || ! preg_match( '~googlesyndication\.com|fundingchoicesmessages\.google\.com~i', (string) $html ) ) {
		return $html;
	}
	$held = 0;
	$html = preg_replace_callback(
		'~<script\b([^>]*)>\s*</script>~i',
		static function ( $m ) use ( &$held ) {
			$attrs = $m[1];
			if ( ! preg_match( '~\bsrc\s*=\s*(["\'])(https?:)?//(?:pagead2\.googlesyndication\.com/pagead/js/adsbygoogle\.js|fundingchoicesmessages\.google\.com/)[^"\']*\1~i', $attrs, $src ) ) {
				return $m[0];
			}
			if ( preg_match( '~\btype\s*=\s*(["\'])(.*?)\1~i', $attrs, $t ) && ! in_array( strtolower( trim( $t[2] ) ), array( '', 'text/javascript', 'application/javascript' ), true ) ) {
				return $m[0]; // Consent has blocked it; not ours to start.
			}
			$held++;
			$attrs = preg_replace( '~\s(?:type|src)\s*=\s*(["\']).*?\1~i', '', ' ' . $attrs );
			$url   = preg_replace( '~^.*?\bsrc\s*=\s*(["\'])(.*?)\1.*$~is', '$2', $m[0] );
			return '<script type="text/bm-delayed" data-bm-src="' . esc_attr( html_entity_decode( $url, ENT_QUOTES ) ) . '"' . $attrs . '></script>';
		},
		(string) $html
	);
	return $html;
}

/* The loader: one small inline script before the end of the page. */
add_action( 'wp_footer', static function () {
	if ( ! bismika_ads_delay_on() ) {
		return;
	}
	?>
<script id="bismika-ads-delay">
( function () {
	var done = false, events = [ 'scroll', 'wheel', 'touchstart', 'pointerdown', 'keydown', 'mousemove' ];
	function go() {
		if ( done ) { return; }
		done = true;
		events.forEach( function ( e ) { window.removeEventListener( e, go, true ); } );
		Array.prototype.forEach.call( document.querySelectorAll( 'script[type="text/bm-delayed"]' ), function ( old ) {
			var s = document.createElement( 'script' );
			Array.prototype.forEach.call( old.attributes, function ( a ) {
				if ( 'type' !== a.name && 'data-bm-src' !== a.name ) { s.setAttribute( a.name, a.value ); }
			} );
			s.src = old.getAttribute( 'data-bm-src' );
			s.async = true;
			old.parentNode.replaceChild( s, old );
		} );
	}
	events.forEach( function ( e ) { window.addEventListener( e, go, { capture: true, passive: true } ); } );
	window.bismikaAdsStart = go;
	setTimeout( go, 20000 );
}() );
</script>
	<?php
}, 100 );
