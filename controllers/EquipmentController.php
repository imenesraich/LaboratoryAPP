<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Equipment.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Maintenance.php';
require_once __DIR__ . '/../models/User.php';

require_once __DIR__ . '/../views/admin/EquipmentDashboard.php';
require_once __DIR__ . '/../views/layouts/DashboardLayout.php';
require_once __DIR__ . '/../views/components/SideBare.php';
require_once __DIR__ . '/../views/admin/AddReservation.php';
require_once __DIR__ . '/../views/old-view/EditReservation.php';
require_once __DIR__ . '/../views/VisitorView/PublicEquipemenView.php';
require_once __DIR__ . '/../views/admin/AddEquipmentView.php'; 
require_once __DIR__ . '/../models/Roles.php';
require_once __DIR__ . '/../views/old-view/UserReservations.php';


class EquipmentController
{
    private $equipmentModel;
    private $reservationModel;
    private $maintenanceModel;
    private $userModel;
    private $rolesModel;

    public function __construct()
    {
        $database = new Database();
        $pdo = $database->getConnection();
        $this->equipmentModel = new Equipment($pdo);
        $this->reservationModel = new Reservation($pdo);
        $this->maintenanceModel = new Maintenance($pdo);
        
        $this->userModel = new User($pdo);
        $this->rolesModel = new Roles($pdo);
    }

    public function dashboard()
    {
        //session_start();
        $this->reservationModel->updateEquipmentStatus();

        $equipments = $this->equipmentModel->getAllEquipments();
        $reservations = $this->reservationModel->getAllReservations();
        $maintenances = $this->maintenanceModel->getAllMaintenances();
        $statusCounts = $this->equipmentModel->getEquipmentStatusCounts();
        $currentUserRole =$this->userModel->getUserRoles($_SESSION['user_id']);

        $contentView = new EquipmentDashboard($equipments, $reservations, $maintenances, $statusCounts,$currentUserRole);
        $sidebarView = new SideBare();
        $layout = new DashboardLayout($contentView, $sidebarView, "Equipment Dashboard");
        $layout->render();
    }

    public function scheduleMaintenance()
    {
        // expects POST: equipment_id, start_date, end_date, description
        $equipment_id = $_POST['equipment_id'] ?? null;
        $start_date = $_POST['start_date'] ?? null;
        $end_date = $_POST['end_date'] ?? null;
        $description = $_POST['description'] ?? null;
        if (!$equipment_id || !$start_date) {
            header('Location: index.php?action=equipmentDashboard&result=error');
            exit;
        }
        $ok = $this->maintenanceModel->scheduleMaintenance($equipment_id, $start_date, $end_date, $description);
        header('Location: index.php?action=equipmentDashboard&result=' . ($ok ? 'ok' : 'error'));
    }

    public function deleteReservation()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=equipmentDashboard&result=error');
            exit;
        }
        $ok = $this->reservationModel->deleteReservation($id);
        header('Location: index.php?action=equipmentDashboard&result=' . ($ok ? 'ok' : 'error'));
    }

    public function approveMaintenance()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=equipmentDashboard&result=error');
            exit;
        }
        $maint = $this->maintenanceModel->getMaintenanceById($id);
        if ($maint) {
            $this->equipmentModel->setStatus($maint['equipment_id'], 'maintenance');
        }
        header('Location: index.php?action=equipmentDashboard&result=ok');
    }

    public function reservationHistory()
    {
        $from_date = $_GET['from_date'] ?? null;
        $to_date = $_GET['to_date'] ?? null;

        $history = $this->reservationModel->getReservationHistory($from_date, $to_date);
        $occupancyRate = $this->reservationModel->getOccupancyRate();
        $reservationsByUser = $this->reservationModel->getReservationsByUser();
        $stats = $this->reservationModel->getReservationStats();

        require __DIR__ . '/../views/admin/ReservationHistory.php';
        $contentView = new ReservationHistory($history, $occupancyRate, $reservationsByUser, $stats);
        $sidebarView = new SideBare();
        $layout = new DashboardLayout($contentView, $sidebarView, "Reservation History");
        $layout->render();
    }
    public function addReservationForm()
    {

    $currentUserId = $_SESSION['user_id'];

        $roles = $this->rolesModel->getUserRoles($currentUserId);

        $isAdmin = false;
        foreach ($roles as $r) {
            if ($r['name'] === 'admin') {
                $isAdmin = true;
                break;
            }
        }
         $equipments = $this->equipmentModel->getAllEquipments();
         $view = new AddReservation($equipments);
        if ($isAdmin) {
            $layout = new AdminLayout($view, new SideBare());
        } else {
            $layout = new DashboardLayout($view, new UserSidebarView(),"Ajouter Réservation");
        }
       
        $layout->render();
    }

    public function addReservation($data)
    {
        $user_id = $_SESSION['user_id'] ?? null;
        $equipment_ids = $data['equipment_ids'] ?? [];
        $team_id = $data['team_id'] ?? null;
        $start_time = $data['start_date'] ?? null;
        $end_time = $data['end_date'] ?? null;

        if (!$user_id || !$start_time || !$end_time || empty($equipment_ids)) {
            header("Location: index.php?action=addReservationForm&result=error");
            exit;
        }

        $statuses = [];
        foreach ($equipment_ids as $eid) {
            $status = $this->reservationModel->addReservation($eid, $team_id, $user_id, $start_time, $end_time);
            $statuses[$eid] = $status;
        }

        $message = "";
        foreach ($statuses as $eid => $status) {
            $equipment = $this->equipmentModel->getEquipment($eid);
            $message .= "Réservation pour {$equipment['name']}: $status<br>";
        }

        $_SESSION['reservation_feedback'] = $message;
        header("Location: index.php?action=addReservationForm");
    }
    public function Acceptreservation($id){
        if(($_SESSION['role'] ?? '') !== 'admin'){
            header('Location: index.php?action=equipmentDashboard&result=error');
            exit;
        }
        $this->reservationModel->setStatus($id, 'approved');
        header('Location: index.php?action=equipmentDashboard');
    }
    public function editReservation($id)
    {
        $reservation = $this->reservationModel->getRservation($id); // get by id
        $view = new EditReservation($reservation);
        $sidebarView = new SideBare();
        $layout = new DashboardLayout($view, $sidebarView, "Edit Réservation");
        $layout->render();
    }

    public function updateReservation($data)
    {
        $this->reservationModel->updateReservation($data['id'], $data['start_time'], $data['end_time']);
        header('Location: index.php?action=Userdashboard');
    }

    public function deleteReservationUser($id)
    {
        $this->reservationModel->deleteReservation($id);
        header('Location: index.php?action=Userdashboard');
    }
  public function publicIndex(){
    $equipmentModel = $this->equipmentModel;
    $reservationModel =$this->reservationModel;

    $equipments = $equipmentModel->getAllEquipments();

    $allReservations = $reservationModel->getApprovedReservations();
    $reservationsByEquipment = [];
    foreach($allReservations as $r){
        $reservationsByEquipment[$r['equipment_id']][] = $r;
    }

    $view = new PublicEquipmentView($equipments, $reservationsByEquipment);
    $layout = new UserLayout("Equipements", $view); 
    $layout->render();
}

public function addEquipmentForm()
{
    $types = $this->equipmentModel->getEquipmentTypes();
    $view = new AddEquipmentView($types);
    $sidebar = new SideBare();

    $layout = new DashboardLayout($view, $sidebar, "Add Equipment");
    $layout->render();
}

public function storeEquipment()
{
 

    $name = $_POST['name'] ?? null;
    $type_id = $_POST['type_id'] ?? null;
    $status = $_POST['status'] ?? 'available';

    if (!$name || !$type_id) {
        header('Location: index.php?action=addEquipmentForm&error=1');
        exit;
    }

    $this->equipmentModel->createEquipment($name, $type_id, $status);

    header('Location: index.php?action=equipmentDashboard');
    exit;
}
public function userReservations()
{
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        header('Location: index.php?action=login');
        exit;
    }
    $reservations = $this->reservationModel->getUserReservations($user_id);
    $view = new UserReservationsView($reservations);
    $layout = new DashboardLayout( $view,new UserSidebarView);
    $layout->render();
}


}
?>