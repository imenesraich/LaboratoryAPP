<?php
require_once __DIR__ . '/../components/MenuNav.php';
require_once __DIR__ . '/../old-view/NavBare.php';

class UserLayout
{
    private string $title;
    private $view;
    private array $menuItems;

    public function __construct(string $title, $view, array $menuItems = [])
    {
        $this->title = $title;
        $this->view = $view;

        if (!empty($menuItems)) {
            $this->menuItems = $menuItems;
        } else {
            $menuView = new MenuView();
            $this->menuItems = [
                ['id' => 1, 'title' => 'Accueil', 'url' => 'index.php?action=homePage'],
                ['id' => 2, 'title' => 'Projets', 'url' => 'index.php?action=projectByCategory'],
                ['id' => 3, 'title' => 'Publications', 'url' => 'index.php?action=PublicPublications'],
                ['id' => 4, 'title' => 'Équipements', 'url' => 'index.php?action=publicEquipment'],
                ['id' => 6, 'title' => 'Laboratoir', 'url' => 'index.php?action=labInfo'],
                ['id' => 7, 'title' => 'Evenements', 'url' => 'index.php?action=publicEvents'],
                ['id' => 8, 'title' => 'Members', 'url' => 'index.php?action=publicUsers'],  
                ['id' => 9, 'title' => 'Contact', 'url' => 'index.php?action=contact'],
            ];
        }
    }

    public function render()
    {
        ?>
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($this->title) ?></title>

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="assets/css/user.css">
            <style>
                header {
                    background-color: #f8f9fa;
                    padding: 10px 20px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    flex-wrap: wrap;
                    border-bottom: 1px solid #dee2e6;
                }

                header .logo img {
                    height: 50px;
                }

                header .social-links a {
                    margin-left: 15px;
                    text-decoration: none;
                    color: #007BFF;
                }

                .login-btn {
                    padding: 6px 14px;
                    background-color: #007BFF;
                    color: white;
                    border-radius: 4px;
                    text-decoration: none;
                }

                footer {
                    background-color: #343a40;
                    color: white;
                    padding: 30px 20px;
                    margin-top: 50px;
                }

                footer a {
                    color: #ffc107;
                    text-decoration: none;
                }

                footer .footer-menu a {
                    margin-right: 15px;
                }
            </style>
        </head>

        <body>

            <header>
                <div class="d-flex align-items-center gap-3">
                    <div class="logo">
                        <img src="'assets/images/org.png'" alt="Logo Laboratoire">
                    </div>
                    <div class="social-links d-none d-md-flex">
                        <a href="https://www.university.edu" target="_blank">Université</a>
                        <a href="https://www.facebook.com/lab" target="_blank">Facebook</a>
                        <a href="https://www.twitter.com/lab" target="_blank">Twitter</a>
                        <a href="https://www.linkedin.com/lab" target="_blank">LinkedIn</a>
                    </div>
                </div>
                <div>
                    <a href="index.php?action=login" class="login-btn">Se connecter</a>
                </div>
            </header>

            <nav class="navbar navbar-expand-md navbar-light bg-light shadow-sm">
                <div class="container-fluid">
                    <a class="navbar-brand d-md-none" href="#">Menu</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarMenu">
                        <?php
                        $nav = new MenuNav($this->menuItems);
                        $nav->render();
                        ?>
                    </div>
                </div>
            </nav>


            <main class="container my-4">
                <?php $this->view->render(); ?>
            </main>


            <footer class="text-center text-md-start">
                <div class="container">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <img src="assets/images/logo.png" alt="Logo Université" height="60">
                            <p class="mt-2">Laboratoire de Recherche - Université</p>
                        </div>
                        <div class="col-md-4 mb-3 footer-menu">
                            <h5>Menu rapide</h5>
                            <a href="index.php?action=Userdashboard">Accueil</a>
                            <a href="index.php?action=projectByCategory">Projets</a>
                            <a href="index.php?action=PublicPublications">Publications</a>

                            <a href="index.php?action=contact">Contact</a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h5>Contact</h5>
                            <p>Email: lab@university.edu</p>
                            <p>Téléphone: +213 12 345 6789</p>
                            <p>Adresse: 123 Rue Université, Ville, Pays</p>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        &copy; <?= date('Y') ?> Laboratoire. Tous droits réservés.
                    </div>
                </div>
            </footer>


            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        </body>

        </html>
        <?php
    }
}
