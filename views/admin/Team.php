<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/buttons.php';

class Team extends BaseView
{
    private $teams;

    public function __construct($teams)
    {
        $this->teams = $teams;
    }

    public function render()
    {
        
        $headers = ['ID', 'Name', 'Description', 'Leader ID', 'Actions'];
        $keys = ['id', 'name', 'description', 'leader_id', 'Actions'];

      
        $links = [
            'description' => 'index.php?action=getTeam&id={id}' // {id} replaced by team id
        ];

        // Add Actions column with delete button to each team
        $teamsWithActions = [];
        foreach ($this->teams as $team) {
            $actions = "<a href='index.php?action=deleteTeam&id=" . urlencode($team['id']) . "' style='color:red;' onclick=\"return confirm('Delete this team?');\">Delete</a>";
            $team['Actions'] = ['html' => $actions];
            $teamsWithActions[] = $team;
        }

        $table = new Table($headers, $keys, $teamsWithActions, $links);

        $button = new Buttons([
            [
                'label' => 'Add Team',
                'type' => 'button',
                'onClick' => "window.location.href='index.php?action=addTeamForm'"
            ]
        ]);


       $layout = new AdminLayout(content: $table, sidebar: new SideBare(), button: $button);
        $layout->render();
    }
}
