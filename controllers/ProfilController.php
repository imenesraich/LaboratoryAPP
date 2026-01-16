<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../views/old-view/profilView.php';
require_once __DIR__ . '/../views/layouts/DashboardLayout.php';

class ProfileController {
    private User $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function edit() {
      
        $user_id = $_SESSION['user_id'];
        $user = $this->userModel->getUserById($user_id);
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $photo_profile = $user['photo']; 
            if (!empty($_FILES['photo']['name'])) {
                $photo_profile = basename($_FILES['photo']['name']);
                $target = "assets/images/" . $photo_profile;
                move_uploaded_file($_FILES['photo']['tmp_name'], $target);
            }

            $this->userModel->updateProfile($user_id, [
                'full_name'       => $_POST['full_name'],
                'username'        => $_POST['username'],
                'email'           => $_POST['email'],
                'domain_research' => $_POST['domain_research'],
                'grade'           => $_POST['grade'] ?? null,
                'speciality'      => $_POST['speciality'] ?? null,
                'photo'           => $photo_profile
            ]);

            $user = $this->userModel->getUserById($user_id);
            $success = "Profil mis à jour !";
        }

        $view = new ProfileView($user, $success);
             $sidebarView = new UserSidebarView();
        $layout = new DashboardLayout( $view, $sidebarView,"Profile");
        $layout->render();
    }
}
