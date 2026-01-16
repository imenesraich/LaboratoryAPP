<?php
require_once __DIR__ . '/../components/forms.php';
require_once __DIR__ . '/../components/buttons.php';
require_once __DIR__ . '/../components/ScrollBar.php';

class AddReservation extends BaseView
{
    private array $equipments;

    public function __construct(array $equipments)
    {
        $this->equipments = $equipments;
    }

    public function render()
    {
        if (!empty($_SESSION['reservation_feedback'])) {
            echo "<div class='reservation-feedback'>";
            echo $_SESSION['reservation_feedback'];
            echo "</div>";
            unset($_SESSION['reservation_feedback']);
        }

        echo "<h2>Nouvelle réservation</h2>";

        $equipmentOptions = array_map(fn($e) => [
            'id' => $e['id'],
            'label' => $e['name'] . ' (' . ucfirst($e['status'] ?? 'unknown') . ')',
        ], $this->equipments);

        $scroll = new ScrollBar($equipmentOptions, 'equipment_ids', 300, true);

        $fields = [
            [
                'type' => 'custom',
                'name' => 'equipment_ids',
                'label' => 'Choisir les équipements',
                'render' => fn() => $scroll->render()
            ],
            [
                'type' => 'datetime-local',
                'name' => 'start_date',
                'label' => 'Date de début',
                'required' => true
            ],
            [
                'type' => 'datetime-local',
                'name' => 'end_date',
                'label' => 'Date de fin',
                'required' => true
            ]
        ];

        $form = new Form('index.php?action=addReservation', $fields, 'Créer la réservation');
        $form->render();

        $cancelButton = new Buttons([
            [
                'label' => 'Annuler',
                'type' => 'button',
                'onClick' => "window.location.href='index.php?action=equipmentDashboard'"
            ]
        ]);
        $cancelButton->render();
    }
}
?>
