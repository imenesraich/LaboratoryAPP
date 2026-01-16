<?php
require_once __DIR__ . '/../layouts/UserLayout.php';
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../components/buttons.php';

class PublicProjectView extends BaseView
{
    private array $project;
    private array $members;
    private array $teams;
    private array $publications;

    public function __construct(array $project, array $members = [], array $teams = [], array $publications = [])
    {
        $this->project = $project;
        $this->members = $members;
        $this->teams = $teams;
        $this->publications = array_filter($publications, fn($pub) => ($pub['status'] ?? '') === 'approved');
    }

    public function render()
    {
        ?>
        <main class="container my-4">

            <section class="project-info mb-4">
                <h2><?= htmlspecialchars($this->project['title']) ?></h2>
                <p><?= htmlspecialchars($this->project['description']) ?></p>
                <p><strong>Category:</strong> <?= htmlspecialchars($this->project['category_name'] ?? 'Non classé') ?></p>
                <p><strong>Status:</strong> <?= htmlspecialchars($this->project['status'] ?? 'N/A') ?></p>
                <p><strong>Start Date:</strong> <?= htmlspecialchars($this->project['start_date'] ?? '-') ?></p>
                <p><strong>End Date:</strong> <?= htmlspecialchars($this->project['end_date'] ?? '-') ?></p>
            </section>

            <section class="project-members mb-4">
                <h3>Membres</h3>
                <?php
                if (!empty($this->members)) {
                    $memberRows = [];
                    foreach ($this->members as $m) {
                        $memberRows[] = [
                            'Name' => $m['Name'] ?? $m['full_name'],
                            'Role' => $m['role_in_project'] ?? '-',
                        ];
                    }
                    $memberTable = new Table(
                        ['Name', 'Role'],
                        ['Name', 'Role'],
                        $memberRows
                    );
                    $memberTable->render();
                } else {
                    echo "<p>Aucun membre pour ce projet.</p>";
                }
                ?>
            </section>

            <section class="project-teams mb-4">
                <h3>Teams</h3>
                <?php
                if (!empty($this->teams)) {
                    $teamRows = [];
                    foreach ($this->teams as $t) {
                        $teamRows[] = ['Team Name' => $t['name']];
                    }
                    $teamTable = new Table(
                        ['Team Name'],
                        ['Team Name'],
                        $teamRows
                    );
                    $teamTable->render();
                } else {
                    echo "<p>Aucune équipe assignée.</p>";
                }
                ?>
            </section>

            <section class="project-publications mb-4">
                <h3>Publications</h3>
                <?php
                if (!empty($this->publications)) {
                    $pubRows = [];
                    foreach ($this->publications as $pub) {
                        $pubRows[] = [
                            'Title' => $pub['title'],
                            'Authors' => $pub['authors'] ?? '-',
                            'Date' => $pub['publication_date'] ?? '-',
                            'Actions' => ['html' => "<a href='index.php?action=viewPublicationPublic&id={$pub['id']}' class='btn btn-sm btn-primary'>Voir plus</a>"]
                        ];
                    }
                    $pubTable = new Table(
                        ['Title', 'Authors', 'Date', 'Actions'],
                        ['Title', 'Authors', 'Date', 'Actions'],
                        $pubRows
                    );
                    $pubTable->render();
                } else {
                    echo "<p>Aucune publication approuvée pour ce projet.</p>";
                }
                ?>
            </section>

        </main>
        <?php
    }
}
?>
