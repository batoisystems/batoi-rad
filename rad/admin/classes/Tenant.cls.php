<?php
namespace RadAdmin;

final class Tenant
{
    public function __construct(private array $runData)
    {
    }

    public function view(): array
    {
        $this->runData['route']['h1'] = 'SaaS Tenants';
        $this->runData['route']['meta_title'] = 'SaaS Tenants';
        $available = $this->tenantAvailable();
        $this->runData['data']['tenant_available'] = $available;
        $this->runData['data']['tenant'] = $available
            ? $this->runData['db']->select('s_tenant', ['livestatus' => '1'], true)
            : [];
        return $this->runData;
    }

    public function add(): array
    {
        return $this->editForm(null);
    }

    public function edit(): array
    {
        if (!$this->tenantAvailable()) {
            $this->returnToList();
        }
        return $this->editForm($this->findTenant());
    }

    public function archive(): never
    {
        if ($this->runData['request']->method !== 'POST') {
            throw new \RuntimeException('Method not allowed.', 405);
        }
        if (!$this->tenantAvailable()) {
            $this->returnToList();
        }
        $privileges = new \Core\Sys\PrivilegeService($this->runData['config'], $this->runData['entity']);
        if (!$privileges->can('idm_manage') || $privileges->role() === 'developer') {
            throw new \RuntimeException('Access denied.', 403);
        }
        $tenant = $this->findTenant();
        $this->runData['db']->update('s_tenant', ['livestatus' => '0'], ['id' => (int)$tenant['id']]);
        $this->runData['request']->setAlert('Tenant archived.', 'success');
        $this->returnToList();
    }

    private function editForm(?array $tenant): array
    {
        if (!$this->tenantAvailable()) {
            $this->returnToList();
        }
        $this->runData['route']['h1'] = $tenant === null ? 'Add Tenant' : 'Edit Tenant';
        $this->runData['route']['meta_title'] = $this->runData['route']['h1'];
        $this->runData['route']['backlink'] = $this->listUrl();
        $this->runData['data']['tenant'] = $tenant ?? [];
        if ($tenant !== null) {
            // Older installations stored the supplied JSON as a JSON string.
            $definition = json_decode((string)($tenant['s_definition'] ?? ''));
            if (is_string($definition)) {
                $this->runData['data']['tenant']['s_definition'] = $definition;
            }
        }
        $this->runData['data']['tenant_roles'] = $this->runData['db']->selectColumns(
            's_role', ['id', 's_role_name'], ['s_scope' => 'workspace', 'livestatus' => '1']
        );
        $legacyUsers = in_array('s_user', $this->runData['db']->getTables('s'), true);
        $this->runData['data']['tenant_users'] = $legacyUsers
            ? $this->runData['db']->selectColumns('s_user', ['id', 's_fullname', 's_email', 's_mobile'])
            : $this->runData['db']->selectColumns('s_entity', ['id', 's_name', 's_email', 's_mobile'], ['s_type' => 'U']);
        if ($this->runData['request']->method !== 'POST') {
            return $this->runData;
        }

        $post = $this->runData['request']->post;
        $name = trim((string)($post['s_name'] ?? ''));
        $definition = trim((string)($post['s_definition'] ?? ''));
        $assigned = $this->encodeAssignments((array)($post['s_users'] ?? []));
        $fields = [
            's_name' => $name,
            's_description' => (string)($post['s_description'] ?? ''),
            's_definition' => $definition,
            's_users' => $assigned,
        ];
        $this->runData['data']['tenant'] = array_replace($tenant ?? [], $fields);
        $decoded = json_decode($definition);
        if ($name === '' || json_last_error() !== JSON_ERROR_NONE || (!is_object($decoded) && !is_array($decoded))) {
            $this->runData['route']['alert'] = 'danger';
            $this->runData['route']['alert_message'] = 'Enter a tenant name and a valid JSON object or array for the definition.';
            return $this->runData;
        }

        if ($tenant === null) {
            $saved = $this->runData['db']->insert('s_tenant', $fields);
        } else {
            if (is_string(json_decode((string)($tenant['s_definition'] ?? '')))) {
                $fields['s_definition'] = json_encode($definition);
            }
            $saved = $this->runData['db']->update('s_tenant', $fields, ['id' => (int)$tenant['id']]);
        }
        if ($saved === false) {
            $this->runData['route']['alert'] = 'danger';
            $this->runData['route']['alert_message'] = 'The tenant could not be saved.';
            return $this->runData;
        }

        $this->runData['request']->setAlert('Tenant saved.', 'success');
        $this->returnToList();
    }

    private function encodeAssignments(array $submitted): string
    {
        $roles = array_map('strval', array_column($this->runData['data']['tenant_roles'], 'id'));
        $users = array_column($this->runData['data']['tenant_users'], 'id');
        $assignments = [];
        foreach ($submitted as $role => $userIds) {
            if (!in_array((string)$role, $roles, true) || !is_array($userIds)) {
                continue;
            }
            $selected = array_intersect($users, array_filter($userIds, 'is_scalar'));
            if ($selected !== []) {
                $assignments[] = $role . ':' . implode(',', $selected);
            }
        }
        return $assignments === [] ? '' : implode(';', $assignments) . ';';
    }

    private function findTenant(): array
    {
        $uid = $this->runData['route']['pathparts'][3] ?? '';
        if ($uid !== '') {
            $rows = $this->runData['db']->select('s_tenant', ['uid' => $uid, 'livestatus' => '1'], true);
            if (isset($rows[0])) {
                return $rows[0];
            }
        }
        throw new \RuntimeException('Tenant not found.', 404);
    }

    private function tenantAvailable(): bool
    {
        return in_array('s_tenant', $this->runData['db']->getTables('s'), true);
    }

    private function listUrl(): string
    {
        return $this->runData['route']['rad_admin_url'] . '/tenant/view';
    }

    private function returnToList(): never
    {
        header('Location: ' . $this->listUrl(), true, 303);
        exit;
    }
}
