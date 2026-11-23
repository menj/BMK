# Security Policy

## Reporting a vulnerability

Please report suspected vulnerabilities privately, **not** via a public GitHub issue.

- Email: `security@bismikaallahuma.org`
- Subject line: `[bismika-theme] <short description>`
- Include: affected file/function, reproduction steps, theme version
  (`style.css` Version header), WordPress version, PHP version, and your
  preferred contact for a follow-up.

We aim to acknowledge reports within 5 business days and to ship a fix or a
public advisory within 30 days for confirmed issues.

Please do not exercise any vulnerability against the live
`bismikaallahuma.org` site. Use a local install or a staging copy.

## Scope

In scope:

- Source code in this repository (the theme itself).
- Default Theme Options behaviour.
- Bundled JavaScript and CSS in `assets/`.

Out of scope (report to the upstream project instead):

- WordPress core, the Twenty Twenty-Five parent theme, third-party plugins.
- Server, hosting, CDN, DNS, and TLS configuration.
- Findings that require an attacker to already have administrator capabilities
  (the `bismika_head_code` Theme Options field intentionally accepts raw
  `<script>` for site verification, gated behind `edit_theme_options`).

## Built-in malware suppression

`inc/security.php` defends against the `wp-perf-analytics` dropper family in
three layers. WordPress loads every plugin before the theme, so the first two
layers run when the theme loads (`after_setup_theme`, priority 0) and write
the cleaned plugin list back to the database. A matched plugin therefore runs
at most once: on the request that finds it.

1. Layer 1 checks each active plugin's folder and file name against known
   dropper names.
2. Layer 2 reads each active plugin's main file for the dropper's obfuscation
   pattern, which catches renamed copies. It reads the files only when the
   plugin list or a plugin file changes (option `bismika_security_plugin_sig`).
3. Layer 3 strips any script carrying the dropper's contract address from the
   footer output, for the request on which layers 1 and 2 first find a plugin.

The indicators (names, code signatures, the contract fingerprint) live in
`inc/data/dropper-iocs.json`. They must never go back into PHP as literals: a
scanner reads a PHP file that contains them as infected, and WP Perf Shield
1.4.163 once quarantined the whole theme over one.

When a layer fires, the theme shows an admin notice, writes a line beginning
`[Bismika Security]` to the PHP error log and, with WP Perf Shield active,
records a critical event in its log.

## Security scan

`inc/integrity.php` runs a read-only scan twice a day, after a theme switch
and on demand (Appearance, Theme Options, Advanced). It checks:

- every theme file against `integrity.json`, the sha256 of each file the
  release shipped;
- the malware's timer and map options (`_track_` and `_sched_` followed by
  six hex digits) and the files they name;
- the dropper's known paths: `mu-plugins/wp-*.php`, plugin and theme files
  named `wp-` plus six characters, PHP in `uploads`, and the include line it
  adds to a theme's `functions.php`;
- decoy theme folders (a name ending in `-` or `_` plus a ten-digit time),
  Tiny File Manager web shells, and PHP hidden inside image files;
- administrator accounts created since the last scan;
- the theme's own error pages and drop-ins, against the hashes recorded when
  they were built.

Findings appear as an admin banner, a toolbar item, a critical Site Health
test and one email to the site address whenever the list changes.

With WP Perf Shield 1.4.163 or later, the theme sends its findings to the
Shield's scanner (filter `wps_external_findings`) and, from 1.4.165, vouches
for its own drop-ins by hash (`wps_vouched_drop_ins`), so the Shield never
quarantines them. The Shield's critical and high findings show in the theme's
banner in turn.

## Submitted files (3.0.15)

Readers can send a response as a PDF or a Word (.docx) file. The theme
accepts only those two types through WordPress's upload handler, checks
the bytes (a PDF with scripts or launch actions and a Word file with macros
are refused), caps the size, stores each file under a random name in a
folder that refuses web requests (Apache, LiteSpeed, IIS; Nginx needs the
rule in docs/upgrading.md), and serves it only to an editor of the message,
with a nonce, as a download. Deleting the message deletes the file. Open
submitted files with the care due to any email attachment.

## Hardening (3.0.3)

- **Head code needs unfiltered HTML.** Theme Options, Advanced, "Additional
  `<head>` code" runs on every page, so only users with the `unfiltered_html`
  capability can change it. On a multisite network, or with
  `DISALLOW_UNFILTERED_HTML`, other administrators see it read-only.
- **Framing.** Front-end pages send `Content-Security-Policy:
  frame-ancestors 'self'` unless a server, CDN or plugin already sends a
  Content-Security-Policy. WordPress's `/embed/` views stay frameable so
  posts can still be embedded elsewhere. Turn it off with the
  `bismika_security_headers` filter.
- **Loopback certificate checks.** The notice-page builder fetches the
  site's own pages with the same certificate setting WordPress uses for
  its loopback requests (`https_local_ssl_verify`).

Set these at the server or CDN, not in the theme: a full
Content-Security-Policy, hiding the `Server` and `X-Powered-By` versions,
turning off directory listing (`Options -Indexes`), and blocking PHP
execution in `wp-content/uploads`.

## Outside scripts and links

The theme loads code from other sites only where a reader's action or
consent calls for it:

- **Google preferred source** (3.0.17, `assets/js/preferred-source.js`):
  `news.google.com/swg/js/v1/publisher.js` loads when a reader points at,
  touches or focuses an "Add as a preferred source" button, never on page
  load; without it the button is a plain link to Google's page.
- **Google Analytics and AdSense**: only with the reader's consent where
  consent is asked (Theme Options, Privacy).
- **YouTube**: videos play from youtube-nocookie.com, which sets no cookies
  until a reader presses play.
- **Wikipedia previews**: a summary is fetched from Wikipedia only when a
  reader points at a marked link.

Bible references in the theme's articles link to thebible.exposed
(3.0.25); they are ordinary links, with no script from that site.

## Hardening (3.0.2)

- **CVE-2022-3590** (unauthenticated blind SSRF through pingbacks):
  `inc/hardening.php` removes the pingback methods from XML-RPC, answers
  `xmlrpc.php` and `wp-trackback.php` with 403 unless Jetpack needs XML-RPC
  (or `define( 'BISMIKA_KEEP_XMLRPC', true );`), sends no X-Pingback header,
  and the site neither sends nor takes pings.
- **CVE-2017-14990** (activation keys kept as plain text in `wp_signups`):
  used keys are cleared and sign-ups never activated are deleted after two
  days, once a day. Sites without the table are not affected.
- **Private sign-in address** (Theme Options, Sign-in): the sign-in screen
  answers only at the address chosen; `wp-login.php` answers 404 and
  visitors who open `/wp-admin/` are sent away. Add
  `define( 'BISMIKA_SIGNIN_OFF', true );` to wp-config.php if the address
  is lost.

Site Health shows each of these.

## Recovering an infected site

Work in this order. Replacing core files while the dropper is still on the
server only gets them reinfected.

1. Put the site into maintenance mode (Theme Options, Notice Pages) or take
   it offline.
2. Delete `wp-content/mu-plugins/wp-*.php`, every decoy theme folder, every
   `.php` file inside `wp-content/uploads` and any plugin the scan names.
3. Delete the timer options:
   `DELETE FROM wp_options WHERE option_name REGEXP '^_(track|sched)_[0-9a-f]{6}$';`
   (use your table prefix).
4. Delete `wp-admin` and `wp-includes` entirely, then upload fresh copies from
   wordpress.org with the root `.php` files. Uploading over the old folders
   leaves injected extra files behind.
5. Remove every `.htaccess` that denies `.php` except an allow-list of names
   (the dropper's lock). `wp-admin` and `wp-includes` need no `.htaccess`, and
   the site root needs only WordPress's own block.
6. Change the database password and the salts in `wp-config.php`, and every
   administrator password.
7. Run the scan again. If the host runs Imunify360 or ImunifyAV, check that
   its quarantine list stays empty for an hour: a core file that disappears
   points to an injection still in place.

If a variant gets past the layers, open an issue with the plugin path and the
error log line, so the indicators can be updated.

## Responsible disclosure

Once a fix has shipped, we are happy to credit reporters in the changelog. If
you would prefer to remain anonymous, say so in your initial email.
