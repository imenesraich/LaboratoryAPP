<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';

class EventDetailsView extends BaseView
{
    private $event;
    private $dates;
    private $equipments;

    public function __construct($event, $dates, $equipments)
    {
        $this->event = $event;
        $this->dates = $dates;
        $this->equipments = $equipments;
    }
            public function render()
            {   
                echo '<h1>Event Details</h1>';

                echo '<p><strong>Title:</strong> ' . htmlspecialchars($this->event['title']) . '</p>';
                echo '<p><strong>Description:</strong> ' . htmlspecialchars($this->event['description']) . '</p>';
                echo '<p><strong>Type:</strong> ' . htmlspecialchars($this->event['type_name'] ?? '-') . '</p>';
                echo '<p><strong>Creator:</strong> ' . htmlspecialchars($this->event['creator_name'] ?? '-') . '</p>';
                echo '<p><strong>Status:</strong> ' . htmlspecialchars($this->event['status']) . '</p>';

                echo '<h3>Event Dates</h3>';
                if (!empty($this->dates)) {
                    echo '<p><strong>Status:</strong>  NOT EMPTY</p>';
                    echo '<ul>';
                    $rows = [];
                    foreach ($this->dates as $d) {
                        $actions = '<a href="index.php?action=editDate&id=' . ($d['id'] ?? '') . '">Edit</a>';
                        $actions = ['html' => $actions];

                        $rows[] = [
                            'id' => $d['id'] ?? '-',
                            'event_date' => $d['event_date'] ?? '-',
                            'start_time' => $d['start_time'] ?? '-',
                            'end_time' => $d['end_time'] ?? '-',
                            'Actions' => $actions
                        ];
                    }
                    $headers = ['ID', 'Event Date', 'Start Time', 'End Time', 'Actions'];
                    $keys = ['id', 'event_date', 'start_time', 'end_time', 'Actions'];
                    $table = new Table($headers, $keys, $rows);
                    $table->render();

                } else {
                    echo '<p>No dates available.</p>';
                }

                // Equipments
                echo '<h3>Equipment Used</h3>';
                if (!empty($this->equipments)) {
                    $eqRows = [];
                    foreach ($this->equipments as $eq) {
                        $actions = '<a href="index.php?action=editEquipment&id=' . ($eq['id'] ?? '') . '">Edit</a>';
                        $actions = ['html' => $actions];

                        $eqRows[] = [
                            'id' => $eq['id'] ?? '-',
                            'name' => $eq['name'] ?? '-',
                            'status' => $eq['status'] ?? '-',
                            'Actions' => $actions
                        ];
                    }
                    $eqHeaders = ['ID', 'Name', 'Status', 'Actions'];
                    $eqKeys = ['id', 'name', 'status', 'Actions'];

                    $eqTable = new Table($eqHeaders, $eqKeys, $eqRows);
                    $eqTable->render();
                } else {
                    echo '<p>No equipment assigned.</p>';
                }

                echo '<a href="index.php?action=events">Back to Events</a>';
            }
    

      
    }

?>