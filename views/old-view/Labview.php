<?php
require_once __DIR__ . '/../components/filtres.php';

class LabView extends BaseView
{
    private $labInfo;
    private $director;
    private $positions;
    private $teams;
    private $filterConfig;
    private $currentFilters;
    private $filterAction;

    public function __construct(
        $labInfo,
        $director,
        $positions,
        $teams,
        array $filterConfig = [],
        array $currentFilters = [],
        string $filterAction = ' <a href="index.php?action=labInfo"></a> '
    ) {
        $this->labInfo = $labInfo;
        $this->director = $director;
        $this->positions = $positions;
        $this->teams = $teams;
        $this->filterConfig = $filterConfig;
        $this->currentFilters = $currentFilters;
        $this->filterAction = $filterAction;
    }

    public function render()
    {
     
        $filterView = new Filters(
            $this->filterConfig,
            $this->currentFilters,
            [],
            $this->filterAction
        );
        $filterView->render();

      
        echo "<h1>Présentation du laboratoire</h1>";
        echo "<p>" . htmlspecialchars($this->labInfo['description']) . "</p>";
        echo "<p><strong>Thèmes de recherche:</strong> " . htmlspecialchars($this->labInfo['research_themes']) . "</p>";

        echo "<h2>Organigramme</h2>";
        if ($this->director) {
            echo "<h3>Directeur</h3>";
            echo "<div>{$this->director['full_name']} - {$this->director['position']}</div>";
        }

        foreach ($this->positions as $position => $users) {
            if ($position == 'Director')
                continue;

            echo "<h4>" . htmlspecialchars($position) . "</h4>";
            foreach ($users as $u) {
                $fullName = htmlspecialchars($u['Name'] ?? 'Unknown');
                $position = htmlspecialchars($u['position'] ?? 'N/A');
                echo "<div>{$fullName} - {$position} 
          <a href='index.php?action=memberBio&id={$u['id']}'>Bio</a> | 
          <a href='index.php?action=MemberPublication&id={$u['id']}'>Publications ({$u['NombreDePublication']})</a>
          </div>";
            }

        }

        echo "<h2>Équipes de recherche</h2>";
        foreach ($this->teams as $team) {
            echo "<h3>" . htmlspecialchars($team['name']) . "</h3>";
            echo "<p>Chef d'équipe: " . htmlspecialchars($team['members'][0]['full_name'] ?? 'Non assigné') . "</p>";
            echo "<ul>";
            foreach ($team['members'] as $m) {
                $photo = htmlspecialchars($m['photo'] ?? 'default.png');
                $fullName = htmlspecialchars($m['full_name'] ?? 'Unknown');
                $position = htmlspecialchars($m['position'] ?? 'N/A');
                $grade = htmlspecialchars($m['grade'] ?? 'N/A');
                $id = htmlspecialchars($m['id'] ?? 0);

                echo "<li>
                        <img src='assets/images/{$photo}' width='50' style='vertical-align: middle; margin-right: 10px;'> 
                        {$fullName} - {$position} - {$grade} 
                        <a href='index.php?action=memberBio&id={$id}'>Bio</a> | 
                        <a href='index.php?action=MemberPublication&id={$id}'>Publications (" . count($m['publications'] ?? []) . ")</a>
                      </li>";
            }
            echo "</ul>";

            echo "<a href='index.php?action=TeamPublications&id={$team['id']}'>Publications de l'équipe</a>";
        }
    }
}
