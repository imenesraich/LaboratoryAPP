<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/buttons.php';

class AddTeam extends BaseView {

    public function render() {
        // Build inner content as a small BaseView to avoid recursive rendering
        $inner = new class extends BaseView {
            public function render() {
                echo "<div class='add-team'>";
                echo "<h2>Add New Team</h2>";
                
                echo "<form action='index.php?action=addTeam' method='post'>";
                
                echo "<label for='name'>Team Name:</label>";
                echo "<input type='text' id='name' name='name' required><br><br>";
                
                echo "<label for='description'>Description:</label>";
                echo "<textarea id='description' name='description' rows='5' required></textarea><br><br>";
                
                echo "<button type='submit'>Create Team</button>";
                echo "<a href='index.php?action=team'><button type='button'>Cancel</button></a>";
                echo "</form>";
                echo "</div>";
            }
        };

        // Render layout with the inner content view
        $layout = new AdminLayout(
            $inner,
            new SideBare(),
            new Buttons([['label' => 'back', 'type' => 'button', 'onClick' => "window.location.href='index.php?action=team'"]]),
            "Add New Team"
        );
        $layout->render();
    }
}
