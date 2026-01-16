<?php
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/RoleController.php';
require_once __DIR__ . '/controllers/TeamContoller.php';
require_once __DIR__ . '/controllers/ProjectController.php';
require_once __DIR__ . '/controllers/PublicationController.php';
require_once __DIR__ . '/controllers/StatisticsController.php';
require_once __DIR__ . '/controllers/EquipmentController.php';
require_once __DIR__ . '/controllers/authController.php';
require_once __DIR__ . '/controllers/creatUserController.php';
require_once __DIR__ . '/controllers/ProfilController.php';
require_once __DIR__ . '/controllers/dashboardController.php';
require_once __DIR__ . '/views/admin/addEvent.php';

require_once __DIR__ . '/controllers/labController.php';
require_once __DIR__ . '/controllers/EventController.php';
require_once __DIR__ . '/controllers/NotificationController.php';
require_once __DIR__ . '/controllers/HomeController.php';

require_once __DIR__ . '/controllers/publicationTypeController.php';

require_once __DIR__ . '/config/db.php';
$adminController = new AdminController();
$homeController = new HomeController();
$roleController = new RoleController();
$teamController = new TeamContoller();
$projectController = new ProjectController();
$publicationController = new PublicationController();
$statisticsController = new StatisticsController();
$equipmentController = new EquipmentController();

$database = new Database();
$pdo = $database->getConnection();
$AuthController = new authController($pdo);
$creatUserController = new creatUserController($pdo);
$profileController = new ProfileController($pdo);
$dashboarduser = new DashboardController($pdo);
$LabController = new LabController($pdo);
$eventController = new EventController();
$action = $_GET['action'] ?? 'dashboard';

switch ($action) {
    case 'dashboard':
        $adminController->dashboard();
        break;
    case 'addUserForm':
        $adminController->addUserForm();
        break;
    case 'addUser':
        $adminController->addUser($_POST['username'], $_POST['full_name'], $_POST['email'], $_POST['password']);
        break;
    case 'editUserForm':
        $adminController->editUserForm($_GET['user_id']);
        break;
    case 'editUser':
        $adminController->editUser($_POST['username'], $_POST['full_name'], $_POST['email'], $_POST['password']);
        break;
    case 'deleteUser':
        $adminController->deleteUser($_GET['user_id']);
        break;
    case 'editUserRolesForm':
        $roleController->editUserRolesForm($_GET['user_id']);
        break;

    case 'updateUserRole':
        $roleController->updateUserRole($_POST['user_id'], $_POST['old_role_id'], $_POST['role_id']);
        break;

    case 'addUserRole':
        $roleController->addUserRole($_POST['user_id'], $_POST['role_id']);
        break;

    case 'deleteUserRole':
        $roleController->deleteUserRole($_GET['user_id'], $_GET['role_id']);
        header("Location: index.php?action=editUserRolesForm&user_id=" . $_GET['user_id']);
        break;

    case 'team':
        $teamController->getAllTeams();
        break;
    case 'getTeam':
        $teamController->getTeam($_GET);
        break;
    case 'addTeamForm':
        require __DIR__ . '/views/admin/AddTeam.php';
        $view = new AddTeam();
        $view->render();
        break;
    case 'addTeam':
        $teamController->createTeam($_POST);
        break;
    case 'updateTeam':
        $teamController->updateTeam($_POST);
        break;
    case 'deleteTeam':
        $teamController->deleteTeam($_GET);
        break;
    case 'assignUserToTeam':
        $teamController->assignUserToTeam($_POST);
        break;
    case 'removeUserFromTeam':
        $teamController->removeUserFromTeam($_POST);
        break;

    case 'projects':
        $projectController->index();
        break;
    case 'showProject':
        $projectController->show($_GET['id']);
        break;
    case 'addProjectForm':
        $projectController->addProjectForm();
        break;
    case 'addProject':
        $projectController->create($_POST);
        break;
    case 'updateProject':
        $projectController->update($_POST);
        break;
    case 'deleteProject':
        $projectController->delete($_GET['id']);
        break;
    case 'addProjectMember':
        $projectController->addMember($_POST);
        break;
    case 'removeProjectMember':
        $projectController->removeMember($_POST);
        break;
    case 'addProjectTeam':
        $projectController->addTeam($_POST);
        break;
    case 'removeProjectTeam':
        $projectController->removeTeam($_POST);
        break;
    case 'projectByCategory':
        $projectController->projectsByCategoryPage();
        break;
    case 'filteredProjects':
        $projectController->filteredProjectsPage();
        break;
    case 'publications':
        $publicationController->pending();
        break;
    case 'viewPublication':
        $publicationController->view($_GET['id']);
        break;
    case 'validatePublication':
        $publicationController->validate($_GET['id']);
        break;
    case 'refusePublication':
        $publicationController->refuse($_GET['id']);
        break;
    case 'deletePublication':
        $publicationController->delete($_GET['id']);
        break;
    case 'updatePublicationStatus':
        $publicationController->updateStatus();
        break;
    case 'addPublicationForm':
        $publicationController->addPublicationForm();
        break;
    case 'createPublication':
        $publicationController->createPublication();
        break;
    case 'requestPublicationType':
        $publicationController->requestPublicationType();
        break;
    case 'viewProjectPublic':
        if (isset($_GET['id'])) {
            $projectController->viewPublic($_GET['id']);
        } else {
            echo "<p>ID de projet manquant.</p>";
        }
        break;

    case 'publicationTypes':
        (new PublicationTypeController())->getAllTypes();
        break;

    case 'approvePublicationType':
        (new PublicationTypeController())->approveType($_GET['id']);
        break;

    case 'refusePublicationType':
        (new PublicationTypeController())->refuseType($_GET['id']);
        break;

    case 'deletePublicationType':
        (new PublicationTypeController())->deleteType($_GET['id']);
        break;

    case 'statistics':
        $statisticsController->dashboard();
        break;
    case 'generateProjectPDF':
        $statisticsController->generatePDF();
        break;

    case 'equipmentDashboard':
        $equipmentController->dashboard();
        break;

    case 'Acceptreservation':
        $equipmentController->Acceptreservation($_GET['id']);
        break;
    case 'ViewPublicationPublic':
        $publicationController->viewPublic($_GET['id']);
        break;

    case 'scheduleMaintenance':
        $equipmentController->scheduleMaintenance();
        break;
    case 'deleteReservation':
        $equipmentController->deleteReservation();
        break;
    case 'approveMaintenance':
        $equipmentController->approveMaintenance();
        break;
    case 'reservationHistory':
        $equipmentController->reservationHistory();
        break;
    case 'addReservationForm':
        $equipmentController->addReservationForm();
        break;
    case 'addReservation':
        $equipmentController->addReservation($_POST);
        break;
    case 'editReservation':
        $equipmentController->editReservation($_GET['id']);
        break;
    case 'updateReservation':
        $equipmentController->updateReservation($_POST);
        break;
    case 'deleteReservationUser':
        $equipmentController->deleteReservationUser($_GET['id']);
        break;

    case 'events':
        $eventController->index();
        break;
    case 'viewEvent':
        $eventController->show($_GET['id']);
    case 'show Event':
        $eventController->show($_GET['id']);
        break;

    case 'createEvent': // show the form
        $eventTypes = (new Event())->getEventTypes();
        (new EventCreateView($eventTypes))->render();
        break;

    case 'storeEvent': // handle submission
        $eventController->store();
        break;

    case 'approveEvent':

        $eventController->approve($_GET['id']);
        break;

    case 'rejectEvent':

        $eventController->reject($_GET['id']);
        break;
    /*==================================================*/
    case 'login':
        $AuthController->login();
        break;
    case 'logout':
        $AuthController->logout();
        break;
    case 'register':
        $creatUserController->register();
        break;
    case 'profile':
        $profileController->edit();
        break;
    case 'Userdashboard':
        $dashboarduser->index();
        break;
    case 'labInfo':
        $LabController->index();
        break;
    case 'MemberPublication':
        $user_id = $_GET['id'] ?? null; // get from URL
        $publicationController->getPublicationsByUser($user_id);
        break;
    case 'TeamPublications':
        $team_id = $_GET['team_id'] ?? null;
        $publicationController->getTeamPublications($team_id);
        break;
    case 'PublicPublications':
        $publicationController->publicList();
        break;
    //////////////////////////::
    // Notifications
    case 'notifications':
        $userId = $_SESSION['user_id'] ?? 0; // get current user ID from session
        (new NotificationController())->index($userId);
        break;

    case 'ViewPublicationpublic':
        $publicationController->publicList();
        break;
    case 'viewPublicationPublic':
        if (isset($_GET['id'])) {
            $publicationController->viewPublic($_GET['id']);
        } else {
            echo "<p>ID de publication manquant.</p>";
        }
        break;
    case "publicEquipment":
        $equipmentController->publicIndex();
        break;
    case "homePage":
        $homeController->index();
        break;
    case 'viewEventPublic':
        if ($_GET['id']) {
            $eventController->viewPublic($_GET['id']);
        } else {
            echo "<p>ID de l'événement manquant.</p>";
        }
        break;
    case 'publicEvents':
        $eventController->publicEvents();
        break;
    case 'publicUsers':
        $adminController->publicUsers();
        break;
case 'publicUserProfile':
    $adminController->publicUserInfo($_GET['id']);
    break;
    case 'addEquipmentForm':
    $equipmentController->addEquipmentForm();
    break;

case 'storeEquipment':
    $equipmentController->storeEquipment();
    break;
    case 'userReservations':
    $equipmentController->userReservations();
    break;



    default:
        echo "Page not found!";
}
