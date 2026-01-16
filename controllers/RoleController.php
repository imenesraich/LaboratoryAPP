<?php
require_once __DIR__ . '/../models/Roles.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../views/admin/EditRoles.php';


class RoleController
{
    private $rolesModel;
    private $userModel;

    public function __construct()
    {
        $database = new Database();
        $pdo = $database->getConnection();
        $this->rolesModel = new Roles($pdo);
        $this->userModel = new User($pdo);
    }

    public function listRoles()
    {
        $roles = $this->rolesModel->getAllRoles();
        include __DIR__ . '/../views/admin/ListRoles.php';
    }

    public function addRole($role_name)
    {
        $this->rolesModel->addRole($role_name);
        header("Location: index.php?action=listRoles");
    }

    public function deleteRole($role_id)
    {
        $this->rolesModel->removeRoleById($role_id);
        header("Location: index.php?action=listRoles");
    }

    public function updateRole($role_id, $new_name)
    {
        $this->rolesModel->updateRoleName($role_id, $new_name);
        header("Location: index.php?action=listRoles");
    }
    public function editUserRolesForm($user_id)
    {
        // Fetch data for the user and their roles and build rows for the table
        $user = $this->userModel->getUserById($user_id);
        $userRoles = $this->rolesModel->getUserRoles($user_id);
        $allRoles = $this->rolesModel->getAllRoles();

        $rows = [];
        if (!empty($userRoles)) {
            foreach ($userRoles as $r) {
                $rows[] = [
                    'id' => $user_id,
                    'Name' => $user['full_name'] ?? '',
                    'Email' => $user['email'] ?? '',
                    'Role' => $r['name'],
                    'role_id' => $r['id']
                ];
            }
        } else {
            // user has no roles yet: provide an empty row to allow Add
            $rows[] = [
                'id' => $user_id,
                'Name' => $user['full_name'] ?? '',
                'Email' => $user['email'] ?? '',
                'Role' => '',
                'role_id' => ''
            ];
        }

        // Pass rows and user info to the view so it can render the table and actions
        $view = new EditUserRoles($user_id, $userRoles, $allRoles, $rows, $user);
        $view->render();
    }
    public function deleteUserRole($user_id, $role_id)
    {
        $this->rolesModel->deleteUserRole($user_id, $role_id);
        header("Location: index.php?action=editUserRolesForm&user_id=$user_id");
    }

    // Add a new role to a user
    public function addUserRole($user_id, $role_id)
    {
        $this->rolesModel->addUserRole($user_id, $role_id);
        header("Location: index.php?action=editUserRolesForm&user_id=$user_id");
    }

    // Update a specific existing user role (replace old_role_id with new role_id)
    public function updateUserRole($user_id, $old_role_id, $new_role_id)
    {
        $this->rolesModel->replaceUserRole($user_id, $old_role_id, $new_role_id);
        header("Location: index.php?action=editUserRolesForm&user_id=$user_id");
    }
}
?>