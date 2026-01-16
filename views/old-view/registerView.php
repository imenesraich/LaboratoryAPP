<?php
require_once __DIR__ . '/../components/forms.php';
require_once __DIR__ . '/../layouts/MainLayout.php';

class RegisterView extends BaseView
{
    private ?string $error;
    private ?string $success;

    public function __construct(?string $error = null, ?string $success = null)
    {
        $this->error = $error;
        $this->success = $success;
    }

    public function render()
    {
        
        $form = new Form(
            "index.php?action=Userdashboard",
            [
                ['type' => 'text', 'name' => 'username', 'placeholder' => "Nom d'utilisateur", 'required' => true],
                ['type' => 'text', 'name' => 'full_name', 'placeholder' => "Nom complet", 'required' => true],
                ['type' => 'email', 'name' => 'email', 'placeholder' => "Email", 'required' => true],
                ['type' => 'password', 'name' => 'password', 'placeholder' => "Mot de passe", 'required' => true],
            ],
            "Créer un compte"
        );
        ?>
        <div class="register-container">
            <h2>Inscription</h2>
            <p>Créez votre compte pour accéder à la plateforme</p>

            <?php if ($this->error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($this->error) ?></div>
            <?php endif; ?>

            <?php if ($this->success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($this->success) ?></div>
            <?php endif; ?>

            <?php $form->render(); ?>

            <p>Déjà un compte ? 
                <a href="index.php?action=login">Connexion</a>
            </p>
        </div>
        <?php
    }
}
?>
