<?php
require_once __DIR__ . '/../../config/BaseView.php';

class DashboardLayout extends BaseView
{
    private $content;
    private $sidebar;
    private $pageTitle;

    public function __construct(BaseView $content, BaseView $sidebar, $pageTitle = "Dashboard")
    {
        $this->content = $content;
        $this->sidebar = $sidebar;
        $this->pageTitle = $pageTitle;
    }

    public function render()
    {
        ?>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo htmlspecialchars($this->pageTitle); ?></title>
            <link rel="stylesheet" href="assets/css/admin.css">
        </head>
        <body>
            <header><?php echo htmlspecialchars($this->pageTitle); ?></header>
            <div class="container">
                <div class="sidebar">
                    <?php $this->sidebar->render(); ?>
                </div>
                <div class="main-content">
                    <div class="content-wrapper">
                        <?php $this->content->render(); ?>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
}
?>
