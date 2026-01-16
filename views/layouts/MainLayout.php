<?php
require_once __DIR__ . '/../../config/BaseView.php';

class MainLayout extends BaseView
{
    private string $title;
    private BaseView $content;

    public function __construct(string $title, BaseView $content)
    {
        $this->title = $title;
        $this->content = $content;
    }

    public function render()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title><?= htmlspecialchars($this->title) ?></title>
            <link rel="stylesheet" href="assets/css/login.css">
        </head>
        <body>

        <header>
            <h1>Laboratoire Informatique</h1>
        </header>

        <main>
            <?php $this->content->render(); ?>
        </main>

        </body>
        </html>
        <?php
    }
}
