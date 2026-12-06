<?php
namespace Core\Sys;

final class DeveloperToolPolicy
{
    private PrivilegeService $privileges;

    public function __construct(private array $config, array $entity)
    {
        $this->privileges = new PrivilegeService($config, $entity);
    }

    public function allowsAi(string $capability): bool
    {
        return false;
    }

    public function allowsTool(string $capability): bool
    {
        return self::isDeveloperProfile()
            && $this->flag('developer_tools_enabled')
            && $this->privileges->can($capability);
    }

    public static function isDeveloperProfile(): bool
    {
        return strtolower(trim((string)getenv('RAD_ADMIN_PROFILE'))) === 'developer';
    }

    private function flag(string $name): bool
    {
        $value = $this->config['sys'][$name] ?? false;
        if (is_bool($value)) {
            return $value;
        }
        return in_array(strtolower(trim((string)$value)), ['1', 'y', 'yes', 'true', 'on', 'enabled'], true);
    }
}
