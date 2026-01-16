<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ .'/../views/old-view/registerView.php';
require_once __DIR__ .'/../views/layouts/MainLayout.php';

class creatUserController
{
    private $user;

    public function __construct($pdo) {
        $this->user = new User($pdo);
    }
public function register()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $this->user->createUser(
                $_POST['username'],
                $_POST['full_name'],
                $_POST['email'],
                $_POST['password']
            );

            header("Location: index.php?action=Userdashboard");
            exit;

        } catch (Exception $e) {
            $view = new RegisterView($e->getMessage());
        }
    } else {
        $view = new RegisterView();
    }

    (new MainLayout("Inscription", $view))->render();
}

}