<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/ScrollBar.php';
require_once __DIR__ . '/../components/table.php';

class EditUserRoles extends BaseView {

    private $user_id;
    private $userRoles;
    private $allRoles;
    private $rows;
    private $user;

    public function __construct($user_id, $userRoles, $allRoles, $rows = [], $user = []) {
        $this->user_id = $user_id;
        $this->userRoles = $userRoles;
        $this->allRoles = $allRoles;
        $this->rows = $rows;
        $this->user = $user;
    }

    public function render() {
        
        $options = [];
        foreach($this->allRoles as $role){
            $selected = in_array($role['id'], array_column($this->userRoles, 'id'));
            $options[] = [
                'id' => $role['id'],
                'label' => $role['name'],
                'selected' => $selected
            ];
        }
        $roleSelect = new ScrollBar($options, 'role_id');

        $tableLinks = [
            'Role' => 'index.php?action=editUserRolesForm&user_id={id}&mode=update&old_role_id={role_id}'
        ];

        $rowsWithActions = [];
        foreach ($this->rows as $r) {
            $actions = '';
            if (!empty($r['role_id'])) {
                $actions = "<a href='index.php?action=deleteUserRole&user_id=" . urlencode($r['id']) . "&role_id=" . urlencode($r['role_id']) . "' style='color:red;' onclick=\"return confirm('Delete this role?');\">Delete</a>";
            }
            $r['Actions'] = ['html' => $actions];
            $rowsWithActions[] = $r;
        }

        $table = new Table(
            ['ID','Name','Email','Role','Actions'],
            ['id','Name','Email','Role','Actions'],
            $rowsWithActions,
            $tableLinks
        );

        // capture table HTML so inner anonymous view can simply echo it
        ob_start();
        $table->render();
        $tableHtml = ob_get_clean();

        // Build inner content as a small BaseView to avoid recursive rendering
        $inner = new class($this->user_id, $this->userRoles, $roleSelect, $tableHtml) extends BaseView {
            private $user_id;
            private $userRoles;
            private $roleSelect;
            private $tableHtml;

            public function __construct($user_id, $userRoles, $roleSelect, $tableHtml) {
                $this->user_id = $user_id;
                $this->userRoles = $userRoles;
                $this->roleSelect = $roleSelect;
                $this->tableHtml = $tableHtml;
            }

            public function render() {
                // Determine mode (add or update) and prepare form action
                $mode = $_GET['mode'] ?? 'add';
                $oldRoleId = $_GET['old_role_id'] ?? null;

                echo "<div class='edit-user-roles'>";
                echo "<h2>Manage Roles for User: " . htmlspecialchars($this->user_id) . "</h2>";

                // Render roles table
                echo "<h3>User Roles</h3>";
                echo $this->tableHtml;

                // Add or Update form
                $formAction = ($mode === 'update') ? 'index.php?action=updateUserRole' : 'index.php?action=addUserRole';
                echo "<h3>" . ($mode === 'update' ? 'Update Role' : 'Add Role') . "</h3>";
                echo "<form action='" . htmlspecialchars($formAction) . "' method='post'>";
                echo "<input type='hidden' name='user_id' value='" . htmlspecialchars($this->user_id) . "'>";
                if ($mode === 'update' && $oldRoleId) {
                    echo "<input type='hidden' name='old_role_id' value='" . htmlspecialchars($oldRoleId) . "'>";
                }
                $this->roleSelect->render();
                echo "<br><button type='submit'>" . ($mode === 'update' ? 'Update Role' : 'Add Role') . "</button>";
                echo "</form>";
                echo "</div>";
            }
        };

        // Render layout with the inner content view
        $layout = new AdminLayout(
            $inner,
            new SideBare(),
            new Buttons([['label' => 'back', 'type' => 'submit', 'onClick' => "window.location.href='index.php?action=dashboard'"]]),

            "Edit User Roles"
        );
        $layout->render();
    }
}
