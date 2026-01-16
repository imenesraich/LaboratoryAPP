<?php
require_once __DIR__ . '/../components/Table.php';
require_once __DIR__ . '/../components/Chart.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../layouts/DashboardLayout.php';

class ReservationHistory extends BaseView {
    private $history;
    private $occupancyRate;
    private $reservationsByUser;
    private $stats;

    public function __construct($history, $occupancyRate, $reservationsByUser, $stats){
        $this->history = $history;
        $this->occupancyRate = $occupancyRate;
        $this->reservationsByUser = $reservationsByUser;
        $this->stats = $stats;
    }

    public function render(){
        echo "<h1>Reservation History & Analytics</h1>";

        // Stats cards
        echo "<div class='dashboard-section stat-cards'>";
        foreach(['total_reservations'=>'Total Reservations', 
                 'equipment_count'=>'Equipment Count', 
                 'user_count'=>'Active Users', 
                 'team_count'=>'Teams'] as $key=>$label){
            $value = $this->stats[$key] ?? 0;
            echo "<div class='stat-card'><div class='stat-card-label'>$label</div><div class='stat-card-value'>$value</div></div>";
        }
        echo "</div>";

        // Equipment occupancy chart
        echo "<div class='dashboard-section'>";
        echo "<h2>Equipment Utilization</h2>";
        $equipLabels = array_map(fn($e) => $e['name'], $this->occupancyRate);
        $equipValues = array_map(fn($e) => (int)$e['total_reservations'], $this->occupancyRate);
        (new Chart('occupancy_chart_' . uniqid(), $equipLabels, $equipValues, 'bar'))->render();
        echo "</div>";

        // Equipment occupancy table
        echo "<div class='dashboard-section'>";
        $tableRows = [];
        foreach($this->occupancyRate as $eq){
            $eq['Status'] = ['html'=>"<span class='badge primary'>{$eq['current_status']}</span>"];
            $tableRows[] = $eq;
        }
        (new Table(
            ['Equipment','Status','Reservations'],
            ['name','Status','total_reservations'],
            $tableRows,
            [],
            "Equipment Utilization"
        ))->render();
        echo "</div>";

        echo "<div class='dashboard-section'>";
        echo "<h2>User Demand</h2>";
        $userLabels = array_map(fn($u)=>$u['full_name'], $this->reservationsByUser);
        $userValues = array_map(fn($u)=>(int)$u['reservation_count'], $this->reservationsByUser);
        (new Chart('user_demand_chart_' . uniqid(), $userLabels, $userValues, 'bar'))->render();
        echo "</div>";

  
        echo "<div class='dashboard-section'>";
         (new Buttons([
            [
                'label' => 'Add Reservation',
                'type' => 'button',
                'onClick' => "window.location.href='index.php?action=addReservationForm'"
            ]
        ]))->render();
        (new Table(
            ['User','Reservations'],
            ['full_name','reservation_count'],
            $this->reservationsByUser,
            [],
            "Reservations by User"
        ))->render();
        echo "</div>";

        // Reservation history table with optional filters
        echo "<div class='dashboard-section'>";
        echo "<h2>Reservation History</h2>";
        echo "<form method='GET' action='index.php' style='margin-bottom:20px; display:flex; gap:10px;'>";
        echo "<input type='hidden' name='action' value='reservationHistory'>";
        echo "<input type='date' name='from_date' value='".htmlspecialchars($_GET['from_date'] ?? '')."'>";
        echo "<input type='date' name='to_date' value='".htmlspecialchars($_GET['to_date'] ?? '')."'>";
        echo "<button type='submit'>Filter</button>";
        echo "</form>";

        (new Table(
            ['Equipment','User','Team','Date'],
            ['equipment_name','user_name','team_name','start_time'],
            $this->history,
            [],
            "Reservation History"
        ))->render();
        echo "</div>";
    }
}
?>
