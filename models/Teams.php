<?php
class Teams
{

    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function __destruct()
    {
        $this->pdo = null;
    }
    public function getAllTeams()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM teams");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getTeam($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM teams WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function addTeam($name, $description)
    {
        // avoid creating duplicate team names
        $check = $this->pdo->prepare("SELECT id FROM teams WHERE name = :name");
        $check->execute(['name'=>$name]);
        if($check->fetch()) return false;
        $stmt = $this->pdo->prepare("INSERT INTO teams (name, description) VALUES (:name, :description)");
        return $stmt->execute([
            'name' => $name,
            'description' => $description
        ]);
    }
    public function updateTeam($id, $name, $description, $leader_id = null)
    {
        $stmt = $this->pdo->prepare("UPDATE teams SET name = :name, description = :description, leader_id = :leader_id WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'description' => $description,
            'leader_id' => $leader_id
        ]);
    }
    // Get all teams with members
public function getAllTeamsWithMembers(){
    $stmt = $this->pdo->prepare("
        SELECT t.id AS team_id, t.name AS team_name, u.id AS member_id, u.full_name, u.grade, u.position, u.photo 
        FROM teams t 
        LEFT JOIN users u ON t.id = u.team_id
        ORDER BY t.id, u.full_name
    ");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $teams = [];
    foreach($result as $r){
        $teamId = $r['team_id'];
        if(!isset($teams[$teamId])){
            $teams[$teamId] = [
                'id' => $teamId,
                'name' => $r['team_name'],
                'members' => []
            ];
        }
        if($r['member_id']) $teams[$teamId]['members'][] = [
            'id' => $r['member_id'],
            'full_name' => $r['full_name'],
            'grade' => $r['grade'],
            'position' => $r['position'],
            'photo' => $r['photo']
        ];
    }
    return array_values($teams); // reindex array
}


    public function deleteTeam($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM teams WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    public function assignUserToTeam($user_id, $team_id)
    {
        $stmt = $this->pdo->prepare("UPDATE users SET team_id = :team_id WHERE id = :user_id");
        return $stmt->execute([
            'user_id' => $user_id,
            'team_id' => $team_id
        ]);
    }
    public function assignLeaderTeam($user_id, $team_id)
    {
        $stmt = $this->pdo->prepare("UPDATE teams SET leader_id = :user_id WHERE id = :team_id");
        return $stmt->execute([
            'user_id' => $user_id,
            'team_id' => $team_id
        ]);
    }
    public function deleteLeaderTeam($user_id)
    {
        $stmt = $this->pdo->prepare("UPDATE teams SET leader_id = NULL WHERE leader_id = :user_id");
        return $stmt->execute([
            'user_id' => $user_id
        ]);
    }
    public function getTeamEquipments($team_id)
    {
        $stmt = $this->pdo->prepare("
         SELECT e.id, e.name, type.name AS type_name from equipments e 
         LEFT JOIN equipment_types type ON e.type_id = type.id
         LEFT JOIN reservations r ON r.team_id = :team_id AND e.id = r.equipment_id
        ");
        $stmt->execute(['team_id' => $team_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getTeamProjects($team_id)
    {
        $stmt = $this->pdo->prepare("
        SELECT p.id, p.title, p.description, p.status
        FROM projects p
        INNER JOIN project_teams tp ON p.id = tp.project_id
        WHERE tp.team_id = :team_id
    ");
        $stmt->execute(['team_id' => $team_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getALLPublicationsByTeam($team_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT pub.id, pub.title, pt.name AS type_name, pub.publication_date, pub.status 
            FROM publications pub
            LEFT JOIN publication_authors pa ON pub.id = pa.publication_id
            LEFT JOIN users u ON pa.user_id = u.id
            LEFT JOIN publication_types pt ON pub.type_id = pt.id
            WHERE u.team_id = :team_id
            GROUP BY pub.id
        ");
        $stmt->execute(['team_id' => $team_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableUsersForTeam($team_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT id, full_name FROM users 
            WHERE team_id IS NULL OR team_id != :team_id
            ORDER BY full_name
        ");
        $stmt->execute(['team_id' => $team_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}