<?php
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../views/admin/EventView.php';
require_once __DIR__ . '/../views/admin/viewEvent.php';
require_once __DIR__ . '/../config/Mailer.php';
require_once __DIR__ . '/../views/VisitorView/EventPublic.php'; 
require_once __DIR__ . '/../views/VisitorView/EvenPublicview.php';

class EventController
{
    private $model;
    private $user;

    public function __construct()
    {
        $database = new Database();
        $pdo = $database->getConnection();
        $this->model = new Event();
        $this->user = new User($pdo);
    }

    public function index()
    {
        $events = $this->model->getAllEvents();

        (new EventView($events))->render();
    }

    public function show($id)
    {
        $event = $this->model->getEventById($id);
        $equipement = $this->model->getEventEquippent($id);
        $eventDates = $this->model->getEventDates($id);
        if (!$event)
            die("Event not found");
        $view = new EventDetailsView($event, $eventDates, $equipement);
        $layout = new AdminLayout($view, new SideBare(), null, 'Event Details');
        $layout->render();
    }
   public function store()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $type_id = $_POST['type_id'] ?? '';
        $registration_link = $_POST['registration_link'] ?? null;
        $event_date = $_POST['event_date'] ?? '';
        $start_time = $_POST['start_time'] ?? '';
        $end_time = $_POST['end_time'] ?? '';
        $userId = 1; // Replace with logged-in user ID

        if (!$title || !$description || !$type_id || !$event_date || !$start_time || !$end_time) {
            die("All fields are required.");
        }

        // Event data
        $data = [
            'title' => $title,
            'description' => $description,
            'type_id' => $type_id,
            'registration_link' => $registration_link
        ];

        // Create event
        $eventId = $this->model->createEvent($data, $userId);

        // Create event date
        $this->model->createEventDate($eventId, $event_date, $start_time, $end_time);

        header("Location: index.php?action=events");
        exit;
    } else {
        die("Invalid request method");
    }
}


  public function approve($id)
{
   
    $this->model->approveEvent($id);
    
   
    $event = $this->model->getEventById($id);

    $users = $this->user->getUser(); // make sure this returns an array of users with 'email'
    $subject = "Event Approved";
    $registrationLink = $event['registration_link'] ?? '[GOOGLE_FORM_LINK]';
    $message = "Hello,<br><br>A new event is organized.<br>";
    $message .= "You can register here: <a href='{$registrationLink}'>Register</a><br><br>Thank you.";

    foreach ($users as $user) {
        if (!empty($user['email'])) {
            Mailer::send($user['email'], $subject, $message);
        }
    }

    header("Location: index.php?action=events");
    exit;
}


    public function reject($id)
    {
        $this->model->rejectEvent($id);
        header("Location: index.php?action=events");
        exit;
    }
    public function sendEventReminders()
{
    $eventModel = $this->model;
    $userModel = $this->user;
    $notificationModel = new Notification();

    $upcomingEvents = $eventModel->getUpcomingEvents(2); // 2 days

    foreach ($upcomingEvents as $event) {
        $title = "Reminder: Event Coming Soon - " . $event['title'];
        $registrationLink = $event['registration_link'] ?? '[GOOGLE_FORM_LINK]';
        $message = "Hello,<br><br>The event <strong>{$event['title']}</strong> is happening soon.<br>";
        $message .= "You can register here: <a href='{$registrationLink}'>Register</a><br><br>Don't miss it!";

        // Registered users via Google Form
        $registrations = $eventModel->getRegistrationsByEvent($event['id']);

        // System users
        $allUsers = $userModel->getAllUsers();

        foreach ($registrations as $reg) {
            // check if registered user exists in system
            $systemUser = $userModel->getByEmail($reg['email']);

            if ($systemUser) {
                $notificationModel->createForUser($systemUser['id'], $event['id'], $title, $message);
                Mailer::send($systemUser['email'], $title, $message);
            } else {
                $notificationModel->createForExternal($reg['email'], $event['id'], $title, $message);
            
                Mailer::send($reg['email'], $title, $message);
            }
        }
    }
}
public function viewPublic($id)
{
    $event = $this->model->getEventById($id);
    $equipement = $this->model->getEventEquippent($id);
    $eventDates = $this->model->getEventDates($id);

    $view = new EventPublicView($event, $eventDates, $equipement);

    
    $layout = new UserLayout("Event Details", $view);
    $layout->render();
}
public function publicEvents()
{
    $events = $this->model->getUpcomingEvents(30); // only approved
    (new EventPublicListView($events))->render();
}

}
?>