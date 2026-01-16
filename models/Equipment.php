<?php
class Equipment {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }

    public function getAllEquipments(){
        $stmt = $this->pdo->prepare("SELECT e.id, e.name, e.status, t.name AS type_name FROM equipments e LEFT JOIN equipment_types t ON e.type_id = t.id ORDER BY e.name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEquipment($id){
        $stmt = $this->pdo->prepare("SELECT e.*, t.name AS type_name FROM equipments e LEFT JOIN equipment_types t ON e.type_id = t.id WHERE e.id = :id");
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getEquipmentStatusCounts(){
        $stmt = $this->pdo->prepare("SELECT COALESCE(e.status,'unknown') AS status, COUNT(*) AS count FROM equipments e GROUP BY COALESCE(e.status,'unknown')");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setStatus($id, $status){
        $stmt = $this->pdo->prepare("UPDATE equipments SET status = :status WHERE id = :id");
        return $stmt->execute(['id'=>$id,'status'=>$status]);
    }
    public function createEquipment(string $name, int $type_id, string $status = 'available')
{
    $stmt = $this->pdo->prepare("
        INSERT INTO equipments (name, type_id, status)
        VALUES (:name, :type_id, :status)
    ");

    return $stmt->execute([
        'name' => $name,
        'type_id' => $type_id,
        'status' => $status
    ]);
}

public function getEquipmentTypes()
{
    $stmt = $this->pdo->query("SELECT id, name FROM equipment_types ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
?>