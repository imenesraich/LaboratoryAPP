<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/buttons.php';

class EditUser extends BaseView {

    private $user;

    public function __construct($user = []) {
        $this->user = $user;
    }

    public function render() {
        // Build inner content as a small BaseView to avoid recursive rendering
        $inner = new class($this->user) extends BaseView {
            private $user;

            public function __construct($user) {
                $this->user = $user;
            }

            public function render() {
                echo "<div class='edit-user'>";
                echo "<h2>Edit User</h2>";

                if (empty($this->user)) {
                    echo "<p>User not found</p>";
                    echo "</div>";
                    return;
                }

                echo "<form action='index.php?action=editUser' method='post'>";
                
                echo "<label for='username'>Username:</label>";
                echo "<input type='text' id='username' name='username' value='" . htmlspecialchars($this->user['username'] ?? '') . "' required><br><br>";
                
                echo "<label for='full_name'>Full Name:</label>";
                echo "<input type='text' id='full_name' name='full_name' value='" . htmlspecialchars($this->user['full_name'] ?? '') . "' required><br><br>";
                
                echo "<label for='email'>Email:</label>";
                echo "<input type='email' id='email' name='email' value='" . htmlspecialchars($this->user['email'] ?? '') . "' required><br><br>";
                
                echo "<label for='password'>Password:</label>";
                echo "<input type='password' id='password' name='password' value='" . htmlspecialchars($this->user['password'] ?? '') . "' required><br><br>";
                
                echo "<button type='submit'>Update User</button>";
                echo "</form>";
                echo "</div>";
            }
        };

        // Render layout with the inner content view
        $layout = new AdminLayout(
            $inner,
            new SideBare(),
            new Buttons([['label' => 'back', 'type' => 'button', 'onClick' => "window.location.href='index.php?action=dashboard'"]]),
            "Edit User"
        );
        $layout->render();
    }
}
