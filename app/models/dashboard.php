<?php
require_once '../../config/database.php';

class Dashboard {
    private $conn;

    public function __construct() {
        $db = new database();
        $this->conn = $db->connect();
    }

    public function getTotalDeclarations() {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM declarations");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getExpeditionsInProgress() {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM shipments WHERE statut='en_mer'");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTotalValue() {
        $stmt = $this->conn->query("SELECT SUM(valeur) as total FROM declarations WHERE statut='valide'");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getValidatedDeclarations() {
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM declarations WHERE statut='valide'");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getDeclarationsByStatus() {
        $stmt = $this->conn->query("SELECT statut, COUNT(*) as total FROM declarations GROUP BY statut");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentActivities() {
        $stmt = $this->conn->query("SELECT * FROM activities ORDER BY created_at DESC LIMIT 10");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>