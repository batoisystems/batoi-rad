# Security Policy

## Supported Versions

Security fixes are provided for the latest stable Batoi RAD release. Fixes are
developed on the default branch and published in a supported release.

## Reporting a Vulnerability

Do not open a public issue for a suspected vulnerability. Use GitHub's private
security-advisory reporting for this repository and include affected versions,
reproduction steps, impact, and any proposed mitigation.

Do not include live credentials, customer data, or production database content.
Maintainers will acknowledge a complete report, assess severity, coordinate a
fix, and publish an advisory when appropriate.

## Deployment Expectations

- Serve only `public_html/` as the web document root.
- Keep `rad/config/`, `rad/data/`, and `rad/log/` outside public routing.
- Grant RAD Admin source and code privileges to trusted accounts. Keep
  `developer_tools_enabled` off where source writes, schema synchronization,
  and diagnostic SQL are unnecessary.
- Enable Batoi AIF only for applications that use it. Configure provider
  credentials outside RAD Admin.
- Run `php rad/bin/doctor.php` after installation or upgrade.
