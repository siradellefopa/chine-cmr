<?php
require_once '../../app/models/Dashboard.php';

class DashboardController {
    private $model;

    public function __construct() {
        $this->model = new dashboard();
    }

    public function index() {
        $data = [
            'totalDeclarations' => $this->model->getTotalDeclarations(),
            'expeditionsInProgress' => $this->model->getExpeditionsInProgress(),
            'totalValue' => $this->model->getTotalValue(),
            'validatedDeclarations' => $this->model->getValidatedDeclarations(),
            'declarationsByStatus' => $this->model->getDeclarationsByStatus(),
            'recentActivities' => $this->model->getRecentActivities()
        ];

        require_once '../../app/views/dashboard.php';
    }
}
?>