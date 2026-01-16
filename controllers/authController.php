<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../views/old-view/loginView.php';
require_once __DIR__ . '/../views/layouts/MainLayout.php';
require_once __DIR__ . '/../models/Roles.php';
require_once __DIR__ . '/../config/db.php';

class authController
{
    private $user;
    private $rolesModel;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
        $this->rolesModel = new Roles($pdo);
    }

    public function login()
    {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->user->login($_POST['username'], $_POST['password']);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $roles = $this->rolesModel->getUserRoles($user['id']);

                $isAdmin = false;
                foreach ($roles as $r) {
                    if ($r['name'] === 'admin') {
                        $isAdmin = true;
                        break;
                    }
                }
                if ($isAdmin) {
                    header("Location: index.php?action=dashboard");
                    exit;
                } else {
                    header("Location: index.php?action=Userdashboard");
                    exit;
                }

            } else {
                $error = "Identifiants incorrects";
            }
        }

      
        $view = new LoginView($error, $success);
        (new MainLayout("Connexion", $view))->render();
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>