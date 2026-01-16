<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';

class ViewPublication extends BaseView
{
    private $pub;
    private $isAdmin;

    public function __construct($pub, $isAdmin = false)
    {
        $this->pub = $pub;
        $this->isAdmin = $isAdmin;
    }

    public function render()
    {
        $pub = $this->pub;
        $isAdmin = $this->isAdmin;

        $inner = new class ($pub, $isAdmin) extends BaseView {
            private $pub;
            private $isAdmin;
            public function __construct($pub, $isAdmin)
            {
                $this->pub = $pub;
                $this->isAdmin = $isAdmin;
            }

            public function render()
            {
                echo '<h2>' . htmlspecialchars($this->pub['title'] ?? 'Publication') . '</h2>';
                echo '<p><strong>Date:</strong> ' . htmlspecialchars($this->pub['publication_date'] ?? '') . '</p>';
                echo '<p><strong>Status:</strong> ' . htmlspecialchars($this->pub['status'] ?? '') . '</p>';
                echo '<p><strong>Authors:</strong> ' . htmlspecialchars($this->pub['authors'] ?? '') . '</p>';
                echo '<p><strong>Team:</strong> ' . htmlspecialchars($this->pub['team_name'] ?? '') . '</p>';
                echo '<p><strong>Type:</strong> ' . htmlspecialchars($this->pub['type_name'] ?? '') . '</p>';
                echo '<p>' . nl2br(htmlspecialchars($this->pub['abstract'] ?? '')) . '</p>';

                // Show result message
                if (isset($_GET['result'])) {
                    $r = $_GET['result'];
                    if ($r === 'ok') {
                        echo '<p style="color:green">Operation successful</p>';
                    } else {
                        echo '<p style="color:red">Operation failed</p>';
                    }
                }

                // Only show admin controls
                if ($this->isAdmin) {
                    echo '<form method="post" action="index.php?action=updatePublicationStatus">';
                    echo '<input type="hidden" name="id" value="' . htmlspecialchars($this->pub['id']) . '">';
                    echo '<label for="status">Change status:</label> ';
                    echo '<select name="status" id="status">';
                    $current = htmlspecialchars($this->pub['status'] ?? 'pending');
                    $options = ['pending', 'approved', 'rejected'];
                    foreach ($options as $opt) {
                        $sel = ($opt === $current) ? ' selected' : '';
                        echo '<option value="' . htmlspecialchars($opt) . '"' . $sel . '>' . htmlspecialchars(ucfirst($opt)) . '</option>';
                    }
                    echo '</select> ';
                    echo '<button type="submit">Update</button>';
                    echo '</form>';

                    echo '<p>';
                    if (($this->pub['status'] ?? '') !== 'approved') {
                        echo '<a href="index.php?action=validatePublication&id=' . urlencode($this->pub['id']) . '">Validate</a> | ';
                    }
                    echo '<a href="index.php?action=refusePublication&id=' . urlencode($this->pub['id']) . '">Refuse</a> | ';
                    echo '<a href="index.php?action=deletePublication&id=' . urlencode($this->pub['id']) . '">Delete</a>';
                    echo '</p>';
                }
                if (!empty($this->pub['file_path'])) {
                    echo '<a href="' . htmlspecialchars($this->pub['file_path']) . '" target="_blank">
                        Télécharger la publication
                    </a>';
                }

            }
        };
        $layout = new AdminLayout($inner, new SideBare(), null, 'Publication');
        $layout->render();
    }
}
?>