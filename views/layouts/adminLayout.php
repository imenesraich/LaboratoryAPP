<?php
require_once __DIR__ . '/../../config/BaseView.php';


class AdminLayout extends BaseView
{
    private $content;
    private $sidebar;
    private $headerTitle;
    private $button;

    public function __construct(BaseView $content, BaseView $sidebar, ?BaseView $button = null, $headerTitle = "Admin Panel")
    {
        $this->content = $content;
        $this->sidebar = $sidebar;
        $this->headerTitle = $headerTitle;
        $this->button = $button;
    }

    public function render()
    {
        ?>
        <html>

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo htmlspecialchars($this->headerTitle); ?></title>
            <link rel="stylesheet" href="assets/css/admin.css">
        </head>

        <body>
            <header><?php echo htmlspecialchars($this->headerTitle); ?></header>
            <div class="container">
                <div class="sidebar">
                    <?php $this->sidebar->render(); ?>
                </div>
                <div class="main-content">
                    <div class="button-bar">
                        <?php if ($this->button) {
                            $this->button->render();
                        } ?>
                    </div>
                    <?php $this->content->render(); ?>
                </div>
            </div>
        </body>

        </html>
        <?php
    }
}
?>