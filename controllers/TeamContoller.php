<?php
require_once __DIR__ . '/../models/Teams.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../views/admin/editTeam.php';


class TeamContoller
{
    private $teamModel;
    private $userModel;

    public function __construct()
    {
        $database = new Database();
        $pdo = $database->getConnection();
        $this->teamModel = new Teams($pdo);
        $this->userModel = new User($pdo);
    }
    public function getAllTeams()
    {
        require __DIR__ . '/../views/admin/Team.php';
        $teams = $this->teamModel->getAllTeams();
        $view = new Team($teams);
        $view->render();
    }
    public function createTeam(array $data)
    {
        $this->teamModel->addTeam($data['name'], $data['description']);
        header("Location: index.php?action=team");
    }
    public function updateTeam(array $data)
    {
        $leaderId = isset($data['leader_id']) && !empty($data['leader_id']) ? $data['leader_id'] : null;
        $this->teamModel->updateTeam($data['id'], $data['name'], $data['description'], $leaderId);
        header("Location: index.php?action=getTeam&id=" . $data['id']);
    }
    public function deleteTeam(array $data)
    {
        $this->teamModel->deleteTeam($data['id']);
        header("Location: index.php?action=team");
    }


    public function getTeam(array $data)
    {
        $teamId = $data['id'];
        $editMode = isset($data['edit']) && $data['edit'] == 1;

        $team = $this->teamModel->getTeam($teamId);
        $users = $this->userModel->getAllTeamUsers($teamId);
        $equipments = $this->teamModel->getTeamEquipments($teamId);
        $projects = $this->teamModel->getTeamProjects($teamId);
        $publications = $this->teamModel->getALLPublicationsByTeam($teamId);
        $availableUsers = $this->teamModel->getAvailableUsersForTeam($teamId);
        
        $view= new EditTeam( 
            $team,
            $users,
            $equipments,
            $projects,
            $publications,
            $availableUsers,
            $editMode
        );
        $view->render();
    }

    public function getAllTeamUsers(array $data)
    {
        return $this->userModel->getAllTeamUsers($data['team_id']);
    }
    public function getTeamEquipments(array $data)
    {
        return $this->teamModel->getTeamEquipments($data['team_id']);
    }
    public function getTeamProjects(array $data)
    {
        return $this->teamModel->getTeamProjects($data['team_id']);
    }
    public function getALLPublicationsByTeam(array $data)
    {
        return $this->teamModel->getALLPublicationsByTeam($data['team_id']);
    }
 public function assignUserToTeam(array $data)
{
    $this->teamModel->assignUserToTeam(
        $data['user_id'],
        $data['team_id']
    );

    header("Location: index.php?action=getTeam&id=".$data['team_id']);
}
public function removeUserFromTeam(array $data): void
{
    $this->teamModel->assignUserToTeam($data['user_id'], null); // Remove user from team (set team_id to null)
    header("Location: index.php?action=getTeam&id=".$data['team_id']);
    exit;
}

    public function assignLeaderToTeam(array $data)
    {
        $this->teamModel->assignLeaderTeam($data['user_id'], $data['team_id']);
        header("Location: index.php?action=dashboard");
    }

}