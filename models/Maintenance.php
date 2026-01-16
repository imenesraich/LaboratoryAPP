<?php
class Maintenance {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function scheduleMaintenance($equipment_id, $start_date, $end_date = null, $description = null){
        $stmt = $this->pdo->prepare("INSERT INTO maintenance (equipment_id, start_date, end_date, description) VALUES (:equipment_id, :start_date, :end_date, :description)");
        return $stmt->execute(['equipment_id'=>$equipment_id,'start_date'=>$start_date,'end_date'=>$end_date,'description'=>$description]);
    }

    public function getAllMaintenances($limit = 50){
        $stmt = $this->pdo->prepare("SELECT m.*, e.name AS equipment_name FROM maintenance m LEFT JOIN equipments e ON m.equipment_id = e.id ORDER BY m.start_date DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMaintenanceById($id){
        $stmt = $this->pdo->prepare("SELECT m.*, e.name AS equipment_name FROM maintenance m LEFT JOIN equipments e ON m.equipment_id = e.id WHERE m.id = :id");
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteMainten($id){
        $stmt = $this->pdo->prepare("DELETE FROM maintenance WHERE id = :id");
        return $stmt->execute(['id'=>$id]);
    }
}
?>