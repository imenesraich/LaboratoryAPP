<?php
require_once __DIR__ . '/../models/publicationType.php';
require_once __DIR__ . '/../views/admin/PublicationTypes.php';

class PublicationTypeController
{
    private $pubTypeModel;
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->getConnection();
        $this->pubTypeModel = new PublicationType($this->pdo);
    }

    public function getAllTypes()
    {
        $currentUserRole = $_SESSION['role'] ?? 'user';
        $data = $this->pubTypeModel->getAllTypesWithSubmitter(); // <- updated

        $view = new PublicationsTypes($data, $currentUserRole);
        $view->render();
    }

    public function approveType($id)
    {
        $this->pubTypeModel->setStatus($id, 'approved');
        header('Location: index.php?action=publicationTypes');
    }

    public function refuseType($id)
    {
        $this->pubTypeModel->setStatus($id, 'rejected');
        header('Location: index.php?action=publicationTypes');
    }

    public function deleteType($id)
    {
        $this->pubTypeModel->deleteType($id);
        header('Location: index.php?action=publicationTypes');
    }
}
?>