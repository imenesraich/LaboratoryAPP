<?php
require_once __DIR__ . '/../../config/BaseView.php';

class CategoryProjectsView extends BaseView
{
    private array $projectsByCategory; // array where key=category name, value=array of projects
    private $categories;
    private $supervisors; 
    private $statuses;


    public function __construct(array $projectsByCategory,$categories,$supervisors,$statuses)
    {
        $this->projectsByCategory = $projectsByCategory;
        $this->categories = $categories;
        $this->supervisors = $supervisors;
        $this->statuses = $statuses;
    }

    public function render()
    {
        echo "<h1>Projets de recherche par thématique</h1>";

    echo "<h1>Projets de recherche par thématique</h1>";

    echo "<form method='GET' action='index.php'>
            <input type='hidden' name='action' value='filteredProjects'>
            <select name='category_id'>
                <option value=''>Toutes les catégories</option>";
    foreach ($this->categories as $c) {
        echo "<option value='{$c['id']}' " . (($c['id'] ?? '') == ($_GET['category_id'] ?? '') ? 'selected' : '') . ">{$c['name']}</option>
";
    }
    echo "</select>";

    echo "<select name='supervisor_id'>
            <option value=''>Tous les encadrants</option>";
    foreach ($this->supervisors as $s) {
        echo "<option value='{$s['id']}' " . (($s['id'] ?? '') == ($_GET['supervisor_id'] ?? '') ? 'selected' : '') . ">{$s['full_name']}</option>";
    }
    echo "</select>";

    echo "<select name='status'>
            <option value=''>Tous les statuts</option>";
    foreach ($this->statuses as $st) {
        echo "<option value='$st' " . (($st ?? '') == ($_GET['status'] ?? '') ? 'selected' : '') . ">$st</option>";
    }
    echo "</select>";

    echo "<button type='submit'>Filtrer</button>";
    echo "</form>";


        foreach ($this->projectsByCategory as $category => $projects) {
            echo "<h2>" . htmlspecialchars($category) . "</h2>";
            echo "<div style='display:flex; flex-wrap:wrap; gap:15px;'>";

            foreach ($projects as $project) {
                
                $members = $project['members'] ?? [];
                $membersList = implode(', ', array_map(fn($m) => htmlspecialchars($m['full_name'] ?? $m['Name']), $members));

                echo "<div style='border:1px solid #ccc; padding:15px; width:300px; border-radius:8px; box-shadow:1px 1px 5px rgba(0,0,0,0.1);'>";
                echo "<h3>" . htmlspecialchars($project['title']) . "</h3>";
                echo "<p><strong>Responsable:</strong> " . htmlspecialchars($project['supervisor'] ?? '-') . "</p>";
                echo "<p><strong>Membres:</strong> " . ($membersList ?: '-') . "</p>";
                echo "<p><strong>Type financement:</strong> " . htmlspecialchars($project['funding_type'] ?? '-') . "</p>";
                echo "<a href='index.php?action=viewProjectPublic&id=" . urlencode($project['id']) . "'>Voir détails</a>";
                echo "</div>";
            }

            echo "</div><hr>";
        }
    }
}
?>
