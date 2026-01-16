<?php
require_once __DIR__ . '/../components/forms.php';

class EditReservation extends BaseView {
    private array $reservation;

    public function __construct(array $reservation) {
        $this->reservation = $reservation;
    }

    public function render() {
        $form = new Form(
            "index.php?action=updateReservation",
            [
                [
                    'type' => 'hidden',
                    'name' => 'id',
                    'value' => $this->reservation['id']
                ],
                [
                    'type' => 'datetime-local',
                    'name' => 'start_time',
                    'label' => 'Start Time',
                    'value' => date('Y-m-d\TH:i', strtotime($this->reservation['start_time'])),
                    'required' => true
                ],
                [
                    'type' => 'datetime-local',
                    'name' => 'end_time',
                    'label' => 'End Time',
                    'value' => date('Y-m-d\TH:i', strtotime($this->reservation['end_time'])),
                    'required' => true
                ]
            ],
            "Update"
        );

        echo "<h2>Edit Reservation</h2>";
        $form->render();
    }
}
?>
