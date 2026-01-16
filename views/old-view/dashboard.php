<?php
require_once __DIR__ . '/../../config/BaseView.php';

class DashboardView extends BaseView
{
    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function render()
    {
        $user = $this->data['user'];
        $projects = $this->data['projects'];
        $publications = $this->data['publications'];
        $reservations = $this->data['reservations'];

        echo "<h1>Bienvenue, " . htmlspecialchars($user['full_name']) . "!</h1>";
        $rows = [];
        foreach ($publications as $p) {
            $actionHtml = "<a href='index.php?action=viewPublication&id=" . urlencode($p['id']) . "'>View</a>";
            $p['Action'] = ['html' => $actionHtml];

            $rows[] = [
                'Title' => $p['title'],
                'Authors' => $p['authors'],
                'Date' => $p['publication_date'],
                'Status' => $p['status'],
                'Action' => $p['Action'], 
            ];
        }

        
        (new Table(
            ['Title', 'Authors', 'Date', 'Status', 'Action'],
            ['Title', 'Authors', 'Date', 'Status', 'Action'],
            $rows,
            [] 
        ))->render();



        $addBtn = new Buttons([
            [
                'label' => 'Add Publication',
                'type' => 'button',
                'onClick' => "window.location.href='index.php?action=addPublicationForm'"
            ]
        ]);
        $addBtn->render();
        echo "<h2>My Projects</h2>";
        $rows = [];
        foreach ($projects as $p) {
            $actions = "<a href='index.php?action=showProject&id=" . urlencode($p['id']) . "'>View</a> ";
            $actions .= "<a href='index.php?action=showProject&id=" . urlencode($p['id']) . "&edit=1'>Edit</a> ";
            $actions .= "<a href='index.php?action=deleteProject&id=" . urlencode($p['id']) . "' style='color:red;' onclick=\"return confirm('Delete this project?');\">Delete</a>";
            $p['Actions'] = ['html' => $actions];
            $rows[] = $p;
        }

        (new Table(
            ['ID', 'Title', 'Description', 'Status', 'Actions'], 
            ['id', 'title', 'description', 'status', 'Actions'], 
            $rows,
            []
        ))->render();


        (new Buttons([
            [
                'label' => 'Add Project',
                'type' => 'button',
                'onClick' => "window.location.href='index.php?action=addProjectForm'"
            ]
        ]))->render();
        echo "<h2>My Reservations</h2>";
        (new Buttons([
            [
                'label' => 'Add Reservation',
                'type' => 'button',
                'onClick' => "window.location.href='index.php?action=addReservationForm'"
            ]
        ]))->render();
        $rowsEquipment = [];
        foreach ($reservations as $r) {

            $actions = "<a href='index.php?action=editReservation&id=" . urlencode($r['id']) . "'>Edit</a> ";
            $actions .= "<a href='index.php?action=deleteReservationUser&id=" . urlencode($r['id']) . "' style='color:red;' onclick=\"return confirm('Delete this reservation?');\">Delete</a>";
            $r['Actions'] = ['html' => $actions];

            $rowsEquipment[] = $r;
        }

        (new Table(
            ['Name', 'Type', 'Start Time', 'End Time', 'Status', 'Actions'], 
            ['equipment_name', 'equipment_type', 'start_time', 'end_time', 'status', 'Actions'], 
            $rowsEquipment,
            []
        ))->render();





    }
}
?>