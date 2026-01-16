    <?php
    class Publication {
        private $pdo;

        public function __construct($pdo){
            $this->pdo = $pdo;
        }

        public function __destruct(){
            $this->pdo = null;
        }

        public function getPublication($id){
            $stmt = $this->pdo->prepare("SELECT * FROM publications WHERE id = :id");
            $stmt->execute(['id'=>$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getUserPublications($user_id){
            $stmt = $this->pdo->prepare("SELECT pub.* FROM publications pub
             JOIN publication_authors pa ON pub.id = pa.publication_id WHERE pa.user_id = :user_id");
            $stmt->execute(['user_id'=>$user_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getPendingPublications(){
            $stmt = $this->pdo->prepare("SELECT * FROM publications WHERE status IS NULL OR status = 'pending'");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getAllPublications(){
            $stmt = $this->pdo->prepare("SELECT * FROM publications");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getAuthorsByPublication($publication_id){
            $stmt = $this->pdo->prepare("SELECT u.id, u.full_name FROM publication_authors pa JOIN users u ON pa.user_id = u.id WHERE pa.publication_id = :id");
            $stmt->execute(['id'=>$publication_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getTypeName($type_id){
            if(!$type_id) return null;
            $stmt = $this->pdo->prepare("SELECT name FROM publication_types WHERE id = :id");
            $stmt->execute(['id'=>$type_id]);
            $r = $stmt->fetch(PDO::FETCH_ASSOC);
            return $r['name'] ?? null;
        }

        public function getAssociatedTeam($publication_id){
            $stmt = $this->pdo->prepare("SELECT t.id, t.name FROM publications pub LEFT JOIN project_teams pt ON pub.project_id = pt.project_id LEFT JOIN teams t ON pt.team_id = t.id WHERE pub.id = :id LIMIT 1");
            $stmt->execute(['id'=>$publication_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        public function getTeamPublications($team_id){
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT pub.* 
                FROM publications pub
                JOIN publication_authors pa ON pub.id = pa.publication_id
                WHERE pa.team_id = :team_id
            ");
            $stmt->execute(['team_id'=>$team_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function validatePublication($id){
            $stmt = $this->pdo->prepare("UPDATE publications SET status = 'approved' WHERE id = :id");
            return $stmt->execute(['id'=>$id]);
        }

        public function setStatus($id, $status){
            $allowed = ['pending','approved','rejected'];
            if(!in_array($status, $allowed)) return false;
            $stmt = $this->pdo->prepare("UPDATE publications SET status = :status WHERE id = :id");
            return $stmt->execute(['status'=>$status,'id'=>$id]);
        }

        public function deletePublication($id){
            $stmt = $this->pdo->prepare("DELETE FROM publications WHERE id = :id");
            return $stmt->execute(['id'=>$id]);
        }

        public function classifyPublication($id){
            $pub = $this->getPublication($id);
            if(!$pub) return false;
            $title = strtolower($pub['title'] ?? '');
            // try to find a project
            $stmt = $this->pdo->prepare("SELECT id,title FROM projects");
            $stmt->execute();
            $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $project_id = null;
            foreach($projects as $p){
                if (stripos($title, strtolower($p['title'])) !== false){
                    $project_id = $p['id'];
                    break;
                }
            }
            $type_id = $pub['type_id'] ?? 1;
            $u = $this->pdo->prepare("UPDATE publications SET type_id = :type_id, project_id = :project_id WHERE id = :id");
            return $u->execute(['type_id'=>$type_id,'project_id'=>$project_id,'id'=>$id]);
        }
   public function createPublication(
    $title,
    $abstract,
    $publication_date,
    $type_id,
    $author_ids,
    $file_path = null,
    $original_name = null
) {
    $stmt = $this->pdo->prepare(
        "INSERT INTO publications 
        (title, abstract, publication_date, type_id, file_path, file_original_name, status)
        VALUES (:title, :abstract, :date, :type, :file_path, :original_name, 'pending')"
    );

    $stmt->execute([
        'title' => $title,
        'abstract' => $abstract,
        'date' => $publication_date,
        'type' => $type_id,
        'file_path' => $file_path,
        'original_name' => $original_name
    ]);

    $publication_id = $this->pdo->lastInsertId();
    $this->addAuthors($publication_id, $author_ids);

    return $publication_id;
}

        public function addAuthors($publication_id, array $author_ids)
    {
        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO publication_authors (publication_id, user_id)
            VALUES (:pid, :uid)"
        );

        foreach ($author_ids as $uid) {
            $stmt->execute([
                'pid' => $publication_id,
                'uid' => $uid
            ]);
        }

    }
    public function getUserPublicationsDetailed($user_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT p.id, p.title, p.publication_date,
                pt.name AS type
            FROM publications p
            JOIN publication_authors pa ON pa.publication_id = p.id
            LEFT JOIN publication_types pt ON p.type_id = pt.id
            WHERE pa.user_id = :uid
        ");
      
        $stmt->execute(['uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getPublicPublications(): array {
    $stmt = $this->pdo->prepare("SELECT * FROM publications WHERE visibility = 'public' ORDER BY publication_date DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getPublicPublicationD($id)
{
    $stmt = $this->pdo->prepare("
        SELECT pub.*, 
               pt.name AS type_name
        FROM publications pub
        LEFT JOIN publication_types pt ON pub.type_id = pt.id
        WHERE pub.id = :id
          AND pub.visibility = 'public'
        LIMIT 1
    ");

    $stmt->execute(['id' => $id]);
    $pub = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pub) {
        return null;
    }

    // Authors
    $authors = $this->getAuthorsByPublication($id);
    $pub['authors'] = implode(', ', array_map(fn($a) => $a['full_name'], $authors));

    // Team (same logic as everywhere else)
    $team = $this->getAssociatedTeam($id);
    $pub['team_name'] = $team['name'] ?? '';

    return $pub;
}



    public function getAuthorsString($publication_id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT u.full_name
            FROM publication_authors pa
            JOIN users u ON u.id = pa.user_id
            WHERE pa.publication_id = :id
            AND pa.visibility = 'public'"
        );
        $stmt->execute(['id' => $publication_id]);
        return implode(', ', array_column($stmt->fetchAll(), 'full_name'));
    }
        public function getProjectPublications($projectId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM publications WHERE project_id = :project_id");
        $stmt->execute(['project_id' => $projectId]);
        $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Enrich publications with authors, type, and team
        foreach ($publications as &$pub) {
            $pub['authors'] = $this->getAuthorsString($pub['id']);
            $pub['type_name'] = $this->getTypeName($pub['type_id']);
            $team = $this->getAssociatedTeam($pub['id']);
            $pub['team_name'] = $team['name'] ?? '-';
        }
        return $publications;
    }
    public function getFilteredPublications($filters = []) {
    $year = $filters['year'] ?? null;
    $author_id = $filters['author_id'] ?? null;
    $type_id = $filters['type_id'] ?? null;
    $domain = $filters['domain'] ?? null;

    $sql = "
        SELECT DISTINCT pub.* 
        FROM publications pub
        LEFT JOIN publication_types pt ON pub.type_id = pt.id
        LEFT JOIN publication_authors pa ON pub.id = pa.publication_id
        LEFT JOIN users u ON pa.user_id = u.id
        WHERE 1=1
    ";
    $params = [];

    if ($year) {
        $sql .= " AND YEAR(pub.publication_date) = :year";
        $params['year'] = $year;
    }
    if ($author_id) {
        $sql .= " AND pa.user_id = :author_id";
        $params['author_id'] = $author_id;
    }
    if ($type_id) {
        $sql .= " AND pub.type_id = :type_id";
        $params['type_id'] = $type_id;
    }
    if ($domain) {
        $sql .= " AND u.domain_research LIKE :domain";
        $params['domain'] = "%$domain%";
    }

    $sql .= " ORDER BY pub.publication_date DESC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    $pubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Enrichir avec auteurs, type et équipe (comme dans getAllPublications)
    foreach ($pubs as &$p) {
        $p['authors'] = $this->getAuthorsString($p['id']);
        $p['type_name'] = $this->getTypeName($p['type_id']);
        $team = $this->getAssociatedTeam($p['id']);
        $p['team_name'] = $team['name'] ?? null;
        $p['status'] = $p['status'] ?? 'pending';
    }
    return $pubs;
}

// Ajoutez aussi ces méthodes utilitaires si absentes
public function getAllAuthors() {
    $stmt = $this->pdo->prepare("SELECT id, full_name FROM users WHERE full_name IS NOT NULL ORDER BY full_name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getAllTypes() {
    $stmt = $this->pdo->prepare("SELECT id, name FROM publication_types WHERE status = 'approved' ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getDistinctYears() {
    $stmt = $this->pdo->prepare("SELECT DISTINCT YEAR(publication_date) as year FROM publications WHERE publication_date IS NOT NULL ORDER BY year DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

public function getLatestPublications(int $limit = 3): array {
    $stmt = $this->pdo->prepare("
        SELECT * 
        FROM publications 
        WHERE visibility = 'public' 
        ORDER BY publication_date DESC 
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // enrich with authors, type, and team
    foreach ($publications as &$pub) {
        $pub['authors'] = $this->getAuthorsString($pub['id']);
        $pub['type_name'] = $this->getTypeName($pub['type_id']);
        $team = $this->getAssociatedTeam($pub['id']);
        $pub['team_name'] = $team['name'] ?? '-';
    }
    return $publications;
}

        
    }