<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/forms.php';

class EventCreateView extends BaseView
{
    private $eventTypes;

    public function __construct($eventTypes = [])
    {
        $this->eventTypes = $eventTypes;
    }

    public function render()
    {
        $fields = [
            [
                'type' => 'text',
                'name' => 'title',
                'label' => 'Event Title',
                'placeholder' => 'Enter event title',
                'required' => true
            ],
            [
                'type' => 'textarea',
                'name' => 'description',
                'label' => 'Event Description',
                'placeholder' => 'Enter event description',
                'required' => true
            ],
            [
                'type' => 'select',
                'name' => 'type_id',
                'label' => 'Event Type',
                'options' => $this->eventTypes, // array of ['id' => ..., 'name' => ...]
                'required' => true
            ],
            [
                'type' => 'text',
                'name' => 'registration_link',
                'label' => 'Registration Link',
                'placeholder' => 'Enter Google Form URL',
                'required' => false
            ],
            [
                'type' => 'date',
                'name' => 'event_date',
                'label' => 'Event Date',
                'required' => true
            ],
            [
                'type' => 'time',
                'name' => 'start_time',
                'label' => 'Start Time',
                'required' => true
            ],
            [
                'type' => 'time',
                'name' => 'end_time',
                'label' => 'End Time',
                'required' => true
            ]
        ];

        $form = new Form("index.php?action=storeEvent", $fields, "Create Event");

        $layout = new AdminLayout($form, new SideBare(), null, 'Create Event');
        $layout->render();
    }
}
?>
