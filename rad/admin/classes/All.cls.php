<?php
namespace RadAdmin;

require_once __DIR__ . '/RadAdminNavigation.cls.php';

class All {
    private $runData = [];

    public function __construct(array $runData) {
        $this->runData = $runData;
    }

    public function view() {
        $this->runData['route']['h1'] = 'All RAD Admin';
        $this->runData['route']['meta_title'] = 'All RAD Admin';
        $this->runData['route']['breadcrumb'] = ['All RAD Admin' => ''];

        $query = $this->runData['request']->get['q'] ?? '';
        $this->runData['data']['directory_query'] = is_string($query) ? mb_substr(trim($query), 0, 120) : '';
        $this->runData['data']['admin_navigation'] = RadAdminNavigation::sections(
            $this->runData['config'] ?? [],
            $this->runData['entity'] ?? []
        );
        return $this->runData;
    }
}
