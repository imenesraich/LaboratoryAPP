<?php
require_once __DIR__ . '/../components/forms.php';
require_once __DIR__ . '/../layouts/MainLayout.php';

class LoginView extends BaseView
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
        $fields = [
            [
                'type' => 'text',
                'name' => 'username',
                'label' => "Nom d'utilisateur",
                'placeholder' => "Entrez votre nom d'utilisateur",
                'required' => true
            ],
            [
                'type' => 'password',
                'name' => 'password',
                'label' => "Mot de passe",
                'placeholder' => "Entrez votre mot de passe",
                'required' => true
            ]
        ];

        $form = new Form("index.php?action=login", $fields, "Connexion");

        ?>
        <div class="login-container">
            <h2>Connexion</h2>
            <p>Connectez-vous pour accéder à votre compte</p>

            <?php if ($this->error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($this->error) ?></div>
            <?php endif; ?>

            <?php if ($this->success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($this->success) ?></div>
            <?php endif; ?>

            <?php $form->render(); ?>

            <p>Pas encore de compte ? 
                <a href="index.php?action=register">Créer un compte</a>
            </p>
        </div>
        <?php
    }
}
?>
