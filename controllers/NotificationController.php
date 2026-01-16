<?php
require_once __DIR__ .'/../views/layouts/adminLayout.php';
require_once __DIR__ .'/../views/old-view/NotifiactionView.php';
require_once __DIR__ .'/../models/Notification.php';
class NotificationController
{
    private $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new Notification();
    }

    public function index($userId)
    {
        $notifications = $this->notificationModel->getForUser($userId);

        // Load view
        $view = new NotificationView($notifications);
        $layout = new AdminLayout($view, new SideBare(), null, 'My Notifications');
        $layout->render();
    }
}
