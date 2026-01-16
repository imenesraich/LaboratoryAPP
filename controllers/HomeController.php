<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Projects.php';
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../models/Event.php';
//require_once __DIR__ . '/../models/LabInfo.php';
require_once __DIR__ . '/../views/VisitorView/HomePage.php';

class HomeController {
    private $pdo;
    private $projectModel;
    private $publicationModel;
    private $eventModel;
    private $labInfoModel;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->getConnection();

        $this->projectModel = new Projects($this->pdo);
        $this->publicationModel = new Publication($this->pdo);
        $this->eventModel = new Event();
      //  $this->labInfoModel = new LabInfo($this->pdo);
    }

    public function index() {
        $projects = $this->projectModel->getLatestProjects(3);
        $publications = $this->publicationModel->getLatestPublications(3);
        $events = $this->eventModel->getUpcomingEvents(3);
          
        $labInfo = [
            'description' => 'Notre laboratoire se consacre à la recherche en biotechnologie et informatique.',
            'research_themes' => 'IA, Génétique, Bioinformatique'
        ];

        $view = new HomeView($projects, $publications, $events, $labInfo);
        $layout = new UserLayout('Accueil', $view);
        $layout->render();
    }
}
