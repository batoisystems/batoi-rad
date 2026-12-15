<?php
namespace RadAdmin;

use Batoi\Rad\Http\JsonResponse;
use Core\Sys\NotificationService;
use Core\Sys\TimeHelper;

class Notifications {
    private const PAGE_SIZES = [10, 25, 50, 100, 200];
    private $runData = [];
    private $db;
    private NotificationService $notificationService;

    public function __construct(array $runData) {
        $this->runData = $runData;
        $this->db = $runData['db'];
        $service = $runData['notificationService'] ?? null;
        $this->notificationService = $service instanceof NotificationService ? $service : new NotificationService($this->db);
    }

    public function view() {
        $this->runData['route']['h1'] = 'Notifications';
        $this->runData['route']['meta_title'] = 'Notifications';
        $this->runData['route']['breadcrumb'] = ['Notifications' => ''];

        $entityId = (int)($this->runData['entity']['id'] ?? 0);
        $superAdmin = $this->isSuperAdmin();
        $filters = $this->resolveFilters($superAdmin);
        $prefs = $this->loadProfilePrefs($entityId);
        $query = $this->runData['request']->get;
        $perPage = self::positiveInteger($query['per_page'] ?? $prefs['per_page'] ?? 25);
        if (!in_array($perPage, self::PAGE_SIZES, true)) {
            $perPage = 25;
        }
        $page = max(1, self::positiveInteger($query['page'] ?? null));
        $spaces = $this->loadSpaces($superAdmin, $entityId);
        if (!in_array($filters['scope'], ['inbox', 'workspace', 'all'], true) || !isset($spaces[$filters['space_id']])) {
            $filters['space_id'] = 0;
        }
        $list = $this->fetchNotifications($entityId, $filters, $spaces, $superAdmin, $perPage, $page);

        $this->runData['data'] = array_merge($this->runData['data'] ?? [], $list, [
            'filters' => $filters,
            'scope_options' => $this->getScopeOptions($superAdmin),
            'space_options' => $spaces,
            'page_sizes' => self::PAGE_SIZES,
            'per_page' => $perPage,
            'is_super_admin' => $superAdmin,
        ]);

        return $this->runData;
    }

    public function settings() {
        if (!$this->isSuperAdmin()) {
            throw new \Exception('Access denied.', 403);
        }

        $this->runData['route']['h1'] = 'Notification Settings';
        $this->runData['route']['meta_title'] = 'Notification Settings';
        $this->runData['route']['breadcrumb'] = [
            'Home' => $this->runData['route']['rad_admin_url'] . '/home/view',
            'Notifications' => $this->runData['route']['rad_admin_url'] . '/notifications/view',
            'Settings' => '',
        ];

        $definitions = $this->getSettingDefinitions();
        $settings = $this->loadSettings($definitions);

        if ($this->runData['request']->method === 'POST') {
            $token = $this->runData['request']->post['csrf_token'] ?? '';
            if (!$this->runData['request']->checkCSRFToken($token)) {
                $this->runData['route']['alert'] = 'danger';
                $this->runData['route']['alert_message'] = 'Security check failed. Please retry the form submission.';
            } else {
                $action = $this->runData['request']->post['action'] ?? '';
                if ($action === 'send_test') {
                    $entityId = (int)($this->runData['entity']['id'] ?? 0);
                    $message = trim((string)($this->runData['request']->post['test_message'] ?? 'Test notification'));
                    $result = $this->notificationService->logUserEvent($message, $entityId, [
                        'event_type' => 'test_notification',
                        'metadata' => ['activity_severity' => 'info'],
                    ]);
                    if ($result) {
                        $this->runData['request']->setAlert('Test notification queued.', 'success');
                    } else {
                        $this->runData['route']['alert'] = 'warning';
                        $this->runData['route']['alert_message'] = 'Unable to create the test notification. Check error logs.';
                    }
                } else {
                    $enabled = !empty($this->runData['request']->post['notifications_enabled']) ? 'Y' : 'N';
                    $mode = strtolower((string)($this->runData['request']->post['notifications_mode'] ?? 'both'));
                    $mode = in_array($mode, ['realtime', 'ingest', 'both'], true) ? $mode : 'both';
                    $severity = strtolower((string)($this->runData['request']->post['notifications_min_severity'] ?? 'info'));
                    $severity = in_array($severity, ['info', 'warn', 'critical'], true) ? $severity : 'info';

                    $this->saveSetting('notifications_enabled', $enabled, $definitions['notifications_enabled']['description']);
                    $this->saveSetting('notifications_mode', $mode, $definitions['notifications_mode']['description']);
                    $this->saveSetting('notifications_min_severity', $severity, $definitions['notifications_min_severity']['description']);

                    $this->runData['request']->setAlert('Notification settings updated.', 'success');
                    $settings = $this->loadSettings($definitions);
                }
            }
        }

        $this->runData['data']['settings'] = $settings;
        $this->runData['data']['setting_definitions'] = $definitions;
        return $this->runData;
    }

    private function resolveFilters(bool $superAdmin): array {
        $query = $this->runData['request']->get;
        $text = static fn (string $key, int $limit): string => isset($query[$key]) && is_string($query[$key])
            ? mb_substr(trim($query[$key]), 0, $limit) : '';
        $scope = $text('scope', 24);
        $status = $text('status', 24);
        $severity = strtolower($text('severity', 24));

        return [
            'scope' => isset($this->getScopeOptions($superAdmin)[$scope]) ? $scope : 'inbox',
            'space_id' => self::positiveInteger($query['space_id'] ?? null),
            'q' => $text('q', 200),
            'status' => in_array($status, ['unread', 'read', 'archived'], true) ? $status : 'active',
            'severity' => in_array($severity, ['info', 'warn', 'critical'], true) ? $severity : '',
            'event_type' => $text('event_type', 80),
        ];
    }

    private static function positiveInteger(mixed $value): int {
        return (is_string($value) || is_int($value))
            ? (int)filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : 0;
    }

    private function loadSpaces(bool $superAdmin, int $entityId): array {
        if ($superAdmin) {
            $rows = $this->db->query("SELECT id, s_name FROM s_space WHERE livestatus = '1' ORDER BY s_name");
        } else {
            $rows = $this->db->query(
                "SELECT DISTINCT s.id, s.s_name
                 FROM s_space_membership m INNER JOIN s_space s ON s.id = m.space_id
                 WHERE m.livestatus = '1' AND m.s_entity_id = :entity AND s.livestatus = '1'
                 ORDER BY s.s_name",
                [':entity' => $entityId]
            );
        }

        $spaces = [];
        foreach ($rows as $row) {
            $spaces[(int)$row['id']] = $row['s_name'] ?? ('Workspace #' . $row['id']);
        }
        return $spaces;
    }

    private function fetchNotifications(int $entityId, array $filters, array $spaces, bool $superAdmin, int $perPage, int $page): array {
        [$where, $params] = $this->notificationCriteria($entityId, $filters, $spaces);
        $stats = $this->db->query(
            'SELECT COUNT(*) AS total, COALESCE(SUM(COALESCE(s_is_read, 0) = 0), 0) AS unread ' . $where,
            $params
        );
        $total = (int)($stats[0]['total'] ?? 0);
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;
        $rows = $this->db->query(
            'SELECT id, s_user_id, space_id, s_message, s_definition, s_is_read, createstamp ' . $where
            . " ORDER BY createstamp DESC, id DESC LIMIT $perPage OFFSET $offset",
            $params
        );

        $timezone = TimeHelper::resolveTimezone(
            $this->runData['entity']['timezone'] ?? null,
            $this->runData['config']['sys']['timezone_default'] ?? null
        );
        foreach ($rows as &$row) {
            $definition = $this->decodeDefinition($row['s_definition'] ?? null);
            $metadata = array_replace($definition, is_array($definition['metadata'] ?? null) ? $definition['metadata'] : []);
            $userId = (int)($row['s_user_id'] ?? 0);
            $spaceId = (int)$row['space_id'];
            $row['scope_label'] = $userId > 0 ? 'Direct' : ($spaceId > 0 ? 'Workspace' : 'Global');
            $row['is_read'] = (int)($row['s_is_read'] ?? 0) === 1;
            $row['can_update'] = $superAdmin || ($entityId > 0 && $userId === $entityId);
            $rawSeverity = $metadata['activity_severity'] ?? $metadata['severity'] ?? 'info';
            $severity = is_string($rawSeverity) ? strtolower($rawSeverity) : 'info';
            $row['severity'] = match ($severity) {
                'warn', 'warning' => 'warn',
                'critical' => 'critical',
                default => 'info',
            };
            $row['event_type'] = is_string($metadata['event_type'] ?? null) ? $metadata['event_type'] : '';
            $row['link'] = self::safeNotificationLink($definition['link'] ?? $metadata['link'] ?? null);
            $row['time_label'] = TimeHelper::formatUtc($row['createstamp'], $timezone, 'j M Y, H:i T');
            $row['datetime'] = TimeHelper::formatUtc($row['createstamp'], $timezone, DATE_ATOM);
        }
        unset($row);

        return [
            'rows' => $rows,
            'total' => $total,
            'unread' => (int)($stats[0]['unread'] ?? 0),
            'page' => $page,
            'pages' => $pages,
        ];
    }

    private function notificationCriteria(int $entityId, array $filters, array $spaces): array {
        $sql = 'FROM s_notification WHERE livestatus = :lifecycle';
        $params = [':lifecycle' => $filters['status'] === 'archived' ? '2' : '1'];
        $scope = $filters['scope'];
        $shared = '(s_user_id IS NULL OR s_user_id = 0)';
        $audiences = [];
        if (in_array($scope, ['inbox', 'user'], true) && $entityId > 0) {
            $audiences[] = 's_user_id = :recipient';
            $params[':recipient'] = $entityId;
        }
        if (in_array($scope, ['inbox', 'workspace'], true) && $spaces) {
            $spaceParams = [];
            foreach (array_keys($spaces) as $index => $id) {
                $key = ':space' . $index;
                $params[$key] = $id;
                $spaceParams[] = $key;
            }
            $audiences[] = '(' . $shared . ' AND space_id IN (' . implode(', ', $spaceParams) . '))';
        }
        if (in_array($scope, ['inbox', 'global'], true)) {
            $audiences[] = '(' . $shared . ' AND space_id = 0)';
        }
        if ($scope !== 'all') {
            $sql .= ' AND (' . ($audiences ? implode(' OR ', $audiences) : '1=0') . ')';
        }
        if ($filters['space_id'] > 0) {
            $sql .= ' AND space_id = :workspace';
            $params[':workspace'] = $filters['space_id'];
        }
        if ($filters['status'] === 'unread' || $filters['status'] === 'read') {
            $sql .= ' AND COALESCE(s_is_read, 0) = :read_state';
            $params[':read_state'] = $filters['status'] === 'read' ? 1 : 0;
        }
        if ($filters['q'] !== '') {
            $sql .= " AND (s_message LIKE :message ESCAPE '!' OR s_definition LIKE :metadata ESCAPE '!')";
            $params[':message'] = '%' . strtr($filters['q'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $params[':metadata'] = $params[':message'];
        }
        if ($filters['severity'] !== '') {
            $value = 'LOWER(COALESCE(' . self::notificationMetadataSql('activity_severity') . ', '
                . self::notificationMetadataSql('severity') . ", 'info'))";
            $sql .= " AND (CASE $value WHEN 'warning' THEN 'warn' WHEN 'warn' THEN 'warn'"
                . " WHEN 'critical' THEN 'critical' ELSE 'info' END) = :severity";
            $params[':severity'] = $filters['severity'];
        }
        if ($filters['event_type'] !== '') {
            $sql .= ' AND ' . self::notificationMetadataSql('event_type') . ' = :event_type';
            $params[':event_type'] = $filters['event_type'];
        }

        return [$sql, $params];
    }

    private static function notificationMetadataSql(string $field): string {
        $json = "CASE WHEN JSON_VALID(s_definition) THEN s_definition ELSE '{}' END";
        return "COALESCE(NULLIF(JSON_UNQUOTE(JSON_EXTRACT($json, '$.metadata.$field')), 'null'), "
            . "NULLIF(JSON_UNQUOTE(JSON_EXTRACT($json, '$.$field')), 'null'))";
    }

    private static function safeNotificationLink(mixed $value): ?string {
        if (!is_string($value) || $value === '' || preg_match('/[\x00-\x20\x7f]|\\\\/', $value)) {
            return null;
        }
        if (str_starts_with($value, '/') && !str_starts_with($value, '//')) {
            return $value;
        }
        $parts = parse_url($value);
        return is_array($parts) && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            && !empty($parts['host']) && !isset($parts['user']) && !isset($parts['pass']) ? $value : null;
    }

    private function decodeDefinition($value): array {
        if (empty($value)) {
            return [];
        }
        if (is_array($value)) {
            return $value;
        }
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function loadProfilePrefs(int $entityId): array {
        if ($entityId <= 0) {
            return ['per_page' => 25];
        }
        $rows = $this->db->select('s_entity', ['id' => $entityId], true);
        if (empty($rows)) {
            return ['per_page' => 25];
        }
        $definition = $this->decodeDefinition($rows[0]['s_definition'] ?? null);
        $prefs = $definition['profile_prefs'] ?? [];
        if (!is_array($prefs)) {
            $prefs = [];
        }
        $prefs['per_page'] = $prefs['per_page'] ?? 25;
        return $prefs;
    }

    private function getScopeOptions(bool $superAdmin): array {
        $scopes = [
            'inbox' => 'Inbox',
            'workspace' => 'Workspace',
            'global' => 'Global',
            'user' => 'Direct',
        ];
        if ($superAdmin) {
            $scopes['all'] = 'All audiences';
        }
        return $scopes;
    }

    private function getSettingDefinitions(): array {
        return [
            'notifications_enabled' => [
                'label' => 'Notifications enabled',
                'description' => 'Master switch for generating notifications from activity metadata.',
                'default' => 'Y',
                'options' => [
                    'Y' => 'Enabled (generate notifications when activity_notify is true)',
                    'N' => 'Disabled (no notifications; activity logging still runs)',
                ],
            ],
            'notifications_mode' => [
                'label' => 'Delivery mode',
                'description' => 'Controls when notifications are created.',
                'default' => 'both',
                'options' => [
                    'realtime' => 'Realtime only (create notifications during live requests)',
                    'ingest' => 'Ingest only (create notifications during log ingestion)',
                    'both' => 'Both (realtime + ingest; ingest skips items already notified)',
                ],
            ],
            'notifications_min_severity' => [
                'label' => 'Minimum severity',
                'description' => 'Ignore activity entries below the selected severity threshold.',
                'default' => 'info',
                'options' => [
                    'info' => 'Info (include info, warn, critical)',
                    'warn' => 'Warn (include warn, critical)',
                    'critical' => 'Critical only',
                ],
            ],
        ];
    }

    private function loadSettings(array $definitions): array {
        $settings = [];
        foreach ($definitions as $handle => $definition) {
            $settings[$handle] = $this->getSettingValue($handle, (string)$definition['default']);
        }
        return $settings;
    }

    private function getSettingValue(string $handle, string $fallback): string {
        $rows = $this->db->select('s_config', ['s_config_handle' => $handle], true);
        if (!empty($rows)) {
            return (string)($rows[0]['s_config_value'] ?? $fallback);
        }
        return $fallback;
    }

    private function saveSetting(string $handle, string $value, string $description): void {
        $existing = $this->db->select('s_config', ['s_config_handle' => $handle], true);
        if (!empty($existing)) {
            $this->db->update(
                's_config',
                ['s_config_value' => $value, 's_description' => $description],
                ['s_config_handle' => $handle]
            );
            return;
        }
        $this->db->insert('s_config', [
            's_config_handle' => $handle,
            's_config_value' => $value,
            's_config_origin' => 'S',
            's_description' => $description,
        ]);
    }

    public function markread(): never {
        $this->updateNotifications('read');
    }

    public function archive(): never {
        $this->updateNotifications('archive');
    }

    public function restore(): never {
        $this->updateNotifications('restore');
    }

    private function updateNotifications(string $action): never {
        $request = $this->runData['request'];
        $json = str_starts_with(strtolower((string)($_SERVER['CONTENT_TYPE'] ?? '')), 'application/json');
        $payload = $json ? json_decode((string)file_get_contents('php://input'), true) : $request->post;
        $payload = is_array($payload) ? $payload : [];
        $submitted = match (true) {
            isset($payload['notification_id']) => [$payload['notification_id']],
            isset($payload['read_page']) && $action === 'read' => $payload['page_unread'] ?? [],
            default => $payload[$json ? 'ids' : 'selected'] ?? [],
        };
        $ids = [];
        foreach (array_slice(is_array($submitted) ? $submitted : [$submitted], 0, 200) as $value) {
            $id = self::positiveInteger($value);
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }

        $actor = (int)($this->runData['entity']['id'] ?? 0);
        $count = 0;
        $error = '';
        if ($actor <= 0) {
            $error = 'You do not have access to update notifications.';
        } elseif (!$ids) {
            $error = 'Select at least one notification.';
        } else {
            $params = [':actor' => $actor, ':current_state' => $action === 'restore' ? '2' : '1'];
            $keys = [];
            foreach (array_values($ids) as $index => $id) {
                $key = ':notification' . $index;
                $keys[] = $key;
                $params[$key] = $id;
            }
            $set = match ($action) {
                'archive' => "livestatus = '2'",
                'restore' => "livestatus = '1'",
                default => 's_is_read = 1',
            };
            $sql = "UPDATE s_notification SET $set, updatedby = :actor, updatestamp = NOW()"
                . ' WHERE livestatus = :current_state AND id IN (' . implode(', ', $keys) . ')';
            if (!$this->isSuperAdmin()) {
                $sql .= ' AND s_user_id = :owner';
                $params[':owner'] = $actor;
            }
            if ($action === 'read') {
                $sql .= ' AND COALESCE(s_is_read, 0) = 0';
            }
            $count = (int)$this->db->query($sql, $params);
        }

        if ($json) {
            if ($error !== '') {
                JsonResponse::send(['error' => $error], $actor <= 0 ? 403 : 422);
            }
            JsonResponse::send(['updated' => $count]);
        }

        $message = match ($action) {
            'archive' => 'archived',
            'restore' => 'restored',
            default => 'marked as read',
        };
        $request->setAlert(
            $error !== '' ? $error : ($count > 0
                ? sprintf('%d %s %s.', $count, $count === 1 ? 'notification' : 'notifications', $message)
                : 'No notifications were updated.'),
            $error !== '' ? 'warning' : ($count > 0 ? 'success' : 'info')
        );
        $filters = $this->resolveFilters($this->isSuperAdmin());
        $filters['per_page'] = self::positiveInteger($request->get['per_page'] ?? null);
        $filters['page'] = self::positiveInteger($request->get['page'] ?? null);
        header('Location: ' . $this->runData['route']['rad_admin_url'] . '/notifications/view?'
            . http_build_query(array_filter($filters)), true, 303);
        exit;
    }

    private function isSuperAdmin(): bool {
        $entity = $this->runData['entity'] ?? [];
        if (!empty($entity['id']) && (int)$entity['id'] === 1) {
            return true;
        }
        $roles = $entity['role_id'] ?? [];
        if (is_array($roles)) {
            return in_array(1, $roles, true);
        }
        return (int)$roles === 1;
    }
}
