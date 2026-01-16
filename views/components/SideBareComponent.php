<?php
require_once __DIR__ . '/../../config/BaseView.php';

class SideBarComponent extends BaseView {
    private array $links;
    private ?string $title;

    public function __construct(array $links = [], ?string $title = null) {
        $this->links = $links;
        $this->title = $title;
    }

    public function render() {
        if ($this->title) {
            echo "<h2>" . htmlspecialchars($this->title) . "</h2>";
        }

        if (!empty($this->links)) {
            echo "<ul class='sidebar-links'>";
            foreach ($this->links as $name => $url) {
                echo "<li><a href='" . htmlspecialchars($url) . "'>" . htmlspecialchars($name) . "</a></li>";
            }
            echo "</ul>";
        }
    }
}
?>
