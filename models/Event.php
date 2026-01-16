<?php
require_once __DIR__ . '/../config/db.php';

class Event
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getConnection();
    }

    public function getAllEvents()
    {
        $stmt = $this->pdo->query("SELECT e.*, u.full_name as creator_name, et.name as type_name
                                   FROM events e
                                   LEFT JOIN users u ON e.created_by = u.id
                                   LEFT JOIN event_types et ON e.type_id = et.id
                                   ORDER BY e.id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEventById($id)
    {
        $stmt = $this->pdo->prepare("SELECT e.*, u.full_name as creator_name, et.name as type_name
                                     FROM events e
                                     LEFT JOIN users u ON e.created_by = u.id
                                     LEFT JOIN event_types et ON e.type_id = et.id
                                     WHERE e.id = :id");
        $stmt->execute(['id' => $id]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);





        return $event;
    }
    public function getEventEquippent($id)
    {
        $stmtEq = $this->pdo->prepare("SELECT eq.* FROM event_equipments ee
                                           JOIN equipments eq ON ee.equipment_id = eq.id
                                           WHERE ee.event_id = :id");
        $stmtEq->execute(['id' => $id]);
        return $stmtEq->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getEventDates($id){
        $stmt = $this->pdo->prepare('SELECT * FROM event_dates WHERE event_id = :id');
        $stmt->execute(['id'=> $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getEventTypes()
{
    $stmt = $this->pdo->query("SELECT id, name FROM event_types ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function createEvent($data, $userId, $isAdmin = false)
{
    $status = $isAdmin ? 'approved' : 'pending';
    $stmt = $this->pdo->prepare("
        INSERT INTO events (title, description, type_id, created_by, status, registration_link)
        VALUES (:title, :description, :type_id, :created_by, :status, :registration_link)
    ");
    $stmt->execute([
        'title' => $data['title'],
        'description' => $data['description'],
        'type_id' => $data['type_id'],
        'created_by' => $userId,
        'status' => $status,
        'registration_link' => $data['registration_link'] ?? null
    ]);
    return $this->pdo->lastInsertId();
}


    public function approveEvent($id)
    {
        $stmt = $this->pdo->prepare("UPDATE events SET status='approved' WHERE id=:id");
        return $stmt->execute(['id' => $id]);
    }

    public function rejectEvent($id)
    {
        $stmt = $this->pdo->prepare("UPDATE events SET status='rejected' WHERE id=:id");
        return $stmt->execute(['id' => $id]);
    }
    // in Event.php
public function getUpcomingEvents($daysAhead = 2)
{
    $stmt = $this->pdo->prepare("
        SELECT e.*, d.event_date, e.registration_link
        FROM events e
        JOIN event_dates d ON e.id = d.event_id
        WHERE e.status = 'approved'
        AND d.event_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
        AND d.event_date >= CURDATE()
    ");
    $stmt->execute(['days' => $daysAhead]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getRegistrationsByEvent($eventId)
{
    $stmt = $this->pdo->prepare("SELECT * FROM event_registrations WHERE event_id = :event_id");
    $stmt->execute(['event_id' => $eventId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function createEventDate($eventId, $date, $startTime, $endTime)
{
    $stmt = $this->pdo->prepare("
        INSERT INTO event_dates (event_id, event_date, start_time, end_time)
        VALUES (:event_id, :event_date, :start_time, :end_time)
    ");
    $stmt->execute([
        'event_id' => $eventId,
        'event_date' => $date,
        'start_time' => $startTime,
        'end_time' => $endTime
    ]);
    return $this->pdo->lastInsertId();
}



}
?>