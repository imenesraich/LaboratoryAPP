<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/filtres.php'; // Nouveau composant

class Publications extends BaseView
{
    private $publications;
    private $currentUserRole;
    private $filterOptions;

    public function __construct($publications, $currentUserRole, $filterOptions = [])
    {
        $this->publications = $publications;
        $this->currentUserRole = $currentUserRole;
        $this->filterOptions = $filterOptions;
    }

    public function render()
    {
        $inner = new class ($this->publications, $this->currentUserRole, $this->filterOptions) extends BaseView {
            private $publications;
            private $currentUserRole;
            private $filterOptions;

            public function __construct($publications, $currentUserRole, $filterOptions)
            {
                $this->publications = $publications;
                $this->currentUserRole = $currentUserRole;
                $this->filterOptions = $filterOptions;
            }

            public function render()
            {
                echo "<h2>Publications</h2>";


                if (isset($_GET['result'])) {
                    $r = $_GET['result'];
                    $color = $r === 'ok' ? 'green' : 'red';
                    echo "<p style='color: $color; padding: 10px; background: #f8f9fa; border-radius: 4px; margin: 10px 0;'>";
                    echo "</p>";
                }


                if (!empty($this->publications)) {
                    $filtersConfig = [
                        [
                            'type' => 'select',
                            'name' => 'year',
                            'label' => 'Année',
                            'options' => $this->filterOptions['years'] ?? []
                        ],
                        [
                            'type' => 'select',
                            'name' => 'author_id',
                            'label' => 'Auteur',
                            'options' => $this->filterOptions['authors'] ?? [],
                            'valueKey' => 'id',
                            'labelKey' => 'full_name'
                        ],
                        [
                            'type' => 'select',
                            'name' => 'type_id',
                            'label' => 'Type',
                            'options' => $this->filterOptions['types'] ?? [],
                            'valueKey' => 'id',
                            'labelKey' => 'name'
                        ],
                        [
                            'type' => 'text',
                            'name' => 'domain',
                            'label' => 'Domaine',
                            'placeholder' => 'ex: Genomics, IA, Chimie...'
                        ]
                    ];
                    (new Filters(
                        $filtersConfig,
                        $_GET,
                        ['result' => $_GET['result'] ?? '']
                    ))->render('publications');
                } else {
                    echo "<p>Aucune publication trouvée.</p>";
                }


                $rows = [];
                foreach ($this->publications as $p) {
                    $p['status'] = $p['status'] ?? 'pending';

                    // Actions
                    $actions = "<a href='index.php?action=viewPublication&id=" . urlencode($p['id']) . "' class='btn btn-sm btn-info'>Voir</a> ";

                    // Actions admin
                    if (in_array($this->currentUserRole, ['admin', 'superadmin'])) {
                        if ($p['status'] !== 'approved' && $p['status'] !== 'rejected') {
                            $actions .= "<a href='index.php?action=validatePublication&id=" . urlencode($p['id']) . "' class='btn btn-sm btn-success' onclick=\"return confirm('Valider ?')\">Valider</a> ";
                            $actions .= "<a href='index.php?action=refusePublication&id=" . urlencode($p['id']) . "' class='btn btn-sm btn-warning' onclick=\"return confirm('Refuser ?')\">Refuser</a> ";
                        }
                        $actions .= "<a href='index.php?action=deletePublication&id=" . urlencode($p['id']) . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Supprimer ?')\">Supprimer</a> ";
                        $actions .= "<a href='index.php?action=changePublicationStatus&id=" . urlencode($p['id']) . "' class='btn btn-sm btn-secondary'>Statut</a>";

                    }


                    $p['Actions'] = ['html' => $actions];
                    $rows[] = $p;
                }
                (new Buttons([
                    [
                        'label' => 'Add Publication',
                        'type' => 'button',
                        'onClick' => "window.location.href='index.php?action=addPublicationForm'"
                    ]
                ]))->render();
                (new Table(
                    ['ID', 'Titre', 'Auteurs', 'Équipe', 'Type', 'Date', 'Statut', 'Actions'],
                    ['id', 'title', 'authors', 'team_name', 'type_name', 'publication_date', 'status', 'Actions'],
                    $rows,
                    []
                ))->render();
            }
        };

        $inner->render();
    }
}
/* <?php if (!empty($pub['file_path'])): ?>
    <a href="<?= htmlspecialchars($pub['file_path']) ?>" target="_blank">
        📄 Télécharger la publication
    </a>
<?php endif; ?>*/

?>