    <?php
    require_once __DIR__ . '/../models/Projects.php';
    require_once __DIR__ . '/../models/User.php';
    require_once __DIR__ . '/../models/Teams.php';
    require_once __DIR__ . '/../models/Roles.php';
    require_once __DIR__ . '/../config/db.php';

    require_once __DIR__ . '/../views/admin/Project.php';
    require_once __DIR__ . '/../views/admin/EditProject.php';
    require_once __DIR__ . '/../views/admin/AddProject.php';
    require_once __DIR__ . '/../views/VisitorView/projectView.php';

    require_once __DIR__ . '/../views/old-view/CategoryProjectView.php';
    class ProjectController
    {
        private $projectModel;
        private $userModel;
        private $teamModel;
        private $rolesModel;
        private $publicationModel;

        public function __construct()
        {
            $database = new Database();
            $pdo = $database->getConnection();
            $this->projectModel = new Projects($pdo);
            $this->userModel = new User($pdo);
            $this->teamModel = new Teams($pdo);
            $this->rolesModel = new Roles($pdo);
            $this->publicationModel = new Publication($pdo);
        }

    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
    
            header('Location: index.php?action=login');
            exit;
        }

        $currentUserId = $_SESSION['user_id'];

        $roles = $this->rolesModel->getUserRoles($currentUserId);

        $isAdmin = false;
        foreach ($roles as $r) {
            if ($r['name'] === 'admin') {
                $isAdmin = true;
                break;
            }
        }

        if ($isAdmin) {
           
            $projects = $this->projectModel->getAllProjects();
        } else {
            
            $projects = $this->projectModel->getProjectByUserId($currentUserId);
        }

        $view = new Project($projects);  
        if ($isAdmin) {
            $layout = new AdminLayout($view, new SideBare());
        } else {
            $layout = new DashboardLayout($view, new UserSidebarView());
        }

        $layout->render();
    }



        public function show($id)
        {
            if (!isset($_SESSION['user_id'])) {
                header('Location: index.php?action=login');
                exit;
            }

            $currentUserId = $_SESSION['user_id'];

            // Get all roles for the current user
            $roles = $this->userModel->getUserRoles($currentUserId);

            $isAdmin = in_array('admin', $roles) || in_array('superadmin', $roles);

            // Check if user is a project member
            $members = $this->projectModel->getProjectMembers($id);
            $isMember = false;
            foreach ($members as $m) {
                if ($m['id'] == $currentUserId) {
                    $isMember = true;
                    break;
                }
            }

            // Only admins have full access, members can only view
            $hasFullAccess = $isAdmin || $isMember;

            $project = $this->projectModel->getProject($id);
            $teams = $this->projectModel->getProjectTeams($id);
            $availableUsers = $this->userModel->getBasicUsers();
            $availableTeams = $this->teamModel->getAllTeams();
            $rolesList = $this->rolesModel->getAllRoles();

            // Fetch publications — filter for normal users
            $publications = $this->publicationModel->getProjectPublications($id);

            if (!$isAdmin) {
                // Normal users only see approved publications
                $publications = array_filter($publications, function ($pub) {
                    return $pub['status'] === 'approved';
                });
            }

            $view = new EditProject(
                $project,
                $members,
                $teams,
                $availableUsers,
                $availableTeams,
                $rolesList,
                isset($_GET['edit']),
                $hasFullAccess,
                $publications
            );
            if ($isAdmin) {
                $layout = new AdminLayout($view, sidebar: new SideBare());
            } else {
                $layout = new DashboardLayout($view, new UserSidebarView());
            }
            $layout->render();
        }

        public function addProjectForm()
        {

            $categories = $this->projectModel->getProjectCategories();
            $teams = $this->teamModel->getAllTeams();
            $users = $this->userModel->getALLUsers();
            $roles = $this->rolesModel->getAllRoles();

            $view = new AddProject($categories, $teams, $users, $roles);
            $view->render();
        }


        public function create($data)
        {
            session_start();
            $user_id = $_SESSION['user_id'] ?? null;

            if (!$user_id) {
                // Handle not logged-in user
                header('Location: index.php?action=login');
                exit;
            }
            $project_id = $this->projectModel->addProject($data['title'], $data['description'], $data['category_id'] ?? null, $data['funding_type'] ?? null, $data['status'] ?? null, $data['start_date'] ?? null, $data['end_date'] ?? null);
            $this->projectModel->addProjectMember($project_id, $user_id, 'Creator');
            $this->projectModel->AddEncadrantToProject($project_id, $data['coordinator_id'] ?? null);
            $this->projectModel->addTeamToProject($project_id, $data['team_ids'][0] ?? null); // add first selected team
            header('Location: index.php?action=projects');
        }

        public function update($data)
        {
            $this->projectModel->updateProject($data['id'], $data['title'], $data['description'], $data['category_id'] ?? null, $data['funding_type'] ?? null, $data['status'] ?? null, $data['start_date'] ?? null, $data['end_date'] ?? null);
            header('Location: index.php?action=showProject&id=' . $data['id']);
        }

        public function delete($id)
        {
            $this->projectModel->deleteProject($id);
            header('Location: index.php?action=projects');
        }

        public function addMember($data)
        {
            $roleValue = $data['role_in_project'] ?? null;
            // if role_id provided, translate to role name
            if (isset($data['role_id']) && $data['role_id']) {
                $rolesModel = $this->rolesModel;
                $all = $rolesModel->getAllRoles();
                foreach ($all as $r) {
                    if ($r['id'] == $data['role_id']) {
                        $roleValue = $r['name'];
                        break;
                    }
                }
            }
            $this->projectModel->addProjectMember($data['project_id'], $data['user_id'], $roleValue);
            header('Location: index.php?action=showProject&id=' . $data['project_id']);
        }

        public function removeMember($data)
        {
            $this->projectModel->removeProjectMember($data['project_id'], $data['user_id']);
            header('Location: index.php?action=showProject&id=' . $data['project_id']);
        }

        public function addTeam($data)
        {
            $this->projectModel->addTeamToProject($data['project_id'], $data['team_id']);
            header('Location: index.php?action=showProject&id=' . $data['project_id']);
        }

        public function removeTeam($data)
        {
            $this->projectModel->removeTeamFromProject($data['project_id'], $data['team_id']);
            header('Location: index.php?action=showProject&id=' . $data['project_id']);
        }
        public function projectsByCategoryPage()
        {
            $projects = $this->projectModel->getAllProjects();

            // Organize projects by category
            $projectsByCategory = [];
            foreach ($projects as $p) {
                $category = $p['category_name'] ?? 'Non classé';

                // Fetch members for each project
                $p['members'] = $this->projectModel->getProjectMembers($p['id']);

                $projectsByCategory[$category][] = $p;
            }
            $categories = $this->projectModel->getProjectCategories();
            $supervisors = $this->userModel->getSupervisors();
            $statuses = ['en cours', 'termine', 'soumis'];

            $view = new CategoryProjectsView($projectsByCategory, $categories, $supervisors, $statuses);
            $layout = new UserLayout("Projects", $view);
            $layout->render();

        }
        public function filteredProjectsPage()
        {
            $categoryId = $_GET['category_id'] ?? null;
            $supervisorId = $_GET['supervisor_id'] ?? null;
            $status = $_GET['status'] ?? null;

            // Fetch filtered projects
            $projects = $this->projectModel->getFilteredProjects($categoryId, $supervisorId, $status);


            $projectsByCategory = [];
            foreach ($projects as $p) {
                $category = $p['category_name'] ?? 'Non classé';
                $p['members'] = $this->projectModel->getProjectMembers($p['id']);
                $projectsByCategory[$category][] = $p;
            }

            $categories = $this->projectModel->getProjectCategories();
            $supervisors = $this->userModel->getSupervisors();
            $statuses = ['en cours', 'termine', 'soumis'];

            $view = new CategoryProjectsView($projectsByCategory, $categories, $supervisors, $statuses);
            $view->render();
        }

public function viewPublic($id)
{
    $project = $this->projectModel->getProject($id);
    $members = $this->projectModel->getProjectMembers($id);
    $teams = $this->projectModel->getProjectTeams($id);
    $publications = $this->publicationModel->getProjectPublications($id);

    $view = new PublicProjectView($project, $members, $teams, $publications);
    $layout = new UserLayout($project['title'], $view); // using public layout
    $layout->render();
}



    }
