<?php
require_once __DIR__ . '/../components/table.php';

class PublicPublications extends BaseView {
    private array $publications;

    public function __construct(array $publications) {
        $this->publications = $publications;
    }

    public function render() {
        echo "<h2>Publications accessibles au public</h2>";
        echo "<p>Consultez les publications disponibles publiquement.</p>";

        $rows = [];
        foreach ($this->publications as $p) {
            $actions = "<a href='index.php?action=viewPublicationPublic&id=" . urlencode($p['id']) . "' class='btn btn-sm btn-info'>Voir</a>";
            $p['Actions'] = ['html' => $actions];

            
            $rows[] = [
                'id' => $p['id'],
                'title' => $p['title'],
                'authors' => $p['authors'] ?? '',
                'team_name' => $p['team_name'] ?? '',
                'type_name' => $p['type_name'] ?? '',
                'publication_date' => $p['publication_date'] ?? '',
                'status' => $p['visibility'] ?? 'public',
                'Actions' => $p['Actions']
            ];
        }

        (new Table(
            ['ID', 'Titre', 'Auteurs', 'Équipe', 'Type', 'Date', 'visibility ', 'Actions'],
            ['id', 'title', 'authors', 'team_name', 'type_name', 'publication_date', 'visibility ', 'Actions'],
            $rows,
            []
        ))->render();
    }
}
?>
