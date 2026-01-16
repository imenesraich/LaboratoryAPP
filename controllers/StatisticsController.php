<?php
require_once __DIR__ . '/../models/Projects.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../views/admin/Statistics.php';
require_once __DIR__ . '/../views/layouts/DashboardLayout.php';
require_once __DIR__ . '/../views/components/SideBare.php';

class StatisticsController {
    private $projectModel;

    public function __construct(){
        $database = new Database();
        $pdo = $database->getConnection();
        $this->projectModel = new Projects($pdo);
    }

    public function dashboard(){
        $totalProjects = $this->projectModel->getTotalProjectCount();
        $byCategory = $this->projectModel->getProjectsByCategory();
        $byYear = $this->projectModel->getProjectsByYear();
        $bySupervisor = $this->projectModel->getProjectsBySupervisor();
        $byStatus = $this->projectModel->getProjectsByStatus();
        $allProjects = $this->projectModel->getProjectsWithDetails();

        $view = new Statistics(
            $totalProjects,
            $byCategory,
            $byYear,
            $bySupervisor,
            $byStatus,
            $allProjects
        );
        $sidebarView = new SideBare();
        $layout = new DashboardLayout($view, $sidebarView, "Statistics");
        $layout->render();
    }

    public function generatePDF(){
        $filterYear = $_GET['year'] ?? null;
        $filterCategory = $_GET['category'] ?? null;
        $filterSupervisor = $_GET['supervisor'] ?? null;

        $totalProjects = $this->projectModel->getTotalProjectCount();
        $byCategory = $this->projectModel->getProjectsByCategory();
        $byYear = $this->projectModel->getProjectsByYear();
        $bySupervisor = $this->projectModel->getProjectsBySupervisor();
        $byStatus = $this->projectModel->getProjectsByStatus();
        $allProjects = $this->projectModel->getProjectsWithDetails();

        // Apply filters
        if ($filterYear) {
            $allProjects = array_filter($allProjects, function($p) use ($filterYear) {
                return $p['start_date'] && substr($p['start_date'], 0, 4) == $filterYear;
            });
        }
        if ($filterCategory) {
            $allProjects = array_filter($allProjects, function($p) use ($filterCategory) {
                return $p['category'] === $filterCategory;
            });
        }
        if ($filterSupervisor) {
            $allProjects = array_filter($allProjects, function($p) use ($filterSupervisor) {
                return $p['supervisor'] === $filterSupervisor;
            });
        }

        // Generate HTML content
        $html = $this->generateHTMLReport($totalProjects, $byCategory, $byYear, $bySupervisor, $byStatus, $allProjects);
        
        // Set headers for HTML file download
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="project_statistics_' . date('Y-m-d_His') . '.html"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Output HTML
        echo $html;
        exit;
    }

    private function generateHTMLReport($total, $byCategory, $byYear, $bySupervisor, $byStatus, $allProjects){
        $html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Project Statistics Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        h1 {
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 5px;
        }
        h2 {
            color: #667eea;
            margin-top: 30px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        .stat-box h2 {
            margin: 0;
            font-size: 48px;
            border: none;
            padding: 0;
            color: white;
        }
        .stat-box p {
            margin: 10px 0 0 0;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <h1>📊 Project Statistics Report</h1>
    <p><strong>Generated:</strong> ' . date('Y-m-d H:i:s') . '</p>

    <div class="stat-box">
        <h2>' . $total . '</h2>
        <p>Total Projects</p>
    </div>

    <h2>Projects by Category</h2>
    <table>
        <thead>
            <tr><th>Category</th><th>Count</th></tr>
        </thead>
        <tbody>';

        foreach ($byCategory as $row) {
            $cat = htmlspecialchars($row['name'] ?? 'Uncategorized');
            $html .= '<tr><td>' . $cat . '</td><td>' . $row['count'] . '</td></tr>';
        }

        $html .= '</tbody>
    </table>

    <h2>Projects by Year</h2>
    <table>
        <thead>
            <tr><th>Year</th><th>Count</th></tr>
        </thead>
        <tbody>';

        foreach ($byYear as $row) {
            $html .= '<tr><td>' . htmlspecialchars($row['year'] ?? 'Unknown') . '</td><td>' . $row['count'] . '</td></tr>';
        }

        $html .= '</tbody>
    </table>

    <h2>Projects by Status</h2>
    <table>
        <thead>
            <tr><th>Status</th><th>Count</th></tr>
        </thead>
        <tbody>';

        foreach ($byStatus as $row) {
            $html .= '<tr><td>' . htmlspecialchars($row['status'] ?? 'Unknown') . '</td><td>' . $row['count'] . '</td></tr>';
        }

        $html .= '</tbody>
    </table>

    <h2>Projects by Supervisor</h2>
    <table>
        <thead>
            <tr><th>Supervisor</th><th>Project Count</th></tr>
        </thead>
        <tbody>';

        foreach ($bySupervisor as $row) {
            $sup = htmlspecialchars($row['full_name'] ?? 'No Supervisor');
            $html .= '<tr><td>' . $sup . '</td><td>' . $row['project_count'] . '</td></tr>';
        }

        $html .= '</tbody>
    </table>

    <h2>All Projects</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Supervisor</th>
                <th>Start Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($allProjects as $proj) {
            $sup = htmlspecialchars($proj['supervisor'] ?? 'No Supervisor');
            $html .= '<tr>
                <td>' . htmlspecialchars($proj['id']) . '</td>
                <td>' . htmlspecialchars($proj['title']) . '</td>
                <td>' . htmlspecialchars($proj['category'] ?? '-') . '</td>
                <td>' . $sup . '</td>
                <td>' . htmlspecialchars($proj['start_date'] ?? '-') . '</td>
                <td>' . htmlspecialchars($proj['status'] ?? '-') . '</td>
            </tr>';
        }

        $html .= '</tbody>
    </table>

    <div class="footer">
        <p>This report was automatically generated by TDW Project Management System</p>
    </div>
</body>
</html>';

        return $html;
    }
}
?>
?>
