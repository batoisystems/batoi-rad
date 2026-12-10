<?php
declare(strict_types=1);

return [
    'id' => '20261210_0001_config_value_capacity',
    'description' => 'Allow structured SSO and MFA settings in system configuration.',
    'run' => static function (\Core\Sys\Database $db): void {
        $columns = $db->query("SHOW COLUMNS FROM s_config LIKE 's_config_value'");
        $type = strtolower((string)($columns[0]['Type'] ?? ''));
        if (in_array($type, ['text', 'mediumtext', 'longtext'], true)) {
            return;
        }
        $db->query('ALTER TABLE s_config MODIFY s_config_value TEXT COLLATE utf8mb4_unicode_ci NULL');
    },
    'rollback' => null,
];
