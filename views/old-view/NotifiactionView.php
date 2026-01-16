<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/table.php';

class NotificationView extends BaseView
{
    private $notifications;

    public function __construct($notifications)
    {
        $this->notifications = $notifications;
    }

    public function render()
    {
        echo '<h1>My Notifications</h1>';

        if (empty($this->notifications)) {
            echo '<p>No notifications at the moment.</p>';
            return;
        }

        $headers = ['Event', 'Message', 'Date'];
        $keys = ['event_title', 'message', 'created_at'];

        $rows = [];
        foreach ($this->notifications as $n) {
            $rows[] = [
                'event_title' => htmlspecialchars($n['event_title']),
                'message' => htmlspecialchars($n['message']),
                'created_at' => htmlspecialchars($n['created_at'])
            ];
        }

        $table = new Table($headers, $keys, $rows);
        $table->render();
    }
}
?>
