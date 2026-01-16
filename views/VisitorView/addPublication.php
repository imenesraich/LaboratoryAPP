<?php
require_once __DIR__ . '/../layouts/UserLayout.php';

class PublicPublicationView extends BaseView
{
    private $pub;

    public function __construct($pub)
    {
        $this->pub = $pub;
    }

    public function render()
    {
        $pub = $this->pub;

        $inner = new class($pub) extends BaseView {
            private $pub;
            public function __construct($pub)
            {
                $this->pub = $pub;
            }

            public function render()
            {
                

                echo '<h2>' . htmlspecialchars($this->pub['title'] ?? 'Publication') . '</h2>';
                echo '<p><strong>Date:</strong> ' . htmlspecialchars($this->pub['publication_date'] ?? '') . '</p>';
                echo '<p><strong>Auteurs:</strong> ' . htmlspecialchars($this->pub['authors'] ?? '') . '</p>';
                echo '<p><strong>Équipe:</strong> ' . htmlspecialchars($this->pub['team_name'] ?? '') . '</p>';
                echo '<p><strong>Type:</strong> ' . htmlspecialchars($this->pub['type_name'] ?? '') . '</p>';
                echo '<p>' . nl2br(htmlspecialchars($this->pub['abstract'] ?? '')) . '</p>';

                if (!empty($this->pub['file_path'])) {
                    echo '<p><a href="' . htmlspecialchars($this->pub['file_path']) . '" target="_blank">
                        Télécharger la publication
                    </a></p>';
                }
            }
        };

        $layout = new UserLayout(
            htmlspecialchars($pub['title'] ?? 'Publication'),
            $inner
        );
        $layout->render();
    }
}
?>
