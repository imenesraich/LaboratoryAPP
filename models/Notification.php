<?php
class Notification
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getConnection();
    }

    // in Notification.php
    public function createForUser($userId, $eventId, $title, $message)
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO notifications (user_id, event_id, title, message, created_at)
        VALUES (:user_id, :event_id, :title, :message, NOW())
    ");
        return $stmt->execute([
            'user_id' => $userId,
            'event_id' => $eventId,
            'title' => $title,
            'message' => $message
        ]);
    }

    public function createForExternal($email, $eventId, $title, $message)
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO notifications_external (email, event_id, title, message, created_at)
        VALUES (:email, :event_id, :title, :message, NOW())
    ");
        return $stmt->execute([
            'email' => $email,
            'event_id' => $eventId,
            'title' => $title,
            'message' => $message
        ]);
    }
    public function getForUser($userId)
    {
        $stmt = $this->pdo->prepare("
        SELECT n.*, e.title as event_title, ed.event_date
        FROM notifications n
        JOIN events e ON n.event_id = e.id
        JOIN event_dates ed ON ed.event_id=e.id
        WHERE n.user_id = :user_id
        ORDER BY n.created_at DESC
    ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getUnreadForUser($userId)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM notifications 
            WHERE user_id = :user_id AND is_read = FALSE
            ORDER BY created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
