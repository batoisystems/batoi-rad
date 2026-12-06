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
        if (!\Core\Sys\DeveloperToolPolicy::isDeveloperProfile() || !$privileges->can('source_read')) {
            $this->runData['data']['lite_dashboard'] = true;
            return $this->runData;
        }
        $this->runData['data']['dashboard'] = HomeDashboardService::readSnapshot($this->runData['config']);
        return $this->runData;
    }
    
}
