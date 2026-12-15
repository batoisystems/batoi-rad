<?php
namespace RadAdmin;
use Core\Sys\HomeDashboardService;
class Home{
    private $runData = [];
    public function __construct(array $runData) {
        $this->runData = $runData;
    }
    public function view() {
        $this->runData['route']['h1'] = 'RAD Admin Dashboard';
        $this->runData['route']['meta_title'] = 'RAD Admin Dashboard';
        $privileges = new \Core\Sys\PrivilegeService($this->runData['config'], $this->runData['entity']);
        $showOperations = $privileges->role() === 'system_admin';
        $showCodeTools = $privileges->canAccessCodeTools();
        $this->runData['data']['show_operations'] = $showOperations;
        $this->runData['data']['show_code_tools'] = $showCodeTools;
        if ($showOperations || $showCodeTools) {
            $this->runData['data']['dashboard'] = HomeDashboardService::readSnapshot($this->runData['config']);
        }
        return $this->runData;
    }
    
}
