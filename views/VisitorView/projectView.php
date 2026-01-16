<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/buttons.php';
require_once __DIR__ . '/../layouts/UserLayout.php';

class PublicProjectView extends BaseView
{
    private array $project;
    private array $members;
    private array $teams;
    private array $publications;

    public function __construct(array $project, array $members = [], array $teams = [], array $publications = [])
    {
        $this->project = $project;
        $this->members = $members;
        $this->teams = $teams;
        $this->publications = array_filter($publications, fn($pub) => ($pub['status'] ?? '') === 'approved');
    }

    public function render()
    {
        echo "<main class='container my-4'>";

       
        $projectRows = [
            ['Attribute' => 'Title', 'Value' => $this->project['title']],
            ['Attribute' => 'Description', 'Value' => $this->project['description']],
            ['Attribute' => 'Category', 'Value' => $this->project['category_name'] ?? 'Non classé'],
            ['Attribute' => 'Status', 'Value' => $this->project['status'] ?? 'N/A'],
            ['Attribute' => 'Start Date', 'Value' => $this->project['start_date'] ?? '-'],
            ['Attribute' => 'End Date', 'Value' => $this->project['end_date'] ?? '-'],
        ];

        $projectTable = new Table(
            ['Attribute', 'Value'],
            ['Attribute', 'Value'],
            $projectRows
        );
        $projectTable->render();

        if (!empty($this->members)) {
            $memberRows = [];
            foreach ($this->members as $m) {
                $memberRows[] = [
                    'Name' => $m['Name'] ?? $m['full_name'],
                    'Role' => $m['role_in_project'] ?? '-'
                ];
            }
            echo "<h3>Membres</h3>";
            $memberTable = new Table(['Name', 'Role'], ['Name', 'Role'], $memberRows);
            $memberTable->render();
        } else {
            echo "<p>Aucun membre pour ce projet.</p>";
        }

        if (!empty($this->teams)) {
            $teamRows = array_map(fn($t) => ['Team' => $t['name']], $this->teams);
            echo "<h3>Teams</h3>";
            $teamTable = new Table(['Team'], ['Team'], $teamRows);
            $teamTable->render();
        } else {
            echo "<p>Aucune équipe assignée.</p>";
        }

        if (!empty($this->publications)) {
            $pubRows = [];
            foreach ($this->publications as $pub) {
                $pubRows[] = [
                    'Title' => $pub['title'],
                    'Authors' => $pub['authors'] ?? '-',
                    'Date' => $pub['publication_date'] ?? '-',
                    'Actions' => ['html' => '<a href="index.php?action=viewPublicationPublic&id=' . $pub['id'] . '" class="btn btn-sm btn-primary">Voir plus</a>']
                ];
            }
            echo "<h3>Publications</h3>";
            $pubTable = new Table(['Title', 'Authors', 'Date', 'Actions'], ['Title', 'Authors', 'Date', 'Actions'], $pubRows);
            $pubTable->render();
        } else {
            echo "<p>Aucune publication approuvée pour ce projet.</p>";
        }

        echo "</main>";
    }
}
?>
