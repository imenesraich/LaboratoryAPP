<?php
require_once __DIR__ . '/../layouts/UserLayout.php';
require_once __DIR__ . '/../components/buttons.php';
require_once __DIR__ . '/../components/table.php';

class UserReservationsView extends BaseView
{
    private array $reservations;

    public function __construct(array $reservations = [])
    {
        $this->reservations = $reservations;
    }

    public function render()
    {
            $Addbuyyon= new Buttons([['label' => 'Add Reservation', 'type' => 'button', 'onClick' => "window.location.href='index.php?action=addReservationForm'"]]);
            $Addbuyyon->render();         
            echo "<br><br>";
            if (empty($this->reservations)) {
                echo "<p>Aucune réservation pour le moment.</p>";
                return;
            }
            $headers = ['Équipement', 'Début', 'Fin', 'Status', 'Actions'];
            $rows = [];
            foreach ($this->reservations as $r) {
                $rows[] = [
                    htmlspecialchars($r['equipment_name'] ?? '-'),
                    date('d/m/Y H:i', strtotime($r['start_time'])),
                    date('d/m/Y H:i', strtotime($r['end_time'])),
                    htmlspecialchars($r['status'] ?? '-'),
                    "<a href='index.php?action=editReservation&id={$r['id']}' class='btn btn-sm btn-warning'>Modifier</a> " .
                    "<a href='index.php?action=deleteReservationUser&id={$r['id']}' class='btn btn-sm btn-danger'>Supprimer</a>"
                ];
            }
            (new Table($headers, $rows))->render();
       
    }
}
?>
