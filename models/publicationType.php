<?php
class PublicationType
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllTypes()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM publication_types ORDER BY id DESC');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setStatus($id, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE publication_types SET status = :status WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function deleteType($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM publication_types WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
     public function requestType($name, $userId)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO publication_types (name, status)
             VALUES (:name, 'pending')"
        );
        return $stmt->execute(['name' => $name]);
    }
      public function getApprovedTypes()
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, name
             FROM publication_types
             WHERE status = 'approved'
             ORDER BY name"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getSubmitterName($type_id)
{
    $stmt = $this->pdo->prepare("
        SELECT u.full_name
        FROM publication_types pt
        LEFT JOIN users u ON pt.submitted_by = u.id
        WHERE pt.id = :id
    ");
    $stmt->execute(['id' => $type_id]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    return $r['full_name'] ?? '-';
}
public function getAllTypesWithSubmitter()
{
    $stmt = $this->pdo->prepare("
        SELECT 
            pt.*, 
            u.full_name AS submitter_name
        FROM 
            publication_types pt
        LEFT JOIN 
            users u ON pt.submitted_by = u.id
        ORDER BY 
            pt.id DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
?>
