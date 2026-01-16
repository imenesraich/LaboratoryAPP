<?php
require_once __DIR__ . '/../components/MenuNav.php';

class MenuView
{
    public function render()
    {
        $menuItems = [
            ['id' => 1, 'title' => 'Accueil', 'url' => 'index.php?action=Userdashboard'],
            ['id' => 2, 'title' => 'Projets', 'url' => 'index.php?action=projectByCategory'],
            ['id' => 3, 'title' => 'Publications', 'url' => 'index.php?action=publications'],
            ['id' => 4, 'title' => 'Équipements', 'url' => 'index.php?action=equipmentDashboard'],
            ['id' => 5, 'title' => 'Membres', 'url' => 'index.php?action=members'],
            ['id' => 6, 'title' => 'Contact', 'url' => 'index.php?action=contact'],
        ];

        $nav = new MenuNav($menuItems);
        $nav->render();
    }
}
