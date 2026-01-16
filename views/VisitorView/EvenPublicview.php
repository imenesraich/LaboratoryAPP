<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/UserLayout.php';

class EventPublicListView extends BaseView
{
    private $events;

    public function __construct($events)
    {
        $this->events = $events;
    }

    public function render()
    {
        $headers = ['Title', 'Type', 'Date', 'Actions'];
        $keys    = ['title', 'type_name', 'event_date', 'actions'];

        $rows = [];

        foreach ($this->events as $event) {

            $actionsHtml =
                '<a href="index.php?action=viewEventPublic&id=' . $event['id'] . '">View</a>';

            if (!empty($event['registration_link'])) {
                $actionsHtml .=
                    ' | <a href="' . htmlspecialchars($event['registration_link']) . '" target="_blank">Register</a>';
            }

            $rows[] = [
                'title'       => $event['title'],
                'type_name'   => $event['type_name'] ?? '-',
                'event_date'  => $event['event_date'] ?? '-',
                'actions'     => ['html' => $actionsHtml],
            ];
        }

        $table = new Table($headers, $keys, $rows, [], 'Upcoming Events');

        $layout = new UserLayout('Events', $table);
        $layout->render();
    }
}
