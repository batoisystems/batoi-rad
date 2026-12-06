<?php
namespace RadAdmin;
use DateTime;
use Core\Sys\WorkspaceService;
use Core\Sys\HomeDashboardService;
class Home{
    private $runData = [];
    private $db;
    private $errorHandler;
    private $dashboardService;
    public function __construct(array $runData) {
        $this->runData = $runData;
        $this->db = $runData['db'];
        $this->errorHandler = $runData['errorHandler'];
    }
    public function view() {
        $this->runData['route']['h1'] = 'RAD Admin Dashboard';
        $this->runData['route']['meta_title'] = 'RAD Admin Dashboard';
        $privileges = new \Core\Sys\PrivilegeService($this->runData['config'], $this->runData['entity']);
        if (!\Core\Sys\DeveloperToolPolicy::isDeveloperProfile() || !$privileges->can('source_read')) {
            $this->runData['data']['lite_dashboard'] = true;
            return $this->runData;
        }
        $workspaceService = new WorkspaceService($this->db);
        $this->dashboardService = new HomeDashboardService($this->runData['config'], $workspaceService, $this->db);
        $forceRefresh = strtoupper((string)($this->runData['request']->get['refresh'] ?? 'N')) === 'Y';
        $scope = strtolower((string)($this->runData['request']->get['scope'] ?? 'all'));
        $scope = in_array($scope, ['all', 'logs'], true) ? $scope : 'all';
        $this->runData['data']['dashboard'] = $this->dashboardService->getDashboardData($forceRefresh, $scope);
        return $this->runData;
    }
    
}
