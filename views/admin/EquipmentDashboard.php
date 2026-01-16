<?php
require_once __DIR__ . '/../components/Table.php';
require_once __DIR__ . '/../components/Chart.php';

class EquipmentDashboard extends BaseView {
    private $equipments;
    private $reservations;
    private $maintenances;
    private $statusCounts;
    private $currentUserRole;

    public function __construct($equipments, $reservations, $maintenances, $statusCounts, $currentUserRole){
        $this->equipments = $equipments;
        $this->reservations = $reservations;
        $this->maintenances = $maintenances;
        $this->statusCounts = $statusCounts;
        $this->currentUserRole = $currentUserRole;
    }

    public function render(){
        echo "<h1>Equipment Dashboard</h1>";

        // Result message
        if (isset($_GET['result'])) {
            $msg = $_GET['result'] === 'ok' ? '✓ Operation successful!' : '✗ Error occurred!';
            $class = $_GET['result'] === 'ok' ? 'success' : 'error';
            echo '<div class="alert ' . $class . '">' . htmlspecialchars($msg) . '</div>';
        }

        echo "<div class='dashboard-section'>";

        // Equipment Status Chart
        echo "<h2>Status Distribution</h2>";
        $labels = array_map(fn($s)=> ucfirst($s['status']), $this->statusCounts);
        $values = array_map(fn($s)=> (int)$s['count'], $this->statusCounts);
        (new Chart('equip_status_'.uniqid(), $labels, $values, 'pie'))->render();

        echo "</div><div class='dashboard-section'>";

        (new Buttons([['label' => 'AddEquipment', 'type' => 'submit', 'onClick' => "window.location.href='index.php?action=addEquipmentForm'"]]))->render();
        (new Table(
            ['ID','Name','Type','Status'],
            ['id','name','type_name','status'],
            $this->equipments,
            [],
            "All Equipments"
        ))->render();

        echo "</div><div class='dashboard-section'>";

      
        $resRows = [];
        foreach($this->reservations as $r){
            $actions = '<a href="index.php?action=deleteReservation&id='.$r['id'].'" class="btn danger">Cancel</a>';
            if($this->currentUserRole === 'admin'){
                $actions .= ' <a href="index.php?action=AcceptReservation&id='.$r['id'].'" class="btn success">Accept</a>';
            }
            $r['Actions'] = ['html'=>$actions];
            $resRows[] = $r;
        }

        (new Table(
            ['Equipment','User','Team','Status','Date','Actions'],
            ['equipment_name','user_name','team_name','status','start_time','Actions'],
            $resRows,
            [],
            "Reservations"
        ))->render();

        echo "</div><div class='dashboard-section'>";

        // Maintenances Table
        $maintRows = [];
        foreach($this->maintenances as $m){
            $m['Actions'] = ['html' => '<a href="index.php?action=approveMaintenance&id='.$m['id'].'" class="btn">Start</a>'];
            $maintRows[] = $m;
        }

        (new Table(
            ['Equipment','From','To','Description','Actions'],
            ['equipment_name','start_date','end_date','description','Actions'],
            $maintRows,
            [],
            "Maintenance Schedule"
        ))->render();

        echo "</div>";
    }
}
?>
