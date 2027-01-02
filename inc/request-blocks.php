<?php
/**
 * inc/request-blocks.php: junk requests refused by the server (3.0.407).
 *
 * Two sorts, read from the access log of 31 December 2026. Both are settled
 * in .htaccess, so PHP and the database are not woken for them:
 *  - calls to PHP files in folders where only WordPress itself, and no
 *    visitor, has business (the backdoors of the October 2026 infection were
 *    still being tried 211 times in 12 minutes): 403;
 *  - addresses that never existed here, made by crawlers out of another
 *    site's relative links (/history/quran/text/index.html): 410, gone.
 *
 * Written into the WordPress block of .htaccess whenever permalinks are saved.
 *
 * @package Bismika_Allahuma
 * @since   3.0.407
 */

defined( 'ABSPATH' ) || exit;

/** The rules: pattern => flag, matched on the path without its first slash. */
function bismika_request_blocks() {
	return array(
		'^wp-content/(?:upgrade|upgrade-temp-backup|easypost|uploads|languages|bismika-notices)/.*\.(?:php\d?|phtml|phar|pht)$' => 'F,L,NC',
		'^wp-content/.*[._-]1\d{9}\.php$'                                                   => 'F,L,NC',
		'^(?:(?:history|quran|hadith|bible|polemics|new)/)(?:[a-z-]+/)+(?:index|faq)\.html/?$' => 'G,L',
	);
}

add_filter( 'mod_rewrite_rules', static function ( $rules ) {
	if ( false !== strpos( (string) $rules, 'BISMIKA blocks' ) ) {
		return $rules;
	}
	$block = "# BEGIN BISMIKA blocks\n<IfModule mod_rewrite.c>\nRewriteEngine On\n";
	foreach ( bismika_request_blocks() as $pattern => $flags ) {
		$block .= 'RewriteRule ' . $pattern . ' - [' . $flags . "]\n";
	}
	return $block . "</IfModule>\n# END BISMIKA blocks\n" . $rules;
} );
