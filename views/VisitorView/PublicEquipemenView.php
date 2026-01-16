<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/buttons.php';
require_once __DIR__ . '/../layouts/UserLayout.php';

class PublicEquipmentView extends BaseView
{
    private array $equipments;
    private array $reservations;

    public function __construct(array $equipments, array $reservations = [])
    {
        $this->equipments = $equipments;
        $this->reservations = $reservations;
    }

    public function render()
    {
        echo "<h1>Our Equipments</h1>";

        foreach ($this->equipments as $e) {
            $equipmentRows = [
                [
                    'Attribute' => 'Name',
                    'Value' => $e['name']
                ],
                [
                    'Attribute' => 'Type',
                    'Value' => $e['type_name'] ?? 'Unknown'
                ],
                [
                    'Attribute' => 'Status',
                    'Value' => $e['status'] ?? 'Unknown'
                ]
            ];

            $reservationRows = [];
            if (isset($this->reservations[$e['id']]) && count($this->reservations[$e['id']]) > 0) {
                foreach ($this->reservations[$e['id']] as $r) {
                    $reservationRows[] = [
                        'Start' => date('Y-m-d H:i', strtotime($r['start_time'])),
                        'End' => date('Y-m-d H:i', strtotime($r['end_time'])),
                        'Reserved By' => $r['user_name'] ?? ($r['team_name'] ?? 'N/A')
                    ];
                }
            }

            $equipmentTable = new Table(
                ['Attribute', 'Value'],
                ['Attribute', 'Value'],
                $equipmentRows
            );

            $equipmentTable->render();

            if (!empty($reservationRows)) {
                echo "<h4>Upcoming Reservations</h4>";
                $reservationTable = new Table(
                    ['Start', 'End', 'Reserved By'],
                    ['Start', 'End', 'Reserved By'],
                    $reservationRows
                );
                $reservationTable->render();
            } else {
                echo "<p>No upcoming reservations</p>";
            }

            echo "<hr style='margin:30px 0;'>";
        }
    }
}
?>
