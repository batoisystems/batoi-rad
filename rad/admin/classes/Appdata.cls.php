<?php
namespace RadAdmin;
use DateTime;
use Core\Sys\DataSchemaService;
class Appdata{
    private $runData = [];
    private $db;
    private $errorHandler;
    private $fieldTypeMap = [];
    private $schemaService;
    public function __construct(array $runData) {
        $this->runData = $runData;
        $this->db = $runData['db'];
        $this->errorHandler = $runData['errorHandler'];
        // print '<pre>';print_r($this->runData['data']);print '</pre>';die('here');
    }
    public function view() {
        $privileges = new \Core\Sys\PrivilegeService($this->runData['config'], $this->runData['entity']);
        if (!$privileges->canAccessCodeTools() || isset($this->runData['request']->get['after'])) {
            return $this->tables();
        }
        if(!$this->runData['route']['alert_from_request']) {
            $this->runData['route']['alert'] = 'info';
            $this->runData['route']['alert_message'] = 'The following table is the list of application data tables.';
        }

        $filters = [
            'q' => trim((string)($this->runData['request']->get['q'] ?? '')),
            'status' => trim((string)($this->runData['request']->get['status'] ?? '')),
            'scope' => trim((string)($this->runData['request']->get['scope'] ?? '')),
            'quick' => trim((string)($this->runData['request']->get['quick'] ?? '')),
        ];

        $this->runData['route']['h1'] = 'Data Models';
        // Controllers (raw + filtered for visibility)
        $allControllers = $this->runData['db']->select('s_mscontroller', ['s_type' => 'DM'], true);
        $this->runData['data']['appdata'] = $this->filterControllersByMs($allControllers);
        $msMap = [];
        $msRowsAll = $this->runData['db']->select('s_ms', [], true);
        foreach ($msRowsAll as $row) {
            $msMap[(int)$row['id']] = $row;
        }
        foreach ($this->runData['data']['appdata'] as $key => $ms) {
            if ((int)($ms['s_ms_id'] ?? 0) === 0) {
                $this->runData['data']['appdata'][$key]['s_ms_name'] = 'Global';
                $this->runData['data']['appdata'][$key]['s_ms_uid'] = '';
                $this->runData['data']['appdata'][$key]['s_ms_id'] = 0;
                continue;
            }
            $msRow = $msMap[(int)$ms['s_ms_id']] ?? null;
            if (!empty($msRow)) {
                $this->runData['data']['appdata'][$key]['s_ms_name'] = $msRow['s_name'];
                $this->runData['data']['appdata'][$key]['s_ms_uid'] = $msRow['uid'];
                $this->runData['data']['appdata'][$key]['s_ms_id'] = $msRow['id'];
            }
        }
        // Controllers hidden by visibility
        $visibleIds = array_map('intval', array_column($this->runData['data']['appdata'], 'id'));
        $hiddenControllers = [];
        foreach ($allControllers as $controller) {
            if (!in_array((int)$controller['id'], $visibleIds, true)) {
                $hid = (int)($controller['s_ms_id'] ?? 0);
                $controller['s_ms_name'] = $hid === 0 ? 'Global' : ($msMap[$hid]['s_name'] ?? 'Unknown');
                $controller['s_ms_uid'] = $hid === 0 ? '' : ($msMap[$hid]['uid'] ?? '');
                $controller['s_ms_id'] = $hid;
                $controller['s_table_name'] = 'a_' . ($controller['s_name'] ?? '');
                $hiddenControllers[] = $controller;
            }
        }
        $tables = array_values(array_filter(
            $this->db->getTables('a'),
            static fn (string $table): bool => str_starts_with($table, 'a_')
        ));
        $controllersByTable = [];
        foreach ($allControllers as $controller) {
            $controllersByTable['a_' . $controller['s_name']] = true;
        }
        $orphanTables = [];
        foreach ($tables as $table) {
            if (!isset($controllersByTable[$table])) {
                $orphanTables[] = $table;
            }
        }
        $this->runData['data']['orphan_tables'] = $orphanTables;
        $orphanMap = array_fill_keys($orphanTables, true);
        $this->runData['data']['total_tables'] = count($tables);
        $this->runData['data']['total_controllers'] = count($allControllers);
        $this->runData['data']['hidden_controllers'] = $hiddenControllers;
        $this->runData['data']['all_tables'] = $tables;
        $this->runData['data']['all_controllers_raw'] = $allControllers;
        $this->runData['data']['sync_status'] = $this->getLatestSyncStatus();
        foreach ($this->runData['data']['appdata'] as $key => $row) {
            $tableName = 'a_' . ($row['s_name'] ?? '');
            $this->runData['data']['appdata'][$key]['s_table_name'] = $tableName;
            $this->runData['data']['appdata'][$key]['table_exists'] = in_array($tableName, $tables, true);
            $this->runData['data']['appdata'][$key]['is_orphan_table'] = isset($orphanMap[$tableName]);
        }

        $orphanRows = [];
        foreach ($orphanTables as $table) {
            $name = preg_replace('/^a_/', '', $table);
            $orphanRows[] = [
                'id' => 0,
                'uid' => '',
                's_name' => $name,
                's_table_name' => $table,
                's_description' => 'Orphan table (no data model registered).',
                'livestatus' => null,
                's_ms_name' => 'Unassigned',
                's_ms_uid' => '',
                's_ms_id' => 0,
                'table_exists' => true,
                'is_orphan_table' => true,
            ];
        }

        $listMode = 'normal';
        if ($filters['quick'] === 'global') {
            $filters['scope'] = 'global';
        } elseif ($filters['quick'] === 'hidden') {
            $listMode = 'hidden';
            $this->runData['data']['appdata'] = $hiddenControllers;
        } elseif ($filters['quick'] === 'orphan') {
            $listMode = 'orphan';
            $this->runData['data']['appdata'] = $orphanRows;
        }

        // Apply filters to appdata
        $this->runData['data']['appdata'] = array_values(array_filter($this->runData['data']['appdata'], function ($row) use ($filters, $listMode) {
            if ($listMode === 'normal') {
                if ($filters['status'] !== '' && (string)($row['livestatus'] ?? '') !== $filters['status']) {
                    return false;
                }
                if ($filters['scope'] !== '' && strtolower($row['scope_slug'] ?? '') !== strtolower($filters['scope'])) {
                    return false;
                }
                if ($filters['quick'] === 'missing' && !empty($row['table_exists'])) {
                    return false;
                }
            }
            if ($filters['q'] !== '') {
                $needle = strtolower($filters['q']);
                $blob = strtolower(
                    ($row['s_ms_name'] ?? '') . ' ' .
                    ($row['s_name'] ?? '') . ' ' .
                    ($row['s_description'] ?? '') . ' ' .
                    ($row['s_table_name'] ?? '')
                );
                if (strpos($blob, $needle) === false) {
                    return false;
                }
            }
            return true;
        }));

        if ($listMode === 'hidden') {
            foreach ($this->runData['data']['appdata'] as $key => $row) {
                $tableName = $row['s_table_name'] ?? ('a_' . ($row['s_name'] ?? ''));
                $this->runData['data']['appdata'][$key]['table_exists'] = in_array($tableName, $tables, true);
                $this->runData['data']['appdata'][$key]['is_orphan_table'] = isset($orphanMap[$tableName]);
                $this->runData['data']['appdata'][$key]['s_table_name'] = $tableName;
            }
        }

        $this->runData['data']['list_mode'] = $listMode;
        $this->runData['data']['filters'] = $filters;
        return $this->runData;
    }

    public function tables(): array {
        $after = $this->runData['request']->get['after'] ?? '';
        if (!is_string($after) || ($after !== '' && !preg_match('/^a_[a-z0-9_]{1,62}$/iD', $after))) {
            throw new \Exception('Invalid table cursor.', 400);
        }
        $tables = $this->db->query(
            "SELECT TABLE_NAME AS name FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE'
               AND LEFT(TABLE_NAME, 2) = 'a_' AND TABLE_NAME > :after
             ORDER BY TABLE_NAME LIMIT 26",
            [':after' => $after]
        );
        $this->runData['route']['h1'] = 'Application Database';
        $this->runData['data']['application_tables'] = array_slice(array_column($tables, 'name'), 0, 25);
        $this->runData['data']['more_tables'] = count($tables) > 25;
        return $this->runData;
    }

    public function browse(): array {
        $privileges = new \Core\Sys\PrivilegeService($this->runData['config'], $this->runData['entity']);
        if (!$privileges->can('data_view')) {
            throw new \Exception('Access denied.', 403);
        }
        $table = $this->runData['route']['pathparts'][3] ?? '';
        if (!preg_match('/^a_[a-z0-9_]{1,62}$/iD', $table)) {
            throw new \Exception('Application table not found.', 404);
        }
        $columns = $this->db->query(
            "SELECT c.COLUMN_NAME AS name, c.COLUMN_KEY AS key_type, c.DATA_TYPE AS data_type
             FROM information_schema.COLUMNS c
             JOIN information_schema.TABLES t USING (TABLE_SCHEMA, TABLE_NAME)
             WHERE c.TABLE_SCHEMA = DATABASE() AND c.TABLE_NAME = :name AND t.TABLE_TYPE = 'BASE TABLE'
             ORDER BY c.ORDINAL_POSITION",
            [':name' => $table]
        );
        if ($columns === []) {
            throw new \Exception('Application table not found.', 404);
        }
        $primary = array_values(array_filter($columns, static fn (array $column): bool => $column['key_type'] === 'PRI'));
        $hasId = count($primary) === 1 && $primary[0]['name'] === 'id'
            && in_array($primary[0]['data_type'], ['tinyint', 'smallint', 'mediumint', 'int', 'bigint'], true);
        $columnNames = array_column($columns, 'name');
        $visible = array_values(array_filter($columnNames, static fn (string $name): bool =>
            preg_match('/^[a-z_][a-z0-9_]*$/iD', $name)
            && !preg_match('/secret|password|token|credential|(?:api|private|signing|encryption)_?key/i', $name)
        ));
        $request = $this->runData['request'];
        $workspace = filter_var($request->get['workspace'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $after = filter_var($request->get['after'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ((($request->get['workspace'] ?? '') !== '' && $workspace === false)
            || (isset($request->get['after']) && $after === false)) {
            throw new \Exception('Invalid workspace or record cursor.', 400);
        }
        $hasWorkspace = in_array('space_id', $columnNames, true);
        $scope = $hasWorkspace && $workspace !== false ? ['space_id' => $workspace] : [];
        $allowed = json_decode((string)getenv('RAD_ADMIN_EDITABLE_FIELDS'), true);
        $configuredFields = is_array($allowed[$table] ?? null) ? $allowed[$table] : [];
        $editable = $hasId && $privileges->can('data_edit') && (!$hasWorkspace || $scope !== [])
            ? array_values(array_filter($visible, static fn (string $name): bool =>
                str_starts_with($name, 'a_') && in_array($name, $configuredFields, true)
            ))
            : [];
        if ($request->method === 'POST') {
            $id = filter_var($request->post['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $field = $request->post['field'] ?? '';
            $value = $request->post['value'] ?? null;
            if ($id === false || !in_array($field, $editable, true) || !is_string($value) || strlen($value) > 2048) {
                throw new \Exception('Invalid or unauthorized data edit.', 400);
            }
            $this->db->update($table, [$field => $value], ['id' => $id] + $scope);
            $request->setAlert('Application data saved.', 'success');
            $query = http_build_query(array_filter(['workspace' => $workspace, 'after' => $after]));
            $url = $this->runData['route']['rad_admin_url'] . '/appdata/browse/' . $table;
            header('Location: ' . $url . ($query !== '' ? '?' . $query : ''), true, 303);
            exit;
        }

        $rows = [];
        if ($hasId) {
            $projection = array_map(static fn (string $name): string => $name === 'id'
                ? 'id'
                : "LEFT(`{$name}`, 2048) AS `{$name}`", $visible);
            $where = $after === false ? '1 = 1' : 'id > :after';
            $params = $after === false ? [] : [':after' => $after];
            if ($scope !== []) {
                $where .= ' AND space_id = :space_id';
                $params[':space_id'] = $workspace;
            }
            $rows = $this->db->query(
                'SELECT ' . implode(', ', $projection) . " FROM `{$table}` WHERE {$where} ORDER BY id LIMIT 26",
                $params
            );
        }
        $this->runData['route']['h1'] = $table;
        $this->runData['data']['table'] = [
            'name' => $table, 'columns' => $columns, 'visible' => $visible, 'editable' => $editable,
            'workspace' => $workspace, 'has_workspace' => $hasWorkspace, 'has_id' => $hasId,
            'rows' => array_slice($rows, 0, 25), 'more' => count($rows) > 25, 'after' => $after,
        ];
        return $this->runData;
    }

    public function listSystemTables(): array {
        $tables = [
            's_config' => 'Config parameters',
            's_content' => 'Content blocks',
            's_data_field' => 'Data controller fields',
            's_data_field_group' => 'Field groups',
            's_data_field_type' => 'Field type definitions',
            's_data_method' => 'Data methods',
            's_entity' => 'Entities (users/apps)',
            's_entity_session' => 'Entity sessions',
            's_external_notification' => 'External notifications (legacy)',
            's_invalid_table' => 'Invalid/legacy placeholder',
            's_ms' => 'Microservicelets',
            's_mscontroller' => 'Controllers (DM/BL)',
            's_msroute' => 'Routes',
            's_nav' => 'Nav items',
            's_navset' => 'Nav sets',
            's_notification' => 'Notifications',
            's_permission_binding' => 'Permission bindings',
            's_queue' => 'Queue',
            's_role' => 'Roles',
            's_space' => 'Spaces',
            's_space_membership' => 'Space memberships',
            's_sso_provider' => 'SSO providers',
            's_telemetry_config' => 'Telemetry config',
            's_telemetry_event' => 'Telemetry events',
            's_telemetry_rollup' => 'Telemetry rollups',
            's_telemetry_token' => 'Telemetry tokens',
            's_vendor' => 'Vendors',
            's_version_history' => 'Version history',
            's_wf_action' => 'Workflow actions',
            's_wf_state' => 'Workflow states',
        ];
        $rows = $this->runData['db']->query('SHOW TABLES');
        $present = [];
        foreach ($rows as $row) {
            $name = reset($row);
            $present[$name] = true;
        }
        $inventory = [];
        foreach ($tables as $name => $desc) {
            $inventory[] = [
                'name' => $name,
                'description' => $desc,
                'present' => isset($present[$name]),
                'status' => $this->classifySystemTable($name),
            ];
        }
        return $inventory;
    }

    private function classifySystemTable(string $name): string {
        $legacy = ['s_invalid_table', 's_external_notification'];
        if (in_array($name, $legacy, true)) {
            return 'legacy';
        }
        return 'active';
    }

    private function getProfilePerPage(int $fallback): int {
        $definition = $this->loadEntityDefinition();
        $prefs = $definition['profile_prefs'] ?? [];
        $perPage = (int)($prefs['per_page'] ?? 0);
        return $this->isAllowedPerPage($perPage) ? $perPage : $fallback;
    }

    private function loadEntityDefinition(): array {
        $entityId = (int)($this->runData['entity']['id'] ?? 0);
        if ($entityId <= 0) {
            return [];
        }
        $rows = $this->runData['db']->select('s_entity', ['id' => $entityId], true);
        if (empty($rows)) {
            return [];
        }
        $raw = $rows[0]['s_definition'] ?? '';
        if (empty($raw)) {
            return [];
        }
        if (is_array($raw)) {
            return $raw;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function isAllowedPerPage(int $perPage): bool {
        return in_array($perPage, [10, 25, 50, 100, 200], true);
    }
    
    /**
     * Add a application data table
     */
    public function add() {
        $this->assertDeveloperCapability('controller_add');
        $scope = strtolower($this->runData['request']->get['scope'] ?? '');
        if ($scope !== 'global') {
            $scope = 'scoped';
        }
        // Check if the form has been submitted from the same URL
        if (isset($this->runData['request']->post['s_name'])) {
            // print '<pre>';print_r($this->runData['request']->post);print '</pre>';die('here');
            // $this->runData['request']->post['s_name'] must be converted into a string without spaces and special characters. spaces to be replaced with dash (-)
            $this->runData['request']->post['s_name'] = strtolower($this->runData['request']->post['s_name']);
            $this->runData['request']->post['s_name'] = str_replace(' ', '', $this->runData['request']->post['s_name']);
            $this->runData['request']->post['s_name'] = str_replace('-', '', $this->runData['request']->post['s_name']);
            $this->runData['request']->post['s_name'] = preg_replace('/[^A-Za-z0-9\-]/', '', $this->runData['request']->post['s_name']);
            // print '<pre>';print_r($this->runData['request']->post);print '</pre>';die('here');
            // Check if the form fields are not empty
            $msId = $scope === 'global' ? 0 : (int)($this->runData['request']->post['s_ms_id'] ?? 0);
            if ($msId <= 0) {
                $msRows = [];
            } else {
                $msRows = $this->runData['db']->select('s_ms', ['id' => $msId], true);
            }
            if ($msId > 0 && empty($msRows)) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Invalid microservicelet selected.';
                return $this->runData;
            }

            $controllerName = $this->runData['request']->post['s_name'];
            $existingController = $this->runData['db']->select('s_mscontroller', ['s_name' => $controllerName], true);
            if (!empty($existingController)) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'A data controller with this name already exists.';
                return $this->runData;
            }

            $newMSControllerId = $this->runData['db']->insert('s_mscontroller', [
                's_ms_id' => $msId,
                's_name' => $controllerName,
                's_description' => $this->runData['request']->post['s_description'],
                's_type' => 'DM',
                's_definition' => json_encode([])
            ]);
            if ($newMSControllerId == 0) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Data controller could not be added.';
                return $this->runData;
            }

            // Always create backing table
            $tableName = 'a_' . $controllerName;
            $sql = sprintf(
                'CREATE TABLE IF NOT EXISTS `%s` ( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;',
                $tableName
            );
            try {
                $this->runData['db']->query($sql);
            } catch (\Throwable $e) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Controller created, but table creation failed: ' . $e->getMessage();
                return $this->runData;
            }

            $this->runData['route']['alert'] = 'success';
            $this->runData['route']['alert_message'] = $msId === 0 ? 'Global data controller created.' : 'Scoped data controller created.';
            $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
            $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/appdata/view';
            header("Location: {$redirectUrl}");exit;
        } else {
            $this->runData['data']['microservices'] = $this->filterRestrictedMs(
                $this->runData['db']->select('s_ms', [], true, ['s_name' => 'ASC'])
            );
            $this->runData['route']['alert'] = 'info';
            if ($scope === 'global') {
                $this->runData['route']['alert_message'] = 'Create a global data controller (s_ms_id = 0).';
                $this->runData['route']['h1'] = 'Create Global Data Controller';
            } else {
                $this->runData['route']['alert_message'] = 'Create a data controller scoped to an existing microservicelet.';
                $this->runData['route']['h1'] = 'Create Scoped Data Controller';
            }
        }
        // print '<pre>';print_r($this->runData['request']);print '</pre>';die('here');
        return $this->runData;
    }

    /**
     * Create a Global Data Controller (s_ms_id = 0)
     */
    public function addglobal() {
        $this->assertDeveloperCapability('controller_add');
        $this->runData['route']['h1'] = 'Create Global Data Controller';
        $this->runData['route']['meta_title'] = 'Create Global Data Controller';
        $this->runData['route']['backlink'] = $this->runData['route']['rad_admin_url'] . '/appdata/view';
        if (!$this->runData['route']['alert_from_request']) {
            $this->runData['route']['alert'] = 'info';
            $this->runData['route']['alert_message'] = 'Global data controllers are not tied to any microservicelet (s_ms_id = 0).';
        }

        if (isset($this->runData['request']->post['s_name'])) {
            $name = strtolower(trim($this->runData['request']->post['s_name']));
            $name = preg_replace('/[^A-Za-z0-9_]/', '_', $name);
            if ($name === '') {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Controller name is required.';
                return $this->runData;
            }
            $existing = $this->runData['db']->select('s_mscontroller', ['s_name' => $name], true);
            if (!empty($existing)) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'A controller with this name already exists.';
                return $this->runData;
            }

            $definition = $this->runData['request']->post['s_definition'] ?? '';
            if ($definition === '') {
                $definition = '{}';
            }
            $json = json_decode($definition, true);
            if ($definition !== '' && $json === null && json_last_error() !== JSON_ERROR_NONE) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Invalid JSON definition.';
                return $this->runData;
            }

            $desc = trim($this->runData['request']->post['s_description'] ?? '');
            $createTable = isset($this->runData['request']->post['create_table']) && $this->runData['request']->post['create_table'] === 'Y';

            $controllerId = $this->runData['db']->insert('s_mscontroller', [
                's_ms_id' => 0,
                's_name' => $name,
                's_description' => $desc,
                's_type' => 'DM',
                's_definition' => json_encode($json ?? []),
            ]);
            if (!$controllerId) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Unable to create data controller.';
                return $this->runData;
            }

            // Always create backing table
            $tableName = 'a_' . $name;
            $sql = sprintf(
                'CREATE TABLE IF NOT EXISTS `%s` ( `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;',
                $tableName
            );
            try {
                $this->runData['db']->query($sql);
            } catch (\Throwable $e) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Controller created, but table creation failed: ' . $e->getMessage();
                return $this->runData;
            }

            $this->runData['route']['alert'] = 'success';
            $this->runData['route']['alert_message'] = 'Global data controller created.';
            $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/appdata/view');
            exit;
        }

        return $this->runData;
    }

    /**
     * Import a database table as a MSController
     */
    public function import() {
        $this->assertDeveloperCapability('controller_add');
        // get the table name from the 3rd element of the pathparts array
        $tableName = $this->runData['route']['pathparts'][3];
        // print $tableName;die('here');
        // Check if the table exists in the database
        $dbTables = $this->runData['db']->getTables('a');
        // print '<pre>';print_r($dbTables);print '</pre>';die('here');
        if (!in_array($tableName, $dbTables)) {
            // Add alert and alert_message to runData - information to be displayed to the user
            $this->runData['route']['alert'] = 'danger';
            $this->runData['route']['alert_message'] = 'Table does not exist.';
            // Register alert into cookie
            $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
            // Redirect to the Microservice listing page
            $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/appdata/view';
            header("Location: {$redirectUrl}");exit;
        }
        // Check if the table exists in the s_mscontroller table
        // Remove a_ from the table name
        $tableName = substr($tableName, 2);
        $msControllers = $this->runData['db']->select('s_mscontroller', ['s_name' => $tableName], true);
        // print '<pre>';print_r($msControllers);print '</pre>';die('here');
        if (count($msControllers) == 1) {
            // Add alert and alert_message to runData - information to be displayed to the user
            $this->runData['route']['alert'] = 'danger';
            $this->runData['route']['alert_message'] = 'Table already exists as Application Data Table.';
            // Register alert into cookie
            $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
            // Redirect to the Microservice listing page
            $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/appdata/view';
            header("Location: {$redirectUrl}");exit;
        }
        // Insert the table into s_mscontroller table and the columns into s_data_field table
        // Get the columns of the table
        $tableColumns = $this->runData['db']->getColumns($tableName);
        // print '<pre>';print_r($tableColumns);print '</pre>';die('here');
        // Get the s_ms_id value from the fourth element of the pathparts array
        $msUid = $this->runData['route']['pathparts'][4];
        // Get the id from the s_ms table
        $ms = $this->runData['db']->select('s_ms', ['uid' => $msUid], true);
        // print '<pre>';print_r($ms);print '</pre>';die('here');
        if (empty($ms) || $this->isRestrictedMs((int)($ms[0]['id'] ?? 0))) {
            $this->runData['route']['alert'] = 'danger';
            $this->runData['route']['alert_message'] = 'You do not have access to this Microservicelet.';
            $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
            $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/appdata/view';
            header("Location: {$redirectUrl}");exit;
        }
        $msId = (int)$ms[0]['id'];
        // Insert the table into s_mscontroller table
        $newMSControllerId = $this->runData['db']->insert('s_mscontroller', [
            's_ms_id' => $msId,
            's_name' => $tableName,
            's_description' => $tableName,
            's_type' => 'DM',
            's_definition' => json_encode([])
        ]);
        // print '<pre>';print_r($newMSControllerId);print '</pre>';die('here');
        if ($newMSControllerId == 0) {
            // Add alert and alert_message to runData - information to be displayed to the user
            $this->runData['route']['alert'] = 'danger';
            $this->runData['route']['alert_message'] = 'Application Data Table could not be added.';
            // Register alert into cookie
            $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
            // Redirect to the Microservice listing page
            $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/appdata/view';
            header("Location: {$redirectUrl}");exit;
        }
        // Insert the columns into s_data_field table
        foreach ($tableColumns as $tableColumn) {
            // print '<pre>';print_r($tableColumn);print '</pre>';die('here');
            $this->runData['db']->insert('s_data_field', [
                's_mscontroller_id' => $newMSControllerId,
                's_field_name' => $tableColumn['Field'],
                's_field_label' => $tableColumn['Field'],
                's_data_type' => $tableColumn['Type'],
                's_is_nullable' => $tableColumn['Null'] === 'YES' ? true : false,
                's_constraints' => json_encode([]),  // You can populate this JSON as per your need
                's_range_settings' => json_encode([]),  // You can populate this JSON as per your need
                's_data_enc' => 'N'
            ]);
        }
        // Add alert and alert_message to runData - information to be displayed to the user
        $this->runData['route']['alert'] = 'success';
        $this->runData['route']['alert_message'] = 'Application Data Table added successfully.';
        // Register alert into cookie
        $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
        // Redirect to the appdata listing page
        $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/appdata/view';
        header("Location: {$redirectUrl}");exit;
    }

    /**
     * Edit a Microservice
     */
    public function edit() {
        $this->assertDeveloperCapability('controller_edit');
        // print '<pre>';print_r($this->runData['request']->post);print '</pre>';die('here - post loaded');
        // add alert and alert_message to runData - information to be displayed to the user
        $this->runData['route']['alert'] = 'info';
        $this->runData['route']['alert_message'] = 'The following form is meant to edit a Microservicelet.';
        $this->runData['route']['h1'] = 'Edit Microservicelet';
        // print '<pre>';print_r($this->runData['request']->post);print '</pre>';die('here');
        // Check if the form has been submitted from the same URL
        if (isset($this->runData['request']->post['ms_id'])) {
            // print '<pre>';print_r($this->runData['request']->post);print '</pre>';die('here');
            // $this->runData['request']->post['s_name'] must be converted into a string without spaces and special characters. spaces to be replaced with dash (-)
            $this->runData['request']->post['s_name'] = strtolower($this->runData['request']->post['s_name']);
            $this->runData['request']->post['s_name'] = str_replace(' ', '', $this->runData['request']->post['s_name']);
            $this->runData['request']->post['s_name'] = str_replace('-', '', $this->runData['request']->post['s_name']);
            $this->runData['request']->post['s_name'] = preg_replace('/[^A-Za-z0-9\-]/', '', $this->runData['request']->post['s_name']);
            // print '<pre>';print_r($this->runData['request']->post);print '</pre>';die('here');
            // Check if the s_name is not blank and is not the same as the existing s_name except for the current ms_id
            $ms = $this->runData['db']->select('s_ms', ['s_name' => $this->runData['request']->post['s_name']], true);
            // print '<pre>';print_r($ms);print_r($this->runData['request']->post);print '</pre>';die('here - MS found.');
            if (count($ms) == 1 && $ms[0]['id'] != $this->runData['request']->post['ms_id']) {
                // Add alert and alert_message to runData - information to be displayed to the user
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Microservicelet already exists.';
            }
            else {
                $this->runData['db']->update('s_ms', [
                    's_name' => $this->runData['request']->post['s_name'],
                    's_description' => $this->runData['request']->post['s_description'],
                    's_type' => $this->runData['request']->post['s_type'],
                    's_scope' => $this->runData['request']->post['s_scope'] ?? 'platform',
                    's_tpl_name' => $this->runData['request']->post['s_tpl_name']
                ], ['id' => $this->runData['request']->post['ms_id']]);
                // Add alert and alert_message to runData - information to be displayed to the user
                $this->runData['route']['alert'] = 'success';
                $this->runData['route']['alert_message'] = 'Microservicelet <strong>'.$this->runData['request']->post['s_name'].'</strong> edited successfully.';
                // Register alert into cookie
                $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
                // Redirect to the Microservice listing page
                $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/microservice/view';
                header("Location: {$redirectUrl}");exit;
            }
        }
        // Get the Microservice details from s_ms table
        $msRow = $this->runData['db']->select('s_ms', ['uid' => $this->runData['route']['pathparts'][3]], true);
        if (count($msRow) != 1) {
            throw new \Exception('Invalid Microservicelet', 404);
        }
        if ($this->isRestrictedMs((int)$msRow[0]['id'])) {
            throw new \Exception('Access denied for this Microservicelet', 403);
        }
        $this->runData['data']['ms'] = $msRow[0];
        return $this->runData;
    }

    /**
     * Archive a Microservice
     */
    public function archive() {
        $this->assertDeveloperCapability('controller_edit');
        $priv = new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        if ($priv->role() === 'developer' || !$priv->can('microservice_edit')) {
            throw new \Exception('Access denied for this action.', 403);
        }
        // check if the Microservice exists from the s_ms table and with route id from the pathparts array 3rd element
        if ( !isset($this->runData['route']['pathparts'][3]) && ($this->runData['route']['pathparts'][3] == '') ) {
            throw new \Exception('Invalid Microservicelet', 404);
        }
        $msRow = $this->runData['db']->select('s_ms', ['id' => $this->runData['route']['pathparts'][3]], true);
        if (count($msRow) != 1) {
            throw new \Exception('Invalid Microservicelet', 404);
        }
        if ($this->isRestrictedMs((int)$msRow[0]['id'])) {
            throw new \Exception('Access denied for this Microservicelet', 403);
        }
        // print '<pre>';print_r($msRow);print '</pre>';die('here');
        // Archive the Microservice
        $this->runData['db']->update('s_ms', ['livestatus' => '2'], ['id' => $msRow[0]['id']]);
        // Add alert and alert_message to runData - information to be displayed to the user
        $this->runData['route']['alert'] = 'success';
        $this->runData['route']['alert_message'] = 'Microservicelet archived successfully.';
        // Register alert into cookie
        $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
        // Redirect to the Microservice listing page
        $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/microservice/view';
        header("Location: {$redirectUrl}");exit;
    }

    /**
     * Activate a Microservice
     */
    public function activate() {
        $this->assertDeveloperCapability('controller_edit');
        $priv = new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        if ($priv->role() === 'developer' || !$priv->can('microservice_edit')) {
            throw new \Exception('Access denied for this action.', 403);
        }
        // check if the Microservice exists from the s_ms table and with route id from the pathparts array 3rd element
        if ( !isset($this->runData['route']['pathparts'][3]) && ($this->runData['route']['pathparts'][3] == '') ) {
            throw new \Exception('Invalid Microservicelet', 404);
        }
        $msRow = $this->runData['db']->select('s_ms', ['id' => $this->runData['route']['pathparts'][3]], true);
        if (count($msRow) != 1) {
            throw new \Exception('Invalid Microservicelet', 404);
        }
        if ($this->isRestrictedMs((int)$msRow[0]['id'])) {
            throw new \Exception('Access denied for this Microservicelet', 403);
        }
        // print '<pre>';print_r($msRow);print '</pre>';die('here');
        // Archive the Microservice
        $this->runData['db']->update('s_ms', ['livestatus' => '1'], ['id' => $msRow[0]['id']]);
        // Add alert and alert_message to runData - information to be displayed to the user
        $this->runData['route']['alert'] = 'success';
        $this->runData['route']['alert_message'] = 'Microservicelet activated successfully.';
        // Register alert into cookie
        $this->runData['request']->setAlert($this->runData['route']['alert_message'], $this->runData['route']['alert']);
        // Redirect to the Microservice listing page
        $redirectUrl = $this->runData['config']['sys']['base_url'] . '/rad-admin/microservice/view';
        header("Location: {$redirectUrl}");exit;
    }

    /**
     * Execute SQL
     */
    public function executesql() {
        $this->assertDeveloperCapability('sql_read');
        $this->runData['route']['h1'] = 'Read-only SQL';
        $this->runData['route']['meta_title'] = 'Read-only SQL';
        $this->runData['data']['per_page_pref'] = $this->getProfilePerPage(50);

        $request = $this->runData['request'];
        if ($request->method === 'POST') {
            if (!$request->checkCSRFToken($request->post['csrf_token'] ?? '')) {
                throw new \Exception('Invalid CSRF token.', 419);
            }
            $sql = $_POST['sql_query'] ?? '';
            $encoded = $_POST['sql_query_b64'] ?? '';
            if ($sql === '' && is_string($encoded) && strlen($encoded) <= 14000) {
                $sql = base64_decode($encoded, true);
            }
            $summary = [
                'query' => is_string($sql) ? substr($sql, 0, 10000) : '',
                'status' => 'error',
                'executed_at' => date('Y-m-d H:i:s'),
            ];
            $table = '';
            try {
                $sql = \Core\Sys\ReadOnlySqlPolicy::assertSafe($summary['query'] === $sql ? $sql : '');
                $started = microtime(true);
                $rows = $this->queryReadOnly($sql);
                $summary['type'] = 'SELECT';
                $summary['status'] = 'success';
                $summary['rows'] = count($rows);
                $summary['duration_ms'] = round((microtime(true) - $started) * 1000, 2);
                $message = 'Returned ' . count($rows) . ' rows (up to 500).';
                $table = $rows === [] ? '' : $this->formatSelectResults($rows);
            } catch (\InvalidArgumentException $error) {
                $message = $error->getMessage();
            } catch (\RuntimeException $error) {
                $message = 'The read-only database is unavailable or rejected the query.';
            }
            $_SESSION['appdata_exec_result'] = [
                'summary' => $summary, 'message' => $message, 'table' => $table,
            ];
            header('Location: ' . $this->runData['route']['rad_admin_url'] . '/appdata/executesql', true, 303);
            exit;
        }

        $result = $_SESSION['appdata_exec_result'] ?? [];
        unset($_SESSION['appdata_exec_result']);
        $this->runData['route']['sql_summary'] = $result['summary'] ?? [];
        $this->runData['route']['sql_message'] = $result['message'] ?? '';
        $this->runData['route']['sql_table_html'] = $result['table'] ?? '';
        return $this->runData;
    }

    private function queryReadOnly(string $sql): array {
        $dsn = getenv('RAD_DEV_DB_DSN');
        $user = getenv('RAD_DEV_DB_USER');
        if (!is_string($dsn) || !str_starts_with($dsn, 'mysql:') || !is_string($user) || $user === '') {
            throw new \RuntimeException('Read-only database is not configured.');
        }
        $options = [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_EMULATE_PREPARES => false,
            \PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
        ];
        $ca = getenv('RAD_DEV_DB_SSL_CA');
        if (is_string($ca) && $ca !== '') {
            $options[\PDO::MYSQL_ATTR_SSL_CA] = $ca;
            $options[\PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }
        $connection = new \PDO($dsn, $user, (string)getenv('RAD_DEV_DB_PASSWORD'), $options);
        $connection->exec('SET SESSION max_execution_time = 2000');
        $connection->exec('SET SESSION TRANSACTION READ ONLY');
        $statement = $connection->query('SELECT * FROM (' . $sql . ') AS rad_console_rows LIMIT 500');
        return $statement->fetchAll(\PDO::FETCH_ASSOC);
    }

    private function assertDeveloperCapability(string $capability): void {
        $policy = new \Core\Sys\DeveloperToolPolicy($this->runData['config'], $this->runData['entity']);
        if (!$policy->allowsTool($capability)) {
            throw new \Exception('Access denied', 403);
        }
    }

    /**
     * Format the SELECT query results into a nice HTML table.
     * @param array $result
     * @return string
     */
    private function formatSelectResults(array $result): string {
        if (empty($result)) {
            return '<p>No results found.</p>';
        }
    
        $output = '<table class="table table-bordered table-striped mt-3" id="sql-result-data-table">';
        $output .= '<thead><tr>';
    
        // Add table headers
        foreach (array_keys($result[0]) as $header) {
            $output .= '<th>' . htmlspecialchars($header) . '</th>';
        }
    
        $output .= '</tr></thead>';
        $output .= '<tbody>';
    
        // Add table rows
        foreach ($result as $row) {
            $output .= '<tr>';
            foreach ($row as $cell) {
                $output .= '<td>' . htmlspecialchars($cell) . '</td>';
            }
            $output .= '</tr>';
        }
    
        $output .= '</tbody></table>';
    
        return $output;
    }        
    
    private function generateSyncReport(): array {
        $controllers = $this->filterControllersByMs(
            $this->db->select('s_mscontroller', ['s_type' => 'DM'], true, ['s_name' => 'ASC'])
        );
        $microservices = $this->filterRestrictedMs($this->db->select('s_ms', [], true));
        $microserviceMap = [];
        $microserviceMap[0] = ['s_name' => 'Global', 'id' => 0];
        foreach ($microservices as $ms) {
            $microserviceMap[$ms['id']] = $ms;
        }
        // Collect a_* tables using multiple strategies
        $tables = [];
        $tablesResult = $this->db->query('SHOW TABLES LIKE \'a\_%\'');
        if (is_array($tablesResult)) {
            foreach ($tablesResult as $row) {
                $tables[] = reset($row);
            }
        }
        if (method_exists($this->db, 'getTables')) {
            $tables = array_merge($tables, (array)$this->db->getTables('a'));
        }
        // Fallback to information_schema
        $infoRows = $this->db->query("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name LIKE 'a\\_%'");
        if (is_array($infoRows)) {
            foreach ($infoRows as $row) {
                $tables[] = $row['table_name'] ?? '';
            }
        }
        $tables = array_values(array_unique(array_filter($tables)));
        $tablesLower = array_map('strtolower', $tables);
        $controllersByTable = [];
        foreach ($controllers as $controller) {
            $controllersByTable['a_' . $controller['s_name']] = $controller;
        }
        $missingTables = [];
        foreach ($controllers as $controller) {
            $table = 'a_' . $controller['s_name'];
            $exists = false;
            // Prefer DESCRIBE check to avoid false positives
            try {
                $this->db->query(sprintf('DESCRIBE `%s`', $table));
                $exists = true;
            } catch (\Throwable $e) {
                // ignore
            }
            if ($exists) {
                continue;
            }
            if (in_array(strtolower($table), $tablesLower, true)) {
                // table listed but DESCRIBE failed; treat as exists
                continue;
            }
            $missingTables[] = [
                'controller' => $controller,
                'table' => $table,
                'microservice' => $microserviceMap[$controller['s_ms_id']] ?? null,
            ];
        }
        $orphanTables = [];
        foreach ($tables as $table) {
            if (!isset($controllersByTable[$table])) {
                $orphanTables[] = $table;
            }
        }
        $schemaService = $this->getSchemaService();
        $systemColumns = array_map('strtolower', $schemaService->getSystemColumns());
        $columnIssues = [];
        foreach ($controllers as $controller) {
            $table = 'a_' . $controller['s_name'];
            if (!in_array($table, $tables, true)) {
                continue;
            }
            try {
                $columnsResult = $this->db->query(sprintf('SHOW COLUMNS FROM `%s`', $table));
            } catch (\Throwable $e) {
                continue;
            }
            if (!is_array($columnsResult)) {
                continue;
            }
            $columnMap = [];
            foreach ($columnsResult as $col) {
                $columnMap[$col['Field']] = $col;
            }
            $fields = $this->db->select('s_data_field', ['s_mscontroller_id' => $controller['id']], true);
            $missing = [];
            foreach ($fields as $field) {
                if (empty($field['s_field_name'])) {
                    continue;
                }
                if ($schemaService->isSystemColumn($field['s_field_name'])) {
                    continue;
                }
                if (!isset($columnMap[$field['s_field_name']])) {
                    $missing[] = $field['s_field_name'];
                }
            }
            $extra = [];
            foreach ($columnMap as $name => $meta) {
                if (in_array(strtolower($name), $systemColumns, true)) {
                    continue;
                }
                $found = false;
                foreach ($fields as $field) {
                    if ($field['s_field_name'] === $name) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $extra[] = $name;
                }
            }
            if (!empty($missing) || !empty($extra)) {
                $columnIssues[] = [
                    'controller' => $controller,
                    'table' => $table,
                    'missing' => $missing,
                    'extra' => $extra,
                    'microservice' => $microserviceMap[$controller['s_ms_id']] ?? null,
                ];
            }
        }
        return [
            'missing_tables' => $missingTables,
            'orphan_tables' => $orphanTables,
            'column_issues' => $columnIssues,
        ];
    }

    private function repairMissingTables(DataSchemaService $schemaService): array {
        $report = $this->generateSyncReport();
        $missing = $report['missing_tables'] ?? [];
        if (empty($missing)) {
            return ['success' => true, 'message' => 'No missing tables detected.'];
        }
        $created = 0;
        foreach ($missing as $entry) {
            $controller = $entry['controller'];
            // Skip creation if table already exists (defensive)
            $tableName = 'a_' . ($controller['s_name'] ?? '');
            try {
                $this->db->query(sprintf('DESCRIBE `%s`', $tableName));
                continue;
            } catch (\Throwable $e) {
                // proceed to create
            }
            try {
                $this->createDataModelTable($controller);
                $this->syncControllerColumns($controller, $schemaService);
                $created++;
            } catch (\Throwable $e) {
                $this->errorHandler->reportError('Sync table creation failed: ' . $e->getMessage());
            }
        }
        return [
            'success' => $created === count($missing),
            'message' => sprintf('Created %d of %d missing table(s).', $created, count($missing)),
        ];
    }

    private function syncColumnMismatches(DataSchemaService $schemaService, int $controllerId = 0): array {
        $report = $this->generateSyncReport();
        $targets = [];
        foreach ($report['column_issues'] ?? [] as $issue) {
            if ($controllerId > 0 && (int)$issue['controller']['id'] !== $controllerId) {
                continue;
            }
            $targets[] = $issue;
        }
        if (empty($targets) && $controllerId > 0) {
            $controllerRows = $this->db->select('s_mscontroller', ['id' => $controllerId, 's_type' => 'DM'], true);
            if (!empty($controllerRows)) {
                $targets[] = [
                    'controller' => $controllerRows[0],
                    'table' => 'a_' . $controllerRows[0]['s_name'],
                    'missing' => [],
                    'extra' => [],
                ];
            }
        }
        if (empty($targets)) {
            return ['success' => true, 'message' => 'No column differences to repair.'];
        }
        $fixed = 0;
        foreach ($targets as $issue) {
            try {
                $columnsToAdd = $issue['missing'] ?? [];
                $this->syncControllerColumns($issue['controller'], $schemaService, $columnsToAdd);
                $fixed++;
            } catch (\Throwable $e) {
                $this->errorHandler->reportError('Sync columns failed: ' . $e->getMessage());
            }
        }
        return [
            'success' => $fixed === count($targets),
            'message' => sprintf('Synced %d of %d controller(s).', $fixed, count($targets)),
        ];
    }

    private function registerExistingTable(DataSchemaService $schemaService, string $tableName, int $microserviceId): array {
        $tableName = trim($tableName);
        if ($tableName === '' || strpos($tableName, 'a_') !== 0) {
            return ['success' => false, 'message' => 'Invalid table name.'];
        }
        $ms = null;
        if ($microserviceId > 0) {
            $msRows = $this->db->select('s_ms', ['id' => $microserviceId], true);
            if (count($msRows) !== 1) {
                return ['success' => false, 'message' => 'Invalid microservicelet selected.'];
            }
            if ($this->isRestrictedMs((int)$msRows[0]['id'])) {
                return ['success' => false, 'message' => 'You are not permitted to use this microservicelet.'];
            }
            $ms = $msRows[0];
        }
        $controllerName = $this->sanitizeControllerName($tableName);
        if ($controllerName === '') {
            return ['success' => false, 'message' => 'Unable to derive controller name for the table.'];
        }
        $existing = $this->db->select('s_mscontroller', ['s_name' => $controllerName], true);
        if (!empty($existing)) {
            return ['success' => false, 'message' => 'A controller already exists with that name.'];
        }
        try {
            $columns = $this->describeTable($tableName);
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Unable to inspect table columns.'];
        }
        $indexedColumns = $this->getTableIndexes($tableName);
        $controllerId = $this->db->insert('s_mscontroller', [
            's_ms_id' => $microserviceId,
            's_name' => $controllerName,
            's_description' => ucfirst($controllerName) . ' data model',
            's_type' => 'DM',
            'livestatus' => '1',
        ]);
        if ($controllerId == 0) {
            return ['success' => false, 'message' => 'Unable to create controller record.'];
        }
        $order = 1;
        foreach ((array)$columns as $name => $meta) {
            if (in_array(strtolower($name), array_map('strtolower', $schemaService->getSystemColumns()), true)) {
                continue;
            }
            $fieldTypeId = $this->guessFieldTypeId($meta['Type'] ?? '');
            $definition = $this->buildDefinitionFromColumn($meta, !empty($indexedColumns[$name]));
            $this->db->insert('s_data_field', [
                's_mscontroller_id' => $controllerId,
                's_field_name' => $name,
                's_field_label' => ucwords(str_replace('_', ' ', $name)),
                's_field_type_id' => $fieldTypeId,
                's_is_nullable' => (strtoupper($meta['Null'] ?? 'NO') === 'YES') ? 1 : 0,
                's_sort_order' => $order++,
                's_definition' => $definition,
            ]);
        }
        return ['success' => true, 'message' => sprintf('Controller "%s" registered for table %s.', $controllerName, $tableName)];
    }

    private function createDataModelTable(array $controller): void {
        // Delegate to schema service to avoid duplicate system columns
        $schemaService = $this->getSchemaService();
        $tableName = 'a_' . ($controller['s_name'] ?? '');
        // If table exists, skip creation
        try {
            $this->db->query(sprintf('DESCRIBE `%s`', $tableName));
            return;
        } catch (\Throwable $e) {
            // proceed to ensure/create
        }
        $schemaService->ensureControllerTable($controller);
    }

    private function describeTable(string $tableName): array {
        try {
            $result = $this->db->query(sprintf('SHOW COLUMNS FROM `%s`', $tableName));
        } catch (\Throwable $e) {
            return [];
        }
        if (!is_array($result)) {
            return [];
        }
        $columns = [];
        foreach ($result as $column) {
            if (!isset($column['Field'])) {
                continue;
            }
            $columns[$column['Field']] = $column;
        }
        return $columns;
    }

    private function syncControllerColumns(array $controller, DataSchemaService $schemaService, array $limitColumns = []): array {
        $tableName = 'a_' . $controller['s_name'];
        $existingColumns = [];
        try {
            $existingColumns = $this->describeTable($tableName);
        } catch (\Throwable $e) {
            $this->errorHandler->reportError('Unable to describe table ' . $tableName . ': ' . $e->getMessage());
            return ['added' => 0];
        }
        if (!is_array($existingColumns)) {
            return ['added' => 0];
        }
        $fields = $this->db->select('s_data_field', ['s_mscontroller_id' => $controller['id']], true, ['s_sort_order' => 'ASC']);
        $added = 0;
        foreach ($fields as $field) {
            if (!empty($limitColumns) && !in_array($field['s_field_name'], $limitColumns, true)) {
                continue;
            }
            if ($schemaService->isSystemColumn($field['s_field_name'])) {
                continue;
            }
            if (isset($existingColumns[$field['s_field_name']])) {
                continue;
            }
            $definition = $schemaService->buildSqlFromFieldRow($field);
            if (!$definition) {
                continue;
            }
            $sql = sprintf(
                'ALTER TABLE `%s` ADD COLUMN `%s` %s',
                $tableName,
                $field['s_field_name'],
                $definition['sql']
            );
            try {
                $this->db->query($sql);
                if (!empty($definition['index'])) {
                    $schemaService->applyIndexState((int)$controller['id'], $field['s_field_name'], true);
                }
                $added++;
            } catch (\Throwable $e) {
                $this->errorHandler->reportError('Unable to add column ' . $field['s_field_name'] . ': ' . $e->getMessage());
            }
        }
        return ['added' => $added];
    }

    private function guessFieldTypeId(string $columnType): int {
        if (empty($this->fieldTypeMap)) {
            $types = $this->db->select('s_data_field_type', ['livestatus' => 1], true);
            foreach ($types as $type) {
                $this->fieldTypeMap[strtoupper($type['s_name'])] = (int)$type['id'];
            }
        }
        $type = strtolower($columnType);
        $map = [
            'NUMBER' => ['int', 'tinyint', 'smallint', 'mediumint', 'bigint'],
            'DECIMAL' => ['decimal', 'double', 'float'],
            'DATE' => ['date'],
            'DATETIME' => ['datetime', 'timestamp'],
            'TIME' => ['time'],
            'TEXT_AREA' => ['text', 'longtext', 'mediumtext'],
            'JSON' => ['json'],
        ];
        foreach ($map as $typeName => $needles) {
            foreach ($needles as $needle) {
                if (strpos($type, $needle) !== false && isset($this->fieldTypeMap[$typeName])) {
                    return $this->fieldTypeMap[$typeName];
                }
            }
        }
        return $this->fieldTypeMap['TEXT_BOX'] ?? 1;
    }

    private function buildDefinitionFromColumn(array $column, bool $indexed = false): ?string {
        $type = strtolower($column['Type'] ?? '');
        $meta = [];
        if (preg_match('/varchar\((\d+)\)/', $type, $matches)) {
            $meta['length'] = (int)$matches[1];
        }
        if (preg_match('/decimal\((\d+),(\d+)\)/', $type, $matches)) {
            $meta['precision'] = (int)$matches[1];
            $meta['scale'] = (int)$matches[2];
        }
        if ($indexed) {
            $meta['index'] = true;
        }
        return !empty($meta) ? json_encode($meta) : null;
    }

    private function sanitizeControllerName(string $table): string {
        $name = substr($table, 2);
        $name = preg_replace('/[^a-z0-9_]+/i', '', $name);
        return strtolower($name);
    }

    public function sync() {
        $this->runData['route']['h1'] = 'Application Data Sync';
        $this->runData['route']['meta_title'] = 'Sync Application Data';
        $this->runData['data']['sync'] = $this->generateSyncReport();
        $this->runData['data']['microservices'] = $this->filterRestrictedMs(
            $this->db->select('s_ms', [], true, ['s_name' => 'ASC'])
        );
        // Inventory counts
        $tablesResult = $this->db->query('SHOW TABLES LIKE \'a\_%\'');
        $tableCount = is_array($tablesResult) ? count($tablesResult) : 0;
        $controllerCount = $this->db->query('SELECT COUNT(*) AS c FROM s_mscontroller WHERE s_type = :type', [':type' => 'DM']);
        $controllerTotal = is_array($controllerCount) && isset($controllerCount[0]['c']) ? (int)$controllerCount[0]['c'] : 0;
        $this->runData['data']['total_tables'] = $tableCount;
        $this->runData['data']['total_controllers'] = $controllerTotal;
        $pending = $this->getPendingSyncAction();
        if ($pending && empty($pending['action'])) {
            $this->clearPendingSyncAction();
            $pending = null;
        }
        $this->runData['data']['sync_confirm'] = $pending;
        $this->runData['data']['sync_logs'] = $this->readSyncLogs(10);
        return $this->runData;
    }

    public function runsync() {
        $this->assertDeveloperCapability('controller_edit');
        if ($this->runData['request']->method !== 'POST') {
            throw new \Exception('This operation requires POST.', 405);
        }
        $request = $this->runData['request'];
        $action = $request->post['action'] ?? '';
        if ($action === '') {
            $request->setAlert('No sync action specified.', 'danger');
            $this->redirectToSync();
        }
        $schemaService = $this->getSchemaService();
        $confirm = isset($request->post['confirm']);

        if (!$confirm) {
            $summary = $this->buildSyncSummary($action, $request->post);
            if (!$summary['success']) {
                $request->setAlert($summary['message'], 'danger');
                $this->redirectToSync();
            }
            $this->setPendingSyncAction([
                'action' => $action,
                'payload' => $summary['payload'],
                'message' => $summary['message'],
            ]);
            $request->setAlert('Review the pending sync action below to confirm or cancel.', 'warning');
            $this->redirectToSync();
        }

        $pending = $this->getPendingSyncAction();
        if (!$pending || $pending['action'] !== $action) {
            $request->setAlert('No matching pending sync action found.', 'danger');
            $this->redirectToSync();
        }
        try {
            $result = $this->executeSyncAction($action, $pending['payload'], $schemaService);
        } catch (\Throwable $e) {
            $this->appendSyncLog($action, $pending['message'], false, $e->getMessage());
            $this->clearPendingSyncAction();
            $request->setAlert('Sync failed: ' . $e->getMessage(), 'danger');
            $this->redirectToSync();
        }
        $this->appendSyncLog($action, $pending['message'], $result['success'], $result['message']);
        $this->clearPendingSyncAction();
        $request->setAlert($result['message'], $result['success'] ? 'success' : 'danger');
        $this->redirectToSync();
    }

    public function cancelsync() {
        $this->assertDeveloperCapability('controller_edit');
        $this->clearPendingSyncAction();
        $this->runData['request']->setAlert('Pending sync action cancelled.', 'info');
        $this->redirectToSync();
    }

    private function getSchemaService(): DataSchemaService {
        if (!$this->schemaService instanceof DataSchemaService) {
            $this->schemaService = new DataSchemaService($this->db, $this->errorHandler);
        }
        return $this->schemaService;
    }

    private function redirectToSync(): void {
        $redirectUrl = $this->runData['route']['rad_admin_url'] . '/appdata/sync';
        header("Location: {$redirectUrl}");
        exit;
    }

    private function setPendingSyncAction(array $data): void {
        $_SESSION['appdata_sync_confirm'] = $data;
    }

    private function getPendingSyncAction(): ?array {
        return $_SESSION['appdata_sync_confirm'] ?? null;
    }

    private function clearPendingSyncAction(): void {
        unset($_SESSION['appdata_sync_confirm']);
    }

    private function buildSyncSummary(string $action, array $payload): array {
        $report = $this->generateSyncReport();
        switch ($action) {
            case 'repair_tables':
                $missing = $report['missing_tables'] ?? [];
                if (empty($missing)) {
                    return ['success' => false, 'message' => 'There are no missing tables to create.'];
                }
                $names = array_map(function ($entry) {
                    return $entry['controller']['s_name'] ?? '';
                }, $missing);
                return [
                    'success' => true,
                    'message' => sprintf('Create tables for %d controller(s): %s', count($missing), implode(', ', $names)),
                    'payload' => [],
                ];
            case 'sync_columns':
                $controllerId = (int)($payload['controller_id'] ?? 0);
                if ($controllerId > 0) {
                    $controller = $this->db->select('s_mscontroller', ['id' => $controllerId], true);
                    if (empty($controller)) {
                        return ['success' => false, 'message' => 'Invalid controller selected for sync.'];
                    }
                    if ($this->isRestrictedMs((int)($controller[0]['s_ms_id'] ?? 0))) {
                        return ['success' => false, 'message' => 'You are not permitted to sync this controller.'];
                    }
                    $name = $controller[0]['s_name'];
                    return [
                        'success' => true,
                        'message' => 'Synchronize columns for controller ' . $name,
                        'payload' => ['controller_id' => $controllerId],
                    ];
                }
                if (empty($report['column_issues'])) {
                    return ['success' => false, 'message' => 'No column differences to repair.'];
                }
                return [
                    'success' => true,
                    'message' => 'Synchronize columns for all controllers with mismatched fields.',
                    'payload' => ['controller_id' => 0],
                ];
            case 'register_table':
                $tableName = $payload['table_name'] ?? '';
                $tableName = strtolower(trim($tableName));
                if ($tableName === '' || strpos($tableName, 'a_') !== 0) {
                    return ['success' => false, 'message' => 'Invalid table name.'];
                }
                $orphanTables = $report['orphan_tables'] ?? [];
                if (!in_array($tableName, $orphanTables, true)) {
                    return ['success' => false, 'message' => 'Table is not available for registration.'];
                }
                $microserviceId = (int)($payload['microservice_id'] ?? 0);
                if ($microserviceId === 0) {
                    return [
                        'success' => true,
                        'message' => sprintf('Register table %s as a global data controller (s_ms_id = 0)', $tableName),
                        'payload' => [
                            'table_name' => $tableName,
                            'microservice_id' => 0,
                        ],
                    ];
                }
                $msRows = $this->db->select('s_ms', ['id' => $microserviceId], true);
                if (count($msRows) !== 1) {
                    return ['success' => false, 'message' => 'Select a valid microservicelet.'];
                }
                return [
                    'success' => true,
                    'message' => sprintf('Register table %s under microservicelet %s', $tableName, $msRows[0]['s_name']),
                    'payload' => [
                        'table_name' => $tableName,
                        'microservice_id' => $microserviceId,
                    ],
                ];
            default:
                return ['success' => false, 'message' => 'Unknown sync action requested.'];
        }
    }

    private function executeSyncAction(string $action, array $payload, DataSchemaService $schemaService): array {
        switch ($action) {
            case 'repair_tables':
                return $this->repairMissingTables($schemaService);
            case 'sync_columns':
                $controllerId = (int)($payload['controller_id'] ?? 0);
                return $this->syncColumnMismatches($schemaService, $controllerId);
            case 'register_table':
                return $this->registerExistingTable(
                    $schemaService,
                    $payload['table_name'] ?? '',
                    (int)($payload['microservice_id'] ?? 0)
                );
            default:
                return ['success' => false, 'message' => 'Unknown sync action.'];
        }
    }

    private function appendSyncLog(string $action, string $summary, bool $success, string $details = ''): void {
        $path = $this->getSyncLogPath();
        $this->ensureLogDirectory(dirname($path));
        $entry = [
            'timestamp' => date('c'),
            'action' => $action,
            'summary' => $summary,
            'result' => $success ? 'success' : 'failure',
            'details' => $details,
        ];
        file_put_contents($path, json_encode($entry) . PHP_EOL, FILE_APPEND);
    }

    private function readSyncLogs(int $limit = 10): array {
        $path = $this->getSyncLogPath();
        if (!file_exists($path)) {
            return [];
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }
        $lines = array_slice($lines, -1 * $limit);
        $entries = [];
        foreach (array_reverse($lines) as $line) {
            $decoded = json_decode($line, true);
            if (is_array($decoded)) {
                $entries[] = $decoded;
            }
        }
        return $entries;
    }

    private function getLatestSyncStatus(): ?array {
        $logs = $this->readSyncLogs(1);
        return $logs[0] ?? null;
    }

    private function getSyncLogPath(): string {
        $logDir = rtrim($this->runData['config']['dir']['log'] ?? (__DIR__ . '/../../log'), '/');
        return $logDir . '/appdata-sync.log';
    }

    private function ensureLogDirectory(string $dir): void {
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
    }

    private function getTableIndexes(string $tableName): array {
        $indexes = [];
        try {
            $rows = $this->db->query(sprintf('SHOW INDEX FROM `%s`', $tableName));
            foreach ($rows as $row) {
                $col = $row['Column_name'] ?? null;
                if ($col) {
                    $indexes[$col][] = $row;
                }
            }
        } catch (\Throwable $e) {
            return [];
        }
        return $indexes;
    }

    private function filterRestrictedMs(array $msList): array {
        $role = (new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []))->role();
        if ($role === 'system_admin') {
            return $msList;
        }
        return array_values(array_filter($msList, function ($ms) {
            $msId = (int)($ms['id'] ?? 0);
            if ($msId === 0) {
                return true;
            }
            return !\RadAdmin\VisibilityHelper::isRestrictedMs($msId, $this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        }));
    }

    private function filterControllersByMs(array $controllers): array {
        $role = (new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []))->role();
        if ($role === 'system_admin') {
            return $controllers;
        }
        $controllers = array_values(array_filter($controllers, function ($controller) {
            $msId = (int)($controller['s_ms_id'] ?? 0);
            if ($msId === 0) {
                return true;
            }
            return !\RadAdmin\VisibilityHelper::isRestrictedMs($msId, $this->runData['config'] ?? [], $this->runData['entity'] ?? []);
        }));
        return $controllers;
    }

    private function isRestrictedMs(int $msId): bool {
        $role = (new \Core\Sys\PrivilegeService($this->runData['config'] ?? [], $this->runData['entity'] ?? []))->role();
        if ($role === 'system_admin') {
            return false;
        }
        return \RadAdmin\VisibilityHelper::isRestrictedMs($msId, $this->runData['config'] ?? [], $this->runData['entity'] ?? []);
    }
}
