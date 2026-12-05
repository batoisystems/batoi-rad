<?php
namespace Core\Sys;

class QueueController {
    private array $runData = [];
    private array $routeIndex = [];
    private Logger $logger;
    private Database $db;

    public function __construct(array $runData, \Core\Sys\View $view, \Core\Sys\ErrorHandler $errorHandler) {
        $this->runData = $runData;
        $this->routeIndex = $runData['route']['pathparts'] ?? [];
        $this->logger = $runData['logger'] ?? new Logger($runData['config']['dir']['log']);
        $this->db = $runData['db'];
    }

    public function handle() {
        array_shift($this->routeIndex);
        $action = $this->routeIndex[0] ?? 'run';
        if ($action === '' || $action === 'run') {
            $this->run();
            return;
        }
        header('Content-Type: application/json', true, 404);
        echo json_encode(['error' => 'Invalid queue action']);
        exit;
    }

    private function run(): void {
        $token = getenv('RAD_QUEUE_TOKEN');
        if (!filter_var(getenv('RAD_QUEUE_HTTP_ENABLED'), FILTER_VALIDATE_BOOL) || !is_string($token) || $token === '') {
            \Batoi\Rad\Http\JsonResponse::error('Queue endpoint is disabled.', 404);
        }
        if ($this->runData['request']->method !== 'POST') {
            header('Allow: POST');
            \Batoi\Rad\Http\JsonResponse::error('This operation requires POST.', 405);
        }
        $authorization = $this->runData['request']->headerItem['Authorization'] ?? '';
        if (!str_starts_with($authorization, 'Bearer ') || !hash_equals($token, substr($authorization, 7))) {
            \Batoi\Rad\Http\JsonResponse::error('Unauthorized.', 403);
        }
        $job = $this->runData['request']->post['job'] ?? null;
        if ($job !== null && (!is_string($job) || !preg_match('/^[A-Za-z0-9_-]+$/D', $job))) {
            \Batoi\Rad\Http\JsonResponse::error('Invalid queue job.', 400);
        }
        $service = new QueueService($this->db, $this->logger, $this->runData['config']);
        $result = $service->runDueJobs($job);
        \Batoi\Rad\Http\JsonResponse::send(['status' => 'ok', 'jobs' => $result]);
    }
}
