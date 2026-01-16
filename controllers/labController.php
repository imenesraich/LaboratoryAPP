<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Teams.php';
require_once __DIR__ . '/../models/Projects.php';
require_once __DIR__ . '/../models/Publication.php';
require_once __DIR__ . '/../views/old-view/Labview.php';
require_once __DIR__ . '/../models/Roles.php';
require_once __DIR__ . '/../views/layouts/MainLayout.php';

class LabController {
    private $userModel;
    private $role;
    private $teamModel;
    private $projectsModel;
    private $publicationModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
        $this->teamModel = new Teams($pdo);
        $this->projectsModel = new Projects($pdo);
        $this->publicationModel = new Publication($pdo);
        $this->role = new Roles($pdo);
    }

    public function index() {
        
        $labInfo = [
            'description' => "Description du laboratoire...",
            'research_themes' => "IA, Sécurité, Cloud, Réseaux, Systèmes embarqués"
        ];

        
        $userFilters = [
            'role' => $_GET['role'] ?? null,
            'speciality' => $_GET['speciality'] ?? null,
            'statue' => $_GET['statue'] ?? null,
            'min_publications' => $_GET['min_publications'] ?? null
        ];

        $publicationFilters = [
            'year' => $_GET['year'] ?? null,
            'type_id' => $_GET['type_id'] ?? null,
            'domain' => $_GET['domain'] ?? null
        ];

        $director = $this->userModel->getUserByPosition('Director');
        $filteredUsers = $this->userModel->getUsersFiltered($userFilters);
        $positions = [];
        foreach ($filteredUsers as $u) {
            $positions[$u['position']][] = $u;
        }

        
        $teams = $this->teamModel->getAllTeamsWithMembers();
        foreach ($teams as &$team) {
           
            $team['members'] = array_filter($team['members'], function($m) use ($filteredUsers) {
                foreach ($filteredUsers as $u) {
                    if ($u['Name'] === $m['full_name']) return true;
                }
                return false;
            });

            
            foreach ($team['members'] as &$m) {
                $publicationFilters['author_id'] = $m['id'];
                $m['publications'] = $this->publicationModel->getFilteredPublications($publicationFilters);
            }
        }

      
        $filterConfig = [
            [
                'type' => 'select',
                'name' => 'role',
                'label' => 'Rôle',
                'options' => $this->role->getAllRoles(),
                'valueKey' => 'id',
                'labelKey' => 'name'
            ],
            [
                'type' => 'select',
                'name' => 'speciality',
                'label' => 'Spécialité',
                'options' => $this->userModel->getSpecialites(),
                'valueKey' => 'speciality',
                'labelKey' => 'speciality'
            ],
            [
                'type' => 'select',
                'name' => 'statue',
                'label' => 'Statut',
                'options' => [
                    ['id' => 'active', 'name' => 'Actif'],
                    ['id' => 'inactive', 'name' => 'Inactif']
                ],
                'valueKey' => 'id',
                'labelKey' => 'name'
            ],
            [
                'type' => 'select',
                'name' => 'min_publications',
                'label' => 'Nb. publications min',
                'options' => [
                    ['id'=>1,'name'=>'1+'], ['id'=>5,'name'=>'5+'], ['id'=>10,'name'=>'10+']
                ],
                'valueKey'=>'id',
                'labelKey'=>'name'
            ],
            [
                'type' => 'select',
                'name' => 'type_id',
                'label' => 'Type de publication',
                'options' => $this->publicationModel->getAllTypes(),
                'valueKey' => 'id',
                'labelKey' => 'name'
            ]
        ];

        
        $currentFilters = array_merge($userFilters, [
            'type_id' => $_GET['type_id'] ?? null
        ]);

        $view = new LabView(
            $labInfo,
            $director,
            $positions,
            $teams,
            $filterConfig,
            $currentFilters,
            'labInfo' 
        );

        $layout = new UserLayout("Présentation du laboratoire", $view);
        $layout->render();
    }
}
