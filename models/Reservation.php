<?php
class Reservation {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
    }
    public function getAllReservations(){
        $stmt = $this->pdo->prepare("
            SELECT r.*, e.name AS equipment_name, t.name AS team_name, u.full_name AS user_name 
            FROM reservations r
            LEFT JOIN equipments e ON r.equipment_id = e.id
            LEFT JOIN teams t ON r.team_id = t.id
            LEFT JOIN users u ON r.user_id = u.id
            ORDER BY r.start_time DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getReservationsForEquipment($equipment_id, $from = null, $to = null){
        $sql = "SELECT r.* FROM reservations r WHERE r.equipment_id = :equipment_id";
        $params = ['equipment_id'=>$equipment_id];
        if($from){ $sql .= " AND DATE(r.start_time) >= :from"; $params['from']=$from; }
        if($to){ $sql .= " AND DATE(r.start_time) <= :to"; $params['to']=$to; }
        $sql .= " ORDER BY r.start_time";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRservation($id){
        $stmt = $this->pdo->prepare("SELECT * FROM reservations WHERE id = :id");
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function isEquipmentAvailable($equipment_id, $start_time, $end_time){
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM reservations
            WHERE equipment_id = :equipment_id
              AND status = 'approved'
              AND NOT (end_time <= :start_time OR start_time >= :end_time)
        ");
        $stmt->execute([
            'equipment_id' => $equipment_id,
            'start_time' => $start_time,
            'end_time' => $end_time
        ]);
        return $stmt->fetchColumn() == 0;
    }

 
    public function addReservation($equipment_id, $team_id, $user_id, $start_time, $end_time){
        $status = $this->isEquipmentAvailable($equipment_id, $start_time, $end_time) ? 'approved' : 'pending';

        $stmt = $this->pdo->prepare("
            INSERT INTO reservations 
                (equipment_id, team_id, user_id, start_time, end_time, status)
            VALUES 
                (:equipment_id, :team_id, :user_id, :start_time, :end_time, :status)
        ");

        $ok = $stmt->execute([
            'equipment_id'=>$equipment_id,
            'team_id'=>$team_id,
            'user_id'=>$user_id,
            'start_time'=>$start_time,
            'end_time'=>$end_time,
            'status'=>$status
        ]);

        return $ok ? $status : false;
    }

    public function updateEquipmentStatus(){
        $now = date('Y-m-d H:i:s');

        // Default: all equipment free
        $this->pdo->exec("UPDATE equipments SET status = 'libre'");

        // Occupied if any approved reservation is active now
        $stmt = $this->pdo->prepare("
            UPDATE equipments e
            JOIN reservations r ON e.id = r.equipment_id
            SET e.status = 'occupied'
            WHERE r.status = 'approved' AND :now BETWEEN r.start_time AND r.end_time
        ");
        $stmt->execute(['now'=>$now]);
    }

 
    public function deleteReservation($id){
        $stmt = $this->pdo->prepare("DELETE FROM reservations WHERE id = :id");
        return $stmt->execute(['id'=>$id]);
    }

    public function getConflictingReservations($equipment_id){
        $stmt = $this->pdo->prepare("
            SELECT r.*, e.name AS equipment_name, t.name AS team_name 
            FROM reservations r
            LEFT JOIN equipments e ON r.equipment_id = e.id
            LEFT JOIN teams t ON r.team_id = t.id
            WHERE r.equipment_id = :equipment_id
            ORDER BY r.start_time DESC
        ");
        $stmt->execute(['equipment_id'=>$equipment_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserReservations($user_id){
        $stmt = $this->pdo->prepare("
            SELECT r.*, e.name AS equipment_name, et.name AS equipment_type 
            FROM reservations r
            LEFT JOIN equipments e ON r.equipment_id = e.id
            LEFT JOIN equipment_types et ON e.type_id = et.id
            WHERE r.user_id = :user_id
            ORDER BY r.start_time DESC
        ");
        $stmt->execute(['user_id'=>$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReservationHistory($from_date = null, $to_date = null, $limit = 100){
        $sql = "SELECT r.*, e.name AS equipment_name, t.name AS team_name, u.full_name AS user_name 
                FROM reservations r
                LEFT JOIN equipments e ON r.equipment_id = e.id
                LEFT JOIN teams t ON r.team_id = t.id
                LEFT JOIN users u ON r.user_id = u.id";
        $params = [];
        if($from_date){ 
            $sql .= " WHERE DATE(r.start_time) >= :from_date";
            $params['from_date'] = $from_date;
        }
        if($to_date){
            $sql .= $from_date ? " AND " : " WHERE ";
            $sql .= "DATE(r.start_time) <= :to_date";
            $params['to_date'] = $to_date;
        }
        $sql .= " ORDER BY r.start_time DESC LIMIT :limit";
        $stmt = $this->pdo->prepare($sql);
        foreach($params as $key => $value){
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    public function getOccupancyRate(){
        $stmt = $this->pdo->prepare("
            SELECT e.id, e.name, COUNT(r.id) AS total_reservations, 
                   COALESCE(e.status, 'libre') AS current_status
            FROM equipments e
            LEFT JOIN reservations r ON e.id = r.equipment_id
            GROUP BY e.id, e.name, e.status
            ORDER BY total_reservations DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    public function getReservationsByUser(){
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.full_name, COUNT(r.id) AS reservation_count
            FROM users u
            LEFT JOIN reservations r ON u.id = r.user_id
            GROUP BY u.id, u.full_name
            HAVING COUNT(r.id) > 0
            ORDER BY reservation_count DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReservationStats(){
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) AS total_reservations,
                COUNT(DISTINCT equipment_id) AS equipment_count,
                COUNT(DISTINCT user_id) AS user_count,
                COUNT(DISTINCT team_id) AS team_count
            FROM reservations
        ");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: ['total_reservations'=>0, 'equipment_count'=>0, 'user_count'=>0, 'team_count'=>0];
    }
    public function updateReservation($id, $start_time, $end_time){
    $stmt = $this->pdo->prepare("UPDATE reservations SET start_time = :start_time, end_time = :end_time WHERE id = :id");
    return $stmt->execute([
        'id' => $id,
        'start_time' => $start_time,
        'end_time' => $end_time
    ]);
   
}
     public function setStatus($id, $status){
        $allowed = ['pending','approved','rejected'];
        if(!in_array($status, $allowed)) return false;
        $stmt = $this->pdo->prepare("UPDATE reservations SET status = :status WHERE id = :id");
        return $stmt->execute(['status'=>$status,'id'=>$id]);}

    public function getApprovedReservations(){
        $stmt = $this->pdo->prepare("
            SELECT r.*, e.name AS equipment_name, u.full_name AS user_name, t.name AS team_name
            FROM reservations r
            LEFT JOIN equipments e ON r.equipment_id = e.id
            LEFT JOIN teams t ON r.team_id = t.id
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.status = 'approved'
            ORDER BY r.start_time DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getApprovedForEquipment($equipment_id){
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.full_name AS user_name, t.name AS team_name
            FROM reservations r
            LEFT JOIN users u ON r.user_id = u.id
            LEFT JOIN teams t ON r.team_id = t.id
            WHERE r.equipment_id = :equipment_id AND r.status = 'approved'
            ORDER BY r.start_time DESC
        ");
        $stmt->execute(['equipment_id'=>$equipment_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    
}
}
?>
