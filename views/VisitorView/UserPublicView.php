<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/UserLayout.php';

class PublicUserListView extends BaseView
{
    private array $users;

    public function __construct(array $users)
    {
        $this->users = $users;
    }

    public function render()
    {
        $headers = [
            'Name',
            'Email',
            'Role',
            'Speciality',
            'Team',
            'Actions'
        ];

        $keys = [
            'Name',
            'Email',
            'Role',
            'Speciality',
            'Team',
            'Actions'
        ];

        $rows = [];

        foreach ($this->users as $u) {

            $actions =
                "<a href='index.php?action=publicUserProfile&id={$u['id']}'>
                    Voir plus
                </a>";

            $u['Actions'] = ['html' => $actions];
            $rows[] = $u;
        }

        $table = new Table(
            $headers,
            $keys,
            $rows,
            [],
            'Our Team Members'
        );

        $layout = new UserLayout('Users', $table);
        $layout->render();
    }
}
