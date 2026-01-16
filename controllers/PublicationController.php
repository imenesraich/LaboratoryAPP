<?php
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../views/admin/Publications.php';
require_once __DIR__ . '/../views/admin/ViewPublication.php';
require_once __DIR__ . '/../views/admin/AddPublication.php';
require_once __DIR__ . '/../models/PublicationType.php';
require_once __DIR__ . '/../views/components/UsersideBarView.php';
require_once __DIR__ . '/../views/VisitorView/publicationView.php';
require_once __DIR__ . '/../views/VisitorView/addPublication.php';
require_once __DIR__ . '/../models/Roles.php';


class PublicationController
{
    private $pubModel;
    private $pdo;
    private $roleModel; 

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->getConnection();
        $this->pubModel = new Publication($this->pdo);
    $this->roleModel = new Roles($this->pdo);
    }

public function pending() {
    $filters = [
        'year' => $_GET['year'] ?? null,
        'author_id' => $_GET['author_id'] ?? null,
        'type_id' => $_GET['type_id'] ?? null,
        'domain' => $_GET['domain'] ?? null
    ];
    
    $pubs = $this->pubModel->getFilteredPublications($filters);
    $isAdmin = in_array($_SESSION['role'] ?? '', ['admin', 'superadmin']);
    
    // Passer aussi les options de filtres à la vue
    $filterOptions = [
        'years' => $this->pubModel->getDistinctYears(),
        'authors' => $this->pubModel->getAllAuthors(),
        'types' => $this->pubModel->getAllTypes(),
        'current_filters' => $filters
    ];
    
    $view = new Publications($pubs, $isAdmin, $filterOptions);
    $layout= new AdminLayout($view, new SideBare()); 
    $layout->render();
}

    /*  public function getAllPublications(){
          $pubs = $this->pubModel->getAllPublications();
          $view = new Publications($pubs);
          $view->render();
      }
      public function getpublicationAuthers($publication_id){
          $pub= $this->pubModel->getPublication($publication_id);
          $authors = $this->pubModel->getAuthorsByPublication($publication_id);
          $view = new ViewPublication($pub,$authors);
          $view->render();
      }
  */
public function getPublicationsByUser($userId = null) {
    // Start session if not started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Use URL id if provided, otherwise current logged-in user
    if ($userId === null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $userId = $_SESSION['user_id'];
    }

  
    $publications = $this->pubModel->getUserPublicationsDetailed($userId);

  
    foreach ($publications as &$p) {
        $p['authors'] = $this->pubModel->getAuthorsString($p['id']);
    }
    unset($p); 

   
    $roles = $this->roleModel->getUserRoles($userId);
    $currentUserRole = 'user';
    foreach ($roles as $r) {
        if ($r['name'] === 'admin') {
            $currentUserRole = 'admin';
            break;
        }
    }

    $view = new Publications($publications, $currentUserRole);
    $layout = new DashboardLayout($view, new UserSidebarView(), "Mes publications");
    $layout->render();
}

public function getTeamPublications($team_id) {
    $pubs = $this->pubModel->getTeamPublications($team_id);
        $view = new Publications($pubs, false);
          $layout= new AdminLayout($view, new SideBare()); 
    $layout->render();}
    

    public function view($id)
    {
        $isAdmin = ($_SESSION['role'] ?? '') === 'admin';
        $pub = $this->pubModel->getPublication($id);
        if ($pub) {
            $authors = $this->pubModel->getAuthorsByPublication($pub['id']);
            $pub['authors'] = implode(', ', array_map(function ($a) {
                return $a['full_name'];
            }, $authors));
            $pub['type_name'] = $this->pubModel->getTypeName($pub['type_id'] ?? null);
            $team = $this->pubModel->getAssociatedTeam($pub['id']);
            $pub['team_name'] = $team['name'] ?? null;
            if (empty($pub['status']))
                $pub['status'] = 'pending';
        }
        (new ViewPublication($pub, $isAdmin))->render();
    }

    public function validate($id)
    {
        $this->pubModel->classifyPublication($id);
        $ok = $this->pubModel->validatePublication($id);
        $q = $ok ? 'ok' : 'error';
        header('Location: index.php?action=publications&result=' . $q);
        exit;
    }

    public function refuse($id)
    {
        $ok = $this->pubModel->setStatus($id, 'rejected');
        $q = $ok ? 'ok' : 'error';
        header('Location: index.php?action=publications&result=' . $q);
        exit;
    }

    public function delete($id)
    {
        $ok = $this->pubModel->deletePublication($id);
        $q = $ok ? 'ok' : 'error';
        header('Location: index.php?action=publications&result=' . $q);
        exit;
    }

    public function updateStatus()
    {
        if (!isset($_POST['id'], $_POST['status'])) {
            header('Location: index.php?action=publications&result=error');
            exit;
        }

        $id = (int) $_POST['id'];
        $status = $_POST['status'];
        $ok = $this->pubModel->setStatus($id, $status);
        $q = $ok ? 'ok' : 'error';

        header(
            'Location: index.php?action=viewPublication&id=' . urlencode($id) . '&result=' . $q
        );
        exit;


    }

    public function addPublicationForm()
{
    $publicationType = new PublicationType($this->pdo);
    $types = $publicationType->getApprovedTypes();

    $users = (new User($this->pdo))->getAllUsers(); // authors list

    $view = new AddPublicationView($types, $users);
    $sidebarView = new UserSidebarView();

        $layout = new DashboardLayout(
            $view,
            $sidebarView,
            "Mes publications"
        );

        $layout->render();
}


public function createPublication()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=login');
        exit;
    }

    $author_ids = $_POST['authors'] ?? [];
    if (!in_array($_SESSION['user_id'], $author_ids)) {
        $author_ids[] = $_SESSION['user_id'];
    }

  
   $filePath = null;
$originalName = null;

if (isset($_FILES['publication_file']) && $_FILES['publication_file']['error'] === UPLOAD_ERR_OK) {

    $uploadDir = __DIR__ . '/../assets/files';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $originalName = htmlspecialchars($_FILES['publication_file']['name']);
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);

    if (strtolower($extension) !== 'pdf') {
        die('Seuls les fichiers PDF sont autorisés');
    }

    $fileName = 'pub_' . time() . '_' . uniqid() . '.pdf';
    $destination = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($_FILES['publication_file']['tmp_name'], $destination)) {
        die('Erreur lors de l’upload du fichier.');
    }

    $filePath = 'assets/files/' . $fileName;
}


   $this->pubModel->createPublication(
        $_POST['title'],
        $_POST['abstract'] ?? '',
        date('Y-m-d'),
        $_POST['type_id'],
        $author_ids,
        $filePath,
        $originalName
    );

    header('Location: index.php?action=publications');
    exit;
}

//public function CreatPublication(){}
public function publicList() {
    // Only fetch publications with status = 'public'
    $publications = $this->pubModel->getPublicPublications();

    // Prepare authors, type, team info for each publication
    foreach ($publications as &$pub) {
        $authors = $this->pubModel->getAuthorsByPublication($pub['id']);
        $pub['authors'] = implode(', ', array_map(fn($a) => $a['full_name'], $authors));
        $pub['type_name'] = $this->pubModel->getTypeName($pub['type_id'] ?? null);
        $team = $this->pubModel->getAssociatedTeam($pub['id']);
        $pub['team_name'] = $team['name'] ?? '';
    }

    $view = new PublicPublications($publications);
    $layout = new UserLayout('Publications publiques', $view);
    $layout->render();
}
public function viewPublic($id)
{
    $pub = $this->pubModel->getPublicPublicationD($id);

    if (!$pub) {
        echo "<p>Publication introuvable ou privée.</p>";
        return;
    }

    $view = new PublicPublicationView($pub);
    $view->render();
    
}


public function requestPublicationType()
{
    $name = trim($_POST['new_type'] ?? '');
    if ($name !== '') {
        $typeModel = new PublicationType($this->pdo);
        $typeModel->requestType($name, $_SESSION['user_id']);
    }

    header('Location: index.php?action=addPublicationForm');
    exit;
}
}