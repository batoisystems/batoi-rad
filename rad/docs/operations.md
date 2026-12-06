# Security and Operations

## Deployment

- Serve only `public_html/`; deny direct web access to `rad/`.
- Use HTTPS, secure/HTTP-only cookies, trusted proxy configuration, and a
  restrictive firewall.
- Give the web process write access only to required runtime directories.
- Use Lite on production deployments. Enable developer tools on trusted
  development deployments and enable Batoi AIF only for applications that use it.
- Run `composer audit`, `composer test`, `composer analyse`, and
  `php rad/bin/doctor.php` before promotion.

## Backup and Restore

Back up the MySQL database and `rad/config`, `rad/data`, `rad/ms`, and any
application-owned public uploads together. Encrypt backups and test restores.
Before an upgrade, take a consistent database snapshot and retain the prior
release archive. To roll back application code, restore that archive; if an
applied migration is not safely reversible, restore the matching database
snapshot as well.

## API credential rotation

Upgrade every gateway worker before rotating an API secret. The rotation
command accepts the identity of an existing active API account and writes a
JSON object containing `api_key` and `security_key` to standard output. Save
the output to your secret manager or a new private file. Keep the file out of
the web root, logs, and source control.

```sh
(umask 077; set -C; php rad/bin/rotate-api-secret.php api_example > new-api-credential.json)
```

Rotation takes effect immediately without changing the account's permissions.
Update the client with the new security key. For a cutover with overlapping
credentials, provision a second API account with the required permissions,
rotate that account, switch clients, and revoke the original account.

RAD generates each rotated secret from 32 cryptographically random bytes.
It stores only a versioned SHA-256 digest and compares digests in constant
time. Legacy and manually supplied secrets continue to use their original
password hashing path. Account status, IP restrictions, API type and endpoint
permissions are checked from the current account on every request.

## Logging and Incident Response

Application and security logs belong under `rad/log`, outside public routing.
Rotate and retain them according to local policy, restrict access, and avoid
logging credentials, session values, full prompts, or sensitive source. Revoke
active sessions and rotate affected database/provider credentials after a
suspected compromise.

## Troubleshooting

Run `php rad/bin/doctor.php` first. A failed database check commonly indicates
an incorrect host/socket/TLS CA, unavailable MySQL service, or insufficient
privileges. A migration checksum failure means an applied migration was edited;
restore the original file and add a new migration. UIF failures should be
checked with `php rad/bin/verify-release.php`. Do not solve permission failures
with world-writable directories.
