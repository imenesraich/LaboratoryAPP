<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/SideBare.php';

class EditProject extends BaseView
{
    private array $project;
    private array $members;
    private array $teams;
    private array $availableUsers;
    private array $availableTeams;
    private array $roles;
    private bool $editMode;
    private bool $hasFullAccess;
    private array $publications;

    public function __construct(
        array $project,
        array $members,
        array $teams,
        array $availableUsers,
        array $availableTeams,
        array $roles = [],
        bool $editMode = false,
        bool $hasFullAccess = false,
        array $publications = []
    ) {
        $this->project = $project;
        $this->members = $members;
        $this->teams = $teams;
        $this->availableUsers = $availableUsers;
        $this->availableTeams = $availableTeams;
        $this->roles = $roles;
        $this->editMode = $editMode;
        $this->hasFullAccess = $hasFullAccess;
        $this->publications = $publications;
    }

    public function render()
    {
        $inner = new class extends BaseView {

            public array $project;
            public array $members;
            public array $teams;
            public array $availableUsers;
            public array $availableTeams;
            public array $roles;
            public bool $editMode;
            public bool $hasFullAccess;
            public array $publications;

            public function render()
            {
                $isAdmin = $this->hasFullAccess;

                /* ================= PROJECT INFO ================= */
                echo "<h2>" . htmlspecialchars($this->project['title']) . "</h2>";
                echo "<p>" . htmlspecialchars($this->project['description']) . "</p>";

                /* ================= PROJECT EDIT (ADMIN ONLY) ================= */
                if ($isAdmin) {
                    if ($this->editMode) {
                        echo "<form method='post' action='index.php?action=updateProject'>";
                        echo "<input type='hidden' name='id' value='{$this->project['id']}'>";
                        echo "<label>Title</label>";
                        echo "<input type='text' name='title' value='" . htmlspecialchars($this->project['title']) . "'><br>";
                        echo "<label>Description</label>";
                        echo "<textarea name='description'>" . htmlspecialchars($this->project['description']) . "</textarea><br>";
                        echo "<button type='submit'>Save</button>";
                        echo "</form>";
                    } else {
                        echo "<a href='index.php?action=showProject&id={$this->project['id']}&edit=1'>
                                Edit Project
                              </a>";
                    }
                }

                /* ================= MEMBERS ================= */
                echo "<h3>Members</h3>";

                $rows = [];
                foreach ($this->members as $m) {
                    if ($isAdmin) {
                        $m['Actions'] = [
                            'html' => "
                                <form method='post' action='index.php?action=removeProjectMember' style='display:inline'>
                                    <input type='hidden' name='project_id' value='{$this->project['id']}'>
                                    <input type='hidden' name='user_id' value='{$m['id']}'>
                                    <button type='submit'>Remove</button>
                                </form>"
                        ];
                    }
                    $rows[] = $m;
                }

                (new Table(
                    $isAdmin
                        ? ['ID', 'Name', 'Email', 'Role', 'Actions']
                        : ['ID', 'Name', 'Email', 'Role'],
                    $isAdmin
                        ? ['id', 'Name', 'Email', 'role_in_project', 'Actions']
                        : ['id', 'Name', 'Email', 'role_in_project'],
                    $rows,
                    []
                ))->render();

                /* ================= ADD MEMBER (ADMIN ONLY) ================= */
                if ($isAdmin) {
                    echo "<h4>Add Member</h4>";
                    echo "<form method='post' action='index.php?action=addProjectMember'>";
                    echo "<input type='hidden' name='project_id' value='{$this->project['id']}'>";

                    echo "<select name='user_id'>";
                    foreach ($this->availableUsers as $u) {
                        echo "<option value='{$u['id']}'>" .
                            htmlspecialchars($u['Name'] ?? $u['full_name']) .
                            "</option>";
                    }
                    echo "</select>";

                    echo "<select name='role_id'>";
                    foreach ($this->roles as $r) {
                        echo "<option value='{$r['id']}'>" .
                            htmlspecialchars($r['name']) .
                            "</option>";
                    }
                    echo "</select>";

                    echo "<button type='submit'>Add</button>";
                    echo "</form>";
                }

                /* ================= TEAMS ================= */
                echo "<h3>Teams</h3>";
                (new Table(
                    ['ID', 'Name'],
                    ['id', 'name'],
                    $this->teams,
                    []
                ))->render();

                /* ================= PUBLICATIONS ================= */
                echo "<h3>Publications</h3>";

                $visiblePublications = [];
                foreach ($this->publications as $pub) {
                    if ($isAdmin || ($pub['status'] ?? '') === 'approved') {
                        $visiblePublications[] = $pub;
                    }
                }

                foreach ($visiblePublications as &$pub) {
                    if ($isAdmin && ($pub['status'] ?? '') === 'pending') {
                        $pub['Actions'] = [
                            'html' =>
                                "<a href='index.php?action=validatePublication&id={$pub['id']}'>Approve</a> |
                                 <a href='index.php?action=refusePublication&id={$pub['id']}'>Refuse</a>"
                        ];
                    } else {
                        $pub['Actions'] = ['html' => '-'];
                    }
                }
                unset($pub);

                if (!empty($visiblePublications)) {
                    (new Table(
                        ['ID', 'Title', 'Authors', 'Team', 'Type', 'Date', 'Status', 'Actions'],
                        ['id', 'title', 'authors', 'team_name', 'type_name', 'publication_date', 'status', 'Actions'],
                        $visiblePublications,
                        []
                    ))->render();
                } else {
                    echo "<p>No publications available.</p>";
                }
            }
        };

        /* ================= PASS DATA ================= */
        $inner->project = $this->project;
        $inner->members = $this->members;
        $inner->teams = $this->teams;
        $inner->availableUsers = $this->availableUsers;
        $inner->availableTeams = $this->availableTeams;
        $inner->roles = $this->roles;
        $inner->editMode = $this->editMode;
        $inner->hasFullAccess = $this->hasFullAccess;
        $inner->publications = $this->publications;
        $inner->render();
       
    }
}
