<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/buttons.php';

if (!class_exists('AddProject')) {
class AddProject extends BaseView {

    private array $categories;
    private array $teams;
    private array $users;
    private array $roles;

    public function __construct(array $categories, array $teams, array $users, array $roles){
        $this->categories = $categories;
        $this->teams = $teams;
        $this->users = $users;
        $this->roles = $roles;
    }

    public function render(){
        $inner = new class($this->categories, $this->teams, $this->users, $this->roles) extends BaseView {
            private $categories;
            private $teams;
            private $users;
            private $roles;

            public function __construct($categories, $teams, $users, $roles){
                $this->categories = $categories;
                $this->teams = $teams;
                $this->users = $users;
                $this->roles = $roles;
            }

            public function render(){
                echo "<h2>Add Project</h2>";
                echo "<form method='post' action='index.php?action=addProject'>";

                // Title & Description
                echo "<label>Title</label><input type='text' name='title' required><br>";
                echo "<label>Description</label><textarea name='description'></textarea><br>";

                // Category selection
                echo "<label>Category</label><select name='category_id'>";
                echo "<option value=''>--Select Category--</option>";
                foreach($this->categories as $cat){
                    echo "<option value='{$cat['id']}'>".htmlspecialchars($cat['name'])."</option>";
                }
                echo "</select><br>";

                // Funding type & Status
                echo "<label>Funding Type</label><input type='text' name='funding_type'><br>";
                echo "<label>Status</label><select name='status'>
                        <option value='en cours'>en cours</option>
                        <option value='termine'>termine</option>
                        <option value='soumis'>soumis</option>
                    </select><br>";

                // Dates
                echo "<label>Start Date</label><input type='date' name='start_date'><br>";
                echo "<label>End Date</label><input type='date' name='end_date'><br>";

                // Teams (multiple)
                echo "<label>Teams</label><select name='team_ids[]' multiple>";
                foreach($this->teams as $team){
                    echo "<option value='{$team['id']}'>".htmlspecialchars($team['name'])."</option>";
                }
                echo "</select><br>";

                // Your role
                echo "<label>Your Role</label><select name='role_in_project'>";
                echo "<option value='Creator'>Creator</option>"; // default
                foreach($this->roles as $role){
                    echo "<option value='".htmlspecialchars($role['name'])."'>".htmlspecialchars($role['name'])."</option>";
                }
                echo "</select><br>";

                // Coordinator (Supervisor)
                echo "<label>Coordinator</label><select name='coordinator_id'>";
                echo "<option value=''>--Select Coordinator--</option>";
                foreach($this->users as $u){
                    echo "<option value='".htmlspecialchars($u['id'])."'>".htmlspecialchars($u['Name'] ?? $u['full_name'] ?? 'User')."</option>";
                }
                echo "</select><br>";

                echo "<button type='submit'>Create Project</button>";
                echo "</form>";
            }
        };

        $layout = new AdminLayout(
            $inner,
            new SideBare(),
            new Buttons([
                ['label'=>'Back','type'=>'button','onClick'=>"window.location.href='index.php?action=projects'"]
            ]),
            'Add Project'
        );
        $layout->render();
    }
}
}
