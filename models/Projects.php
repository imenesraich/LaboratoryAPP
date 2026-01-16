<?php
require_once __DIR__ . '/Publication.php';
class Projects
{
    private $pdo;
    // private $publicationModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        //$this->publicationModel = new Publication($pdo);
    }

    public function __destruct()
    {
        $this->pdo = null;
    }

    public function getAllProjects()
    {
        $stmt = $this->pdo->prepare("SELECT p.*, pc.name AS category_name FROM projects p LEFT JOIN project_categories pc ON p.category_id = pc.id");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProject($id)
    {
        $stmt = $this->pdo->prepare("SELECT p.*, pc.name AS category_name FROM projects p LEFT JOIN project_categories pc ON p.category_id = pc.id WHERE p.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function addProject($title, $description, $category_id, $funding_type, $status, $start_date, $end_date)
    {
        $check = $this->pdo->prepare("SELECT id FROM projects WHERE title = :title");
        $check->execute(['title' => $title]);
        if ($check->fetch()) {
            return false;
        }

        $stmt = $this->pdo->prepare("
        INSERT INTO projects (title, description, category_id, funding_type, status, start_date, end_date)
        VALUES (:title, :description, :category_id, :funding_type, :status, :start_date, :end_date)
    ");

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'category_id' => $category_id,
            'funding_type' => $funding_type,
            'status' => $status,
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);

        return $this->pdo->lastInsertId();
    }

    public function AddEncadrantToProject($project_id, $user_id)
    {
        $stmt = $this->pdo->prepare("UPDATE projects SET encadrant_id = :user_id WHERE id = :project_id");
        return $stmt->execute(['user_id' => $user_id, 'project_id' => $project_id]);
    }

    public function updateProject($id, $title, $description, $category_id, $funding_type, $status, $start_date, $end_date)
    {
        $stmt = $this->pdo->prepare("UPDATE projects SET title = :title, description = :description, category_id = :category_id, funding_type = :funding_type, status = :status, start_date = :start_date, end_date = :end_date WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'category_id' => $category_id,
            'funding_type' => $funding_type,
            'status' => $status,
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
    }

    public function deleteProject($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM projects WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getProjectMembers($project_id)
    {
        $stmt = $this->pdo->prepare("SELECT u.id, u.full_name AS Name, u.email AS Email, pm.role_in_project FROM project_members pm JOIN users u ON pm.user_id = u.id WHERE pm.project_id = :project_id");
        $stmt->execute(['project_id' => $project_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addProjectMember($project_id, $user_id, $role_in_project = null)
    {
        $check = $this->pdo->prepare("SELECT 1 FROM project_members WHERE project_id = :project_id AND user_id = :user_id");
        $check->execute(['project_id' => $project_id, 'user_id' => $user_id]);
        if ($check->fetch())
            return false;
        $stmt = $this->pdo->prepare("INSERT INTO project_members (project_id, user_id, role_in_project) VALUES (:project_id, :user_id, :role_in_project)");
        return $stmt->execute(['project_id' => $project_id, 'user_id' => $user_id, 'role_in_project' => $role_in_project]);
    }

    public function removeProjectMember($project_id, $user_id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM project_members WHERE project_id = :project_id AND user_id = :user_id");
        return $stmt->execute(['project_id' => $project_id, 'user_id' => $user_id]);
    }

    public function getProjectTeams($project_id)
    {
        $stmt = $this->pdo->prepare("SELECT t.* FROM project_teams pt JOIN teams t ON pt.team_id = t.id WHERE pt.project_id = :project_id");
        $stmt->execute(['project_id' => $project_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addTeamToProject($project_id, $team_id)
    {
        $check = $this->pdo->prepare("SELECT 1 FROM project_teams WHERE project_id = :project_id AND team_id = :team_id");
        $check->execute(['project_id' => $project_id, 'team_id' => $team_id]);
        if ($check->fetch())
            return false;
        $stmt = $this->pdo->prepare("INSERT INTO project_teams (project_id, team_id) VALUES (:project_id, :team_id)");
        return $stmt->execute(['project_id' => $project_id, 'team_id' => $team_id]);
    }

    public function removeTeamFromProject($project_id, $team_id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM project_teams WHERE project_id = :project_id AND team_id = :team_id");
        return $stmt->execute(['project_id' => $project_id, 'team_id' => $team_id]);
    }

    // Statistics Methods
    public function getProjectsByCategory()
    {
        $stmt = $this->pdo->prepare("SELECT c.name AS name, COUNT(p.id) AS count FROM projects p LEFT JOIN project_categories c ON p.category_id = c.id GROUP BY p.category_id, c.name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProjectsByYear()
    {
        $stmt = $this->pdo->prepare("SELECT YEAR(p.start_date) AS year, COUNT(p.id) AS count FROM projects p WHERE p.start_date IS NOT NULL GROUP BY YEAR(p.start_date) ORDER BY year DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProjectsBySupervisor()
    {
        $stmt = $this->pdo->prepare("SELECT u.id, u.full_name, COUNT(DISTINCT p.id) AS project_count FROM projects p LEFT JOIN users u ON p.encadrant_id = u.id GROUP BY p.encadrant_id, u.id, u.full_name ORDER BY project_count DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProjectsByStatus()
    {
        $stmt = $this->pdo->prepare("SELECT p.status, COUNT(p.id) AS count FROM projects p GROUP BY p.status");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalProjectCount()
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(id) AS total FROM projects");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    public function getProjectsWithDetails()
    {
        $stmt = $this->pdo->prepare("SELECT p.id, p.title, p.status, p.start_date, p.end_date, pc.name AS category, u.full_name AS supervisor FROM projects p LEFT JOIN project_categories pc ON p.category_id = pc.id LEFT JOIN users u ON p.encadrant_id = u.id");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProjectbyUserId($userId)
    {
        $stmt = $this->pdo->prepare("-- Projects
        SELECT p.*
        FROM projects p
        JOIN project_members pm ON p.id = pm.project_id
        WHERE pm.user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProjectCategories()
    {
        $stmt = $this->pdo->prepare("SELECT id, name FROM project_categories");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getFilteredProjects($categoryId = null, $supervisorId = null, $status = null)
    {
        $query = "SELECT p.*, pc.name AS category_name, u.full_name AS supervisor 
              FROM projects p 
              LEFT JOIN project_categories pc ON p.category_id = pc.id 
              LEFT JOIN users u ON p.encadrant_id = u.id 
              WHERE 1=1";

        $params = [];

        if ($categoryId) {
            $query .= " AND p.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        if ($supervisorId) {
            $query .= " AND p.encadrant_id = :supervisor_id";
            $params['supervisor_id'] = $supervisorId;
        }

        if ($status) {
            $query .= " AND p.status = :status";
            $params['status'] = $status;
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }




    public function getLatestProjects(int $limit = 3): array
    {
        $stmt = $this->pdo->prepare("
            SELECT * 
            FROM projects 
            ORDER BY start_date DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // optional: add team info
        foreach ($projects as &$p) {
            if (isset($p['team_id'])) {
                $teamStmt = $this->pdo->prepare("SELECT name FROM teams WHERE id = :id");
                $teamStmt->execute(['id' => $p['team_id']]);
                $team = $teamStmt->fetch(PDO::FETCH_ASSOC);
                $p['team_name'] = $team['name'] ?? '-';
            } else {
                $p['team_name'] = '-';
            }
        }

        return $projects;
    }

}





