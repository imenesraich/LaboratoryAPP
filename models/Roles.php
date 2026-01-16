<?php
class Roles {

    private $pdo;

    public function __construct($pdo){
         $this->pdo = $pdo;
    }

    public function __destruct(){
        $this->pdo = null;
    }

    // Get all roles
    public function getAllRoles(){
        $stmt = $this->pdo->prepare("SELECT * FROM roles");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function addRole($role_name){
        $stmt = $this->pdo->prepare("INSERT INTO roles (name) VALUES (:role_name)");
        return $stmt->execute(['role_name' => $role_name]);
    }

    public function removeRoleById($role_id){
        $stmt = $this->pdo->prepare("DELETE FROM roles WHERE id = :role_id");
        return $stmt->execute(['role_id' => $role_id]);
    }

    public function updateRoleName($role_id, $new_name){
        $stmt = $this->pdo->prepare("UPDATE roles SET name = :new_name WHERE id = :role_id");
        return $stmt->execute([
            'new_name' => $new_name,
            'role_id' => $role_id
        ]);
    }

    public function getUserRoles($user_id){
        $stmt = $this->pdo->prepare("
            SELECT r.id, r.name AS name
            FROM user_roles ur
            LEFT JOIN roles r ON ur.role_id = r.id
            WHERE ur.user_id = :user_id
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateUserRole($user_id, $new_role_id){
        $stmt = $this->pdo->prepare("SELECT * FROM user_roles WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);

        if($exists){
            $stmt = $this->pdo->prepare("UPDATE user_roles SET role_id = :new_role_id WHERE user_id = :user_id");
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :new_role_id)");
        }
        return $stmt->execute([
            'user_id' => $user_id,
            'new_role_id' => $new_role_id
        ]);
    }

    // Add a role for a user (insert specific mapping)
    public function addUserRole($user_id, $role_id) {
        $stmt = $this->pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)");
        return $stmt->execute(['user_id' => $user_id, 'role_id' => $role_id]);
    }

    // Replace a specific user role (old -> new)
    public function replaceUserRole($user_id, $old_role_id, $new_role_id) {
        $stmt = $this->pdo->prepare("UPDATE user_roles SET role_id = :new_role_id WHERE user_id = :user_id AND role_id = :old_role_id");
        return $stmt->execute([
            'user_id' => $user_id,
            'old_role_id' => $old_role_id,
            'new_role_id' => $new_role_id
        ]);
    }

    public function deleteUserRole($user_id, $role_id){
        $stmt = $this->pdo->prepare("DELETE FROM user_roles WHERE user_id = :user_id AND role_id = :role_id");
        return $stmt->execute([
            'user_id' => $user_id,
            'role_id' => $role_id
        ]);
    }

}
?>
