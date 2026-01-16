<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/UserLayout.php';

class ViewMoreUser extends BaseView
{
    private $user;
    private $publications;
    private $projects;

    public function __construct($user, $publications, $projects)
    {
        $this->user = $user;
        $this->publications = $publications;
        $this->projects = $projects;
    }

    public function render()
    {
      
        $infoTable = new Table(
            ['Field', 'Value'],
            ['field', 'value'],
            [
                ['field' => 'Name', 'value' => $this->user['full_name']],
                ['field' => 'Email', 'value' => $this->user['email']],
                ['field' => 'Speciality', 'value' => $this->user['speciality']],
            ],
            [],
            'User Profile'
        );

      $infoTable->render(); 
        $pubTable = new Table(
            ['Title', 'Year'],
            ['title', 'year'],
            $this->publications,
            [],
            'Publications'
        );
    $pubTable->render();
        $projTable = new Table(
            ['Title', 'Status'],
            ['title', 'status'],
            $this->projects,
            [],
            'Projects'
        );
        $projTable->render();

        

        
    }
}
