<?php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function login($username, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username");
        
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
       
        if ($user && $password === $user['password']) {
            return $user;
        }
        return false;
    }
        public function getSupervisors() {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT u.id, u.full_name
            FROM users u
            JOIN projects p ON u.id = p.encadrant_id
            WHERE p.encadrant_id IS NOT NULL
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getEmail(){
        $stmt = $this->pdo->prepare("SELECT email FROM users WHERE email IS NOT NULL");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

    public function getUserById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function createUser($username, $full_name, $email, $password)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (username, full_name, email, password) 
            VALUES (:username, :full_name, :email, :password)
        ");
        return $stmt->execute([
            'username' => $username,
            'full_name' => $full_name,
            'email' => $email,
            'password' => $password
        ]);
    }

    public function updateProfile($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE users SET
            full_name = :full_name,
            email = :email,
            domain_research = :domain_research,
            photo = :photo
            WHERE id = :id
        ");
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'domain_research' => $data['domain_research'],
            'photo' => $data['photo'],
            'id' => $id
        ]);
    }


    public function getBasicUsers()
    {
        $stmt = $this->pdo->prepare("SELECT id, full_name AS Name, email AS Email FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function deleteUser($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    public function updateUser($username, $full_name, $email, $password)
    {
        $stmt = $this->pdo->prepare("
            UPDATE users SET
            full_name = :full_name,
            email = :email,
            password = :password
            WHERE username = :username
        ");
        return $stmt->execute([
            'full_name' => $full_name,
            'email' => $email,
            'password' => $password,
            'username' => $username
        ]);
    }
    public function getAllUsers(): array
    {
        return $this->fetchUsers();
    }
    public function getUser(){
        $stmt = $this->pdo->prepare('SELECT * FROM users');
        $stmt->execute(); 
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    private function fetchUsers(string $where = '', array $params = []): array
    {
        $sql = "
        SELECT 
            users.id,
            users.full_name AS Name,
            users.email AS Email,
            roles.name AS Role,
            users.speciality AS Speciality,
            users.statue AS statue
        FROM users
        LEFT JOIN user_roles ON users.id = user_roles.user_id
        LEFT JOIN roles ON user_roles.role_id = roles.id
        $where
        GROUP BY users.id, users.full_name, users.email, roles.name, users.speciality, users.statue
    ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserRoles($userId) {
    $stmt = $this->pdo->prepare("
        SELECT r.name
        FROM roles r
        JOIN user_roles ur ON r.id = ur.role_id
        WHERE ur.user_id = :user_id
    ");
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN); 
}

    public function getAllTeamUsers(int $team_id): array
    {
        return $this->fetchUsers(
            'WHERE users.team_id = :team_id',
            ['team_id' => $team_id]
        );
    }
  
    public function getUserByPosition($position)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE position = :position LIMIT 1");
        $stmt->execute(['position' => $position]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getUsersByPositions()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE position IS NOT NULL ORDER BY position");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $positions = [];
        foreach ($users as $u) {
            $pos = $u['position'] ?? 'Other';
            if (!isset($positions[$pos]))
                $positions[$pos] = [];
            $positions[$pos][] = $u;
        }
        return $positions;
    }
    public function getSpecialites()
    {
        return $this->pdo
            ->query("SELECT DISTINCT speciality FROM users WHERE speciality IS NOT NULL")
            ->fetchAll(PDO::FETCH_COLUMN);
    }
    public function getByEmail($email)
{
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
    public function getStatuts()
    {
        return $this->pdo
            ->query("SELECT DISTINCT statue FROM users WHERE statue IS NOT NULL")
            ->fetchAll(PDO::FETCH_COLUMN);
    }
    public function getUsersFiltered(array $filters)
    {
        $sql = "
        SELECT u.id, u.full_name AS Name, u.email AS Email,
               r.name AS Role, u.speciality AS speciality,
               u.statue AS statue,
               u.position,
               COUNT(pa.publication_id) AS NombreDePublication
        FROM users u
        LEFT JOIN user_roles ur ON u.id = ur.user_id
        LEFT JOIN roles r ON ur.role_id = r.id
        LEFT JOIN publication_authors pa ON pa.user_id = u.id
        WHERE 1=1
    ";

        $params = [];

        if (!empty($filters['role'])) {
            $sql .= " AND r.name = :role";
            $params['role'] = $filters['role'];
        }

        if (!empty($filters['speciality'])) {
            $sql .= " AND u.speciality = :speciality";
            $params['speciality'] = $filters['speciality'];
        }

        if (!empty($filters['statue'])) {
            $sql .= " AND u.statue = :statue";
            $params['statue'] = $filters['statue'];
        }

        $sql .= "
        GROUP BY u.id, u.full_name, u.email, r.name, u.speciality, u.statue
        ";

        if (!empty($filters['min_publications'])) {
            $sql .= " HAVING COUNT(pa.publication_id) >= :minpub";
            $params['minpub'] = (int) $filters['min_publications'];
        }


        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


public function getPublicUsers()
{
    $sql = "
        SELECT 
            u.id,
            u.full_name AS Name,
            u.email AS Email,
            r.name AS Role,
            u.speciality AS Speciality,
            u.statue AS Statue,
            t.name AS Team
        FROM users u
        LEFT JOIN user_roles ur ON u.id = ur.user_id
        LEFT JOIN roles r ON ur.role_id = r.id
        LEFT JOIN teams t ON u.team_id = t.id
        GROUP BY u.id, u.full_name, u.email, r.name, u.speciality, u.statue, t.name
    ";

    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
?>