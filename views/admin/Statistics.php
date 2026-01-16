<?php
require_once __DIR__ . '/../components/Chart.php';

class Statistics extends BaseView {
    private $total;
    private $byCategory;
    private $byYear;
    private $bySupervisor;
    private $byStatus;
    private $allProjects;

    public function __construct($total, $byCategory, $byYear, $bySupervisor, $byStatus, $allProjects){
        $this->total = $total;
        $this->byCategory = $byCategory;
        $this->byYear = $byYear;
        $this->bySupervisor = $bySupervisor;
        $this->byStatus = $byStatus;
        $this->allProjects = $allProjects;
    }

    public function render(){
        $inner = new class($this->total, $this->byCategory, $this->byYear, $this->bySupervisor, $this->byStatus, $this->allProjects) extends BaseView {
            private $total;
            private $byCategory;
            private $byYear;
            private $bySupervisor;
            private $byStatus;
            private $allProjects;

            public function __construct($total, $byCategory, $byYear, $bySupervisor, $byStatus, $allProjects){
                $this->total = $total;
                $this->byCategory = $byCategory;
                $this->byYear = $byYear;
                $this->bySupervisor = $bySupervisor;
                $this->byStatus = $byStatus;
                $this->allProjects = $allProjects;
            }

            public function render(){
                echo '<h1>Project Statistics</h1>';

                // Stat cards
                echo '<div class="stat-cards">';
                echo '<div class="stat-card success">';
                echo '<div class="stat-card-label">Total Projects</div>';
                echo '<div class="stat-card-value">' . $this->total . '</div>';
                echo '</div>';
                echo '<div class="stat-card info">';
                echo '<div class="stat-card-label">Categories</div>';
                echo '<div class="stat-card-value">' . count($this->byCategory) . '</div>';
                echo '</div>';
                echo '<div class="stat-card warning">';
                echo '<div class="stat-card-label">Years</div>';
                echo '<div class="stat-card-value">' . count($this->byYear) . '</div>';
                echo '</div>';
                echo '<div class="stat-card danger">';
                echo '<div class="stat-card-label">Supervisors</div>';
                echo '<div class="stat-card-value">' . count($this->bySupervisor) . '</div>';
                echo '</div>';
                echo '</div>';

                // Charts
                echo '<h2>Projects by Category</h2>';
                $catLabels = array_map(function($r){ return $r['name'] ?? 'Uncategorized'; }, $this->byCategory);
                $catValues = array_map(function($r){ return (int)($r['count'] ?? 0); }, $this->byCategory);
                echo '<div class="chart-container">';
                (new Chart('chart_category_' . uniqid(), $catLabels, $catValues, 'pie'))->render();
                echo '</div>';

                echo '<h2>Projects by Year</h2>';
                $yearLabels = array_map(function($r){ return $r['year'] ?? ''; }, $this->byYear);
                $yearValues = array_map(function($r){ return (int)($r['count'] ?? 0); }, $this->byYear);
                echo '<div class="chart-container">';
                (new Chart('chart_year_' . uniqid(), $yearLabels, $yearValues, 'line'))->render();
                echo '</div>';

                echo '<h2>Projects by Status</h2>';
                $statusLabels = array_map(function($r){ return $r['status'] ?? 'Unknown'; }, $this->byStatus);
                $statusValues = array_map(function($r){ return (int)($r['count'] ?? 0); }, $this->byStatus);
                echo '<div class="chart-container">';
                (new Chart('chart_status_' . uniqid(), $statusLabels, $statusValues, 'pie'))->render();
                echo '</div>';

                // All projects table
                echo '<h2>All Projects</h2>';
                echo '<div class="table-container">';
                echo '<table>';
                echo '<thead><tr><th>Name</th><th>Category</th><th>Year</th><th>Status</th><th>Supervisor</th></tr></thead>';
                echo '<tbody>';
                foreach($this->allProjects as $proj){
                    $status = $proj['status'] ?? 'unknown';
                    $statusClass = 'pending';
                    if($status === 'completed') $statusClass = 'success';
                    elseif($status === 'in-progress') $statusClass = 'warning';
                    elseif($status === 'on-hold') $statusClass = 'danger';
                    
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($proj['name'] ?? '') . '</td>';
                    echo '<td>' . htmlspecialchars($proj['category'] ?? '') . '</td>';
                    echo '<td>' . htmlspecialchars($proj['year'] ?? '') . '</td>';
                    echo '<td><span class="badge ' . $statusClass . '">' . htmlspecialchars($status) . '</span></td>';
                    echo '<td>' . htmlspecialchars($proj['supervisor'] ?? '') . '</td>';
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            }
        };
        $inner->render();
    }
}
?>
