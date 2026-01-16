<?php
require_once __DIR__ . '/SideBareComponent.php';

class SideBare extends BaseView{
    private SideBarComponent $component;

    public function __construct(array $links = []) {
        $defaultLinks = [
            'Users' => 'index.php?action=dashboard',
            'Teams' => 'index.php?action=team',
            'Projects' => 'index.php?action=projects',
            'Publications' => 'index.php?action=publications',
            'Statistics' => 'index.php?action=statistics',
            'Notification' => 'index.php?action=notifications',
            'Equipment' => 'index.php?action=equipmentDashboard',
            'Events' => 'index.php?action=events',
            'Reservation' => 'index.php?action=reservationHistory',
            'Type' => 'index.php?action=publicationTypes',
            'Logout' => 'index.php?action=logout'
        ];

        $this->component = new SideBarComponent($links ?: $defaultLinks, "Admin Menu");
    }

    public function render() {
        $this->component->render();
    }
}
?>
