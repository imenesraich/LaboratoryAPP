<?php
session_start();
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Projects.php';
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../models/Reservation.php';

require_once __DIR__ . "/../views/layouts/DashboardLayout.php";
require_once __DIR__ . "/../views/layouts/UserLayout.php";

require_once __DIR__ . '/../views/components/UserSidebarView.php';
require_once __DIR__ . '/../views/old-view/dashboard.php';
class DashboardController
{
    private $userModel;
    private $projectModel;
    private $publicationModel;
    private $reservationModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
        $this->projectModel = new Projects($pdo);
        $this->publicationModel = new Publication($pdo);
        $this->reservationModel = new Reservation($pdo);
    }

    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $userId = $_SESSION['user_id'];
          $publications = $this->publicationModel->getUserPublications($userId);

        foreach ($publications as &$p) {
            $p['authors'] = $this->publicationModel->getAuthorsString($p['id']);
        }
        unset($p);

        $data = [
            'user' => $this->userModel->getUserById($userId),
            'projects' => $this->projectModel->getProjectbyUserId($userId),
            'publications' => $publications,
            'reservations' => $this->reservationModel->getUserReservations($userId)
        ];

        $contentView = new DashboardView($data);
        $layout=new DashboardLayout($contentView,new UserSidebarView()); 
        //$sidebarView = new UserSidebarView();
        //$layout = new DashboardLayout($contentView, $sidebarView, "Mon Dashboard");
        $layout->render();
    }
}
?>
