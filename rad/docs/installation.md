# Installation and Upgrade

## Supported Platform

Batoi RAD supports PHP 8.3 and 8.4 with MySQL 8.0 or 8.4. MariaDB
compatibility is not guaranteed until it is added to CI. Required PHP
extensions are `curl`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`,
`pdo_mysql`, and `zip`.

Serve only `public_html/` as the document root. Apache can use the supplied
`public_html/.htaccess`. An equivalent Nginx location is:

```nginx
root /srv/batoi-rad/public_html;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
}
```

Keep `rad/config`, `rad/data`, `rad/log`, and `rad/ms` outside public routing.

For a subdirectory install, mount `public_html/` at the full public URL and
pass that URL as `--base-url`. The web server's script name must include the
mount path. Keep the sibling `rad/` directory outside the public mount.
When a local test copy shares an existing RAD database, add `--local-base-url`
to keep the database's configured base URL for the original installation.

## Install

Create an empty UTF-8 MySQL database and run:

```sh
php rad/bin/install.php
```

The installer performs platform preflight, creates runtime directories,
installs locked Composer dependencies, imports the canonical schema, baselines
bundled migrations, provisions the ID-1 administrator, and publishes local
configuration atomically. A failed fresh schema import is cleaned up so it can
be retried.

For noninteractive use, pass credentials through the `RAD_DB_*`,
`RAD_BASE_URL`, and `RAD_ADMIN_*` environment variables and add
`--non-interactive`. Avoid putting passwords in shell history.

Use `--db-port`, `--db-socket`, or `--db-ssl-ca` when required. Database and
administrator secrets may be supplied with `--db-password-file` and
`--admin-password-file`, or their `_FILE` environment equivalents. Run
`php rad/bin/install.php --help` for the complete option list.

`--check` performs platform and filesystem preflight without credentials.
`--dry-run` validates all inputs, credentials, and existing database state but
does not install dependencies, write configuration, or mutate the database.

After installation:

```sh
php rad/bin/doctor.php
```

## Upgrade

Back up the database plus `rad/config`, `rad/data`, `rad/log`, and application
code before deployment. Install the new locked Composer dependencies, then run:

```sh
php rad/bin/upgrade.php
php rad/bin/doctor.php
```

Migration state and checksums are stored in `s_migration`. Never edit an
applied migration; add a new migration. Only the latest applied migration can
be rolled back, and only when it declares a rollback handler.

The canonical install inputs are `schema.sql` and `seed.community.sql`.
`sys_core.sql` is a generated compatibility artifact. CI verifies its content
and the hashes recorded in `schema-manifest.json`.

## RAD Admin Profiles

Batoi RAD installs with RAD Admin Lite. Set `RAD_ADMIN_PROFILE=developer` on
development or staging hosts to make the non-AI developer tools available to
authorized users. Application AIF use has its own switch,
`RAD_APP_AIF_ENABLED=1`. See [Configuration](configuration.md).

### Versioned Admin assets

The standard ZIP places Admin-specific browser assets under
`/assets/rad-admin/<sha256>/` in `public_html`. The asset URLs include a digest
of their paths and contents. Apache can serve them directly using the packaged
`.htaccess` rules. Enable `mod_rewrite` and `mod_headers` and allow the asset
directory rules through Apache's override configuration. The asset directory
allows read requests, disables script execution and directory listing, and
advertises a one-year immutable cache lifetime.

For other web servers, serve the versioned directory as static files under the
installation's base path. Disable script execution, allow GET and HEAD, and set
`Cache-Control: public, max-age=31536000, immutable` on successful asset responses.
Keep earlier digest directories during a deployment overlap if their HTML is
still being served.

Admin and applications share the UIF distribution under `/assets/uif/`. Admin
adds the file checksum to its UIF URLs so browsers fetch updated files after an
upgrade. Both Admin profiles use UIF components and SVG icons. The previous
`RAD_ADMIN_UIF_ENABLED` environment variable and `rad_admin_uif_enabled`
database setting no longer affect the Admin interface. Application themes
still control their own UIF setting. Admin loads Monaco on editor screens.

Source checkouts and legacy `/rad-admin/assets/` URLs use a PHP handler that
serves assets before database and session initialization. Legacy UIF URLs serve
the shared files.
