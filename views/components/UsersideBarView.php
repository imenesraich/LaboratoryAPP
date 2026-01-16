<?php
require_once __DIR__ . '/SideBareComponent.php';

class UserSidebarView extends BaseView{
    private SideBarComponent $component;

    public function __construct(array $links = []) {
        $defaultLinks = [
            'Mon Dashboard' => 'index.php?action=Userdashboard',
            'HomePage' => 'index.php?action=homePage',
            'Mon Profil' => 'index.php?action=profile',
            'Mes Projets' => 'index.php?action=projects',
            'Publications' => 'index.php?action=MemberPublication',
            'Reservations' => 'index.php?action=userReservations',
            'Déconnexion' => 'index.php?action=logout'
        ];

        $this->component = new SideBarComponent($links ?: $defaultLinks, "Menu Utilisateur");
    }

    public function render() {
        $this->component->render();
    }
}
?>
