<?php
require_once __DIR__ . '/../../config/BaseView.php';
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/buttons.php';
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';

class EditTeam extends BaseView
{
    private array $team;
    private array $users;
    private array $equipments;
    private array $projects;
    private array $publications;
    private array $availableUsers;
    private bool $editMode;

    public function __construct(
        array $team,
        array $users,
        array $equipments,
        array $projects,
        array $publications,
        array $availableUsers,
        bool $editMode = false
    ) {
        $this->team = $team;
        $this->users = $users;
        $this->equipments = $equipments;
        $this->projects = $projects;
        $this->publications = $publications;
        $this->availableUsers = $availableUsers;
        $this->editMode = $editMode;
    }

    public function render(): void
    {
        // Create inner content view to avoid recursive rendering
        $inner = new class($this->team, $this->users, $this->equipments, $this->projects, $this->publications, $this->availableUsers, $this->editMode) extends BaseView {
            private array $team;
            private array $users;
            private array $equipments;
            private array $projects;
            private array $publications;
            private array $availableUsers;
            private bool $editMode;

            public function __construct(array $team, array $users, array $equipments, array $projects, array $publications, array $availableUsers, bool $editMode) {
                $this->team = $team;
                $this->users = $users;
                $this->equipments = $equipments;
                $this->projects = $projects;
                $this->publications = $publications;
                $this->availableUsers = $availableUsers;
                $this->editMode = $editMode;
            }

            public function render(): void
            {
        echo "<h1>Team Details</h1>";
        $deleteButton = new Buttons([
            [
                'label' => 'Delete Team',
                'type' => 'button',
                'onClick' => "if(confirm('Are you sure you want to delete this team?')) { window.location.href='index.php?action=deleteTeam&team_id=" . urlencode($this->team['id']) . "'; }"
            ]
        ]);
        $deleteButton->render();
        /* ===== TEAM INFO ===== */
        if ($this->editMode) {
            echo '<form method="POST" action="index.php?action=updateTeam">';
            echo '<input type="hidden" name="id" value="' . $this->team['id'] . '">';

            echo '<label>Name</label>';
            echo '<input type="text" name="name" value="' . htmlspecialchars($this->team['name']) . '">';

            echo '<label>Description</label>';
            echo '<textarea name="description">' . htmlspecialchars($this->team['description']) . '</textarea>';

            echo '<label>Team Leader</label>';
            echo '<select name="leader_id">';
            echo '<option value="">-- No Leader --</option>';
            foreach ($this->users as $user) {
                $selected = ($this->team['leader_id'] == $user['id']) ? 'selected' : '';
                echo "<option value='{$user['id']}' {$selected}>" . htmlspecialchars($user['Name']) . "</option>";
            }
            echo '</select>';
            
            echo '<button type="submit">Save</button>';
            echo '<a href="index.php?action=getTeam&id=' . $this->team['id'] . '">Cancel</a>';
            echo '</form>';
        } else {
            echo "<h2>{$this->team['name']}</h2>";
            echo "<p>{$this->team['description']}</p>";
            
            // Display leader info
            if (!empty($this->team['leader_id'])) {
                $leaderName = 'Unknown';
                foreach ($this->users as $user) {
                    if ($user['id'] == $this->team['leader_id']) {
                        $leaderName = $user['Name'];
                        break;
                    }
                }
                echo "<p><strong>Leader:</strong> " . htmlspecialchars($leaderName) . "</p>";
            } else {
                echo "<p><strong>Leader:</strong> No leader assigned</p>";
            }
            
            echo "<a href='index.php?action=getTeam&id={$this->team['id']}&edit=1'>Edit Team</a>";
        }

        /* ===== USERS TABLE ===== */
        echo "<h2>Team Members</h2>";
        $addUsersButton = new Buttons([
            [
                'label' => 'Add User to Team',
                'type' => 'button',
                'onClick' => "document.getElementById('add-user-form').style.display='block';"
            ]
        ]);
        $addUsersButton->render();
        
        $rows = [];
        foreach ($this->users as $user) {
            $actions = '<form method="POST" style="display:inline" action="index.php?action=removeUserFromTeam">
                    <input type="hidden" name="user_id" value="' . $user['id'] . '">
                    <input type="hidden" name="team_id" value="' . $this->team['id'] . '">
                    <button type="submit" onclick="return confirm(\'Remove user from team?\')">Remove</button>
                </form>';
            $rows[] = [
                'id' => $user['id'],
                'Name' => $user['Name'],
                'Email' => $user['Email'],
                'Role' => $user['Role'],
                'Actions' => ['html' => $actions]
            ];
            
        }
        (new Table(
            ['ID', 'Name', 'Email', 'Role', 'Actions'],
            ['id', 'Name', 'Email', 'Role', 'Actions'],
            $rows,
            []
        ))->render();


        /* ===== ASSIGN USER ===== */
        echo "<h3>Add User to Team</h3>";
        echo '<form method="POST" action="index.php?action=assignUserToTeam">';
        echo '<input type="hidden" name="team_id" value="' . $this->team['id'] . '">';
        echo '<select name="user_id">';
        foreach ($this->availableUsers as $user) {
            echo "<option value='{$user['id']}'>" . htmlspecialchars($user['full_name']) . "</option>";
        }
        echo '</select>';
        echo '<button type="submit">Add</button>';
        echo '</form>';

        /* ===== EQUIPMENTS ===== */
        echo "<h2>Equipments</h2>";
        (new Table(
            ['ID', 'Name', 'Type'],
            ['id', 'name', 'type_name'],
            $this->equipments,
            []
        ))->render();

        /* ===== PROJECTS ===== */
        echo "<h2>Projects</h2>";
        (new Table(
            ['ID', 'Title', 'Description', 'Status'],
            ['id', 'title', 'description', 'status'],
            $this->projects,
            []
        ))->render();

        /* ===== PUBLICATIONS ===== */
        echo "<h2>Publications</h2>";
        (new Table(
            ['ID', 'Title', 'Type', 'Date', 'Status'],
            ['id', 'title', 'type_name', 'publication_date', 'status'],
            $this->publications,
            []
        ))->render();
            }
        };

        // Render layout with sidebar
        $layout = new AdminLayout(
            $inner,
            new SideBare(),
            null,
            "Team Details"
        );
        $layout->render();
    }

    /* private function renderAddUserForm()
    {
        // Use a class-based approach
        $formFields = [
            ['type'=>'hidden','name'=>'team_id','value'=>$this->team['id']],
            ['type'=>'select','name'=>'user_id','label'=>'Select User','options'=>$this->availableUsers,'optionValue'=>'id','optionLabel'=>'full_name']
        ];

        $submitButton = new Buttons([['label'=>'Add','type'=>'submit']]);
        $cancelButton = new Buttons([['label'=>'Cancel','type'=>'button','onClick'=>"document.getElementById('add-user-form').style.display='none';"]]);

        $form = new Form('POST','index.php?action=assignUserToTeam','add-user-form',$formFields,[$submitButton,$cancelButton],'display:none; margin-top:10px;');
        $form->render();
    }*/

}
