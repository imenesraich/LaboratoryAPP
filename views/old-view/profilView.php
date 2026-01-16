<?php
require_once __DIR__ . '/../components/forms.php';
require_once __DIR__ . '/../../config/BaseView.php';

class ProfileView extends BaseView
{
    private array $user;
    private ?string $success;

    public function __construct(array $user, ?string $success = null)
    {
        $this->user = $user;
        $this->success = $success;
    }

    public function render()
    {
        if ($this->success) {
            echo "<p style='color:green'>{$this->success}</p>";
        }

        echo "<h2>Profil</h2>";

        // Show profile photo if exists
        if (!empty($this->user['photo'])) {
            echo "<div class='profile-photo'>
                    <img src='assets/images/{$this->user['photo']}' 
                         alt='Photo de profil' 
                         style='width:100px;height:100px;object-fit:cover;'>
                  </div>";
        }

        $form = new Form(
            "",
            [
                ['type' => 'text', 'name' => 'full_name', 'value' => $this->user['full_name'], 'required' => true],
                ['type' => 'text', 'name' => 'username', 'value' => $this->user['username'], 'required' => true],
                ['type' => 'email', 'name' => 'email', 'value' => $this->user['email'], 'required' => true],
                ['type' => 'text', 'name' => 'domain_research', 'value' => $this->user['domain_research'] ?? '', 'placeholder' => 'Domaine de recherche'],
                ['type' => 'text', 'name' => 'grade', 'value' => $this->user['grade'] ?? '', 'placeholder' => 'Grade'],
                ['type' => 'text', 'name' => 'speciality', 'value' => $this->user['speciality'] ?? '', 'placeholder' => 'Spécialité'],
                ['type' => 'text', 'name' => 'status', 'value' => $this->user['status'] ?? '', 'readonly' => true],
                ['type' => 'file', 'name' => 'photo', 'label' => 'Changer la photo de profil']
            ],
            "Mettre à jour"
        );

        $form->render();
    }
}
