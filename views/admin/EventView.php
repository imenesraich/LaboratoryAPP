<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/table.php'; // your table component

class EventView extends BaseView
{
    private $events;

    public function __construct($events)
    {
        $this->events = $events;
    }

    public function render()
    {
        $headers = ['Title', 'Type', 'Creator', 'Status', 'Actions'];
        $keys = ['title', 'type_name', 'creator_name', 'status', 'actions'];

        $rows = [];
        foreach ($this->events as $event) {

            // Build actions HTML
            $actionsHtml = '<a href="index.php?action=viewEvent&id=' . $event['id'] . '">View</a> ';
            
            
                $actionsHtml .= '<a href="index.php?action=approveEvent&id=' . $event['id'] . '" style="color:green; margin-left:5px;">Approve</a> ';
                $actionsHtml .= '<a href="index.php?action=rejectEvent&id=' . $event['id'] . '" style="color:red; margin-left:5px;">Reject</a>';
            

            $rows[] = [
                'title' => $event['title'],
                'type_name' => $event['type_name'] ?? '-',
                'creator_name' => $event['creator_name'] ?? '-',
                'status' => $event['status'],
                'actions' => ['html' => $actionsHtml]
            ];
        }

        $table = new Table($headers, $keys, $rows, [], 'All Events');
        $button = new Buttons([['label'=>'Add Event','type'=>'button','onClick'=>"window.location.href='index.php?action=createEvent'"]]);

        $layout = new AdminLayout($table, new SideBare(), $button, 'Events');
        $layout->render();
    }
}
