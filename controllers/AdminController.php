<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../views/admin/Dashboard.php';
require_once __DIR__ . "/../views/admin/AddUser.php";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . "/../models/Roles.php";
require_once __DIR__ . '/../views/VisitorView/UserPublicView.php';
require_once __DIR__ . '/../views/VisitorView/ViewMoreUser.php';
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../models/Projects.php';

class AdminController
{

    private $userModel;
    
    private $projectModel; 
    private $rolesModel;
    private $pubModel;
    public function __construct()
    {
        $database = new Database();
        $pdo = $database->getConnection();

        $this->userModel = new User($pdo);
        $this->rolesModel = new Roles($pdo);
        $this->pubModel = new Publication($pdo);
        $this->projectModel = new Projects($pdo);   
    }


    public function dashboard()
    {
        $filters = [
            'role' => $_GET['role'] ?? null,
            'speciality' => $_GET['speciality'] ?? null,   // match DB column
            'statue' => $_GET['statue'] ?? null,
            'min_publications' => $_GET['min_publications'] ?? null,
        ];

        $users = $this->userModel->getUsersFiltered($filters);

        $roles = $this->rolesModel->getAllRoles();
        $speciality = $this->userModel->getSpecialites();
        $statuts = $this->userModel->getStatuts();

        $view = new Dashboard($users, $roles, $speciality, $statuts, $filters);
        $layout = new AdminLayout(
            $view,
            new SideBare(),
            null
        );
        $layout->render();
    }

    public function addUserForm()
    {
        $adduserView = new AddUser();
        $adduserView->render();
    }
    public function editUserForm($userId)
    {
        $user = $this->userModel->getUserById($userId);
        require __DIR__ . '/../views/admin/EditUser.php';
        $editUserView = new EditUser($user);
        $editUserView->render();
    }
    public function addUser($username, $full_name, $email, $password)
    {
        $this->userModel->createUser($username, $full_name, $email, $password);
        header("Location: index.php?action=dashboard");
    }
    public function editUser($username, $full_name, $email, $password)
    {
        $this->userModel->updateUser($username, $full_name, $email, $password);
        header("Location: index.php?action=dashboard");
    }
    public function deleteUser($userId)
    {
        $this->userModel->deleteUser($userId);
        header("Location: index.php?action=dashboard");
    }

public function publicUsers()
{
    $users = $this->userModel->getPublicUsers();
    $view = new PublicUserListView($users);
    $view->render();
}

public function publicUserInfo($id)
{
    $user = $this->userModel->getUserById($id);
    if (!$user) {
        die('User not found');
    }
    $publications = $this->pubModel->getUserPublications($id);
    $projects = $this->projectModel->getProjectbyUserId($id);

    $view = new ViewMoreUser($user, $publications, $projects);
    $layout=new UserLayout("Moreinfo", $view); 
    $layout->render();
}
}
?>