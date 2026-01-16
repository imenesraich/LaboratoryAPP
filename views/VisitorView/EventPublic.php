<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/UserLayout.php';

class EventPublicView extends BaseView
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
        $headers = ['Field', 'Value'];
        $keys = ['field', 'value'];

        $rows = [
            ['field' => 'Title', 'value' => $this->event['title']],
            ['field' => 'Type', 'value' => $this->event['type_name'] ?? '-'],
            ['field' => 'Organizer', 'value' => $this->event['creator_name'] ?? '-'],
            ['field' => 'Description', 'value' => $this->event['description']],
        ];

        if (!empty($this->event['registration_link'])) {
            $rows[] = [
                'field' => 'Registration',
                'value' => [
                    'html' =>
                        '<a href="' . htmlspecialchars($this->event['registration_link']) . '" target="_blank">
                            Register here
                        </a>'
                ]
            ];
        }

        $table = new Table($headers, $keys, $rows, [], 'Event Details');

        $table->render();
    }
}
