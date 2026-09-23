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

The theme ships a three-layer defence in `inc/security.php` against the
`wp-perf-analytics` dropper family. If a layer fires, an admin notice surfaces
in `wp-admin` and a line is written to the PHP error log prefixed
`[Bismika Security]`.

If you see one of these alerts:

1. **Note the layer that fired** (1, 2, or 3) and the plugin path or fingerprint
   in the error log.
2. **Do not reactivate** the flagged plugin. Inspect its source first.
3. **Audit `wp-content/plugins/`** for unexpected directories — a fresh dropper
   may have changed its slug to bypass Layer 1.
4. **Search `wp_options`** for `active_plugins` and confirm only legitimate
   entries remain.
5. **Rotate any credentials and salts** if the dropper had time to execute
   (Layer 3 is a last-resort filter; Layers 1–2 prevent execution).
6. **Open an issue** describing the new variant so the signature list can be
   updated.

The intelligence behind these layers (contract address, RPC method, fingerprint
strings) is documented in `inc/security.php` so the runbook stays close to the
code.

## Responsible disclosure

Once a fix has shipped, we are happy to credit reporters in the changelog. If
you would prefer to remain anonymous, say so in your initial email.
