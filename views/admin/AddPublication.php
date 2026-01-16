<?php
require_once __DIR__ . '/../layouts/DashboardLayout.php';
require_once __DIR__ . '/../components/ScrollBar.php';
require_once __DIR__ . '/../components/buttons.php';
require_once __DIR__ . '/../components/forms.php';

class AddPublicationView extends BaseView
{
    private $types;
    private $users;

    public function __construct($types, $users)
    {
        $this->types = $types;
        $this->users = $users;
    }

    public function render()
    {
        echo "<h2>Nouvelle Publication</h2>";

        $fields = [
            [
                'type' => 'text',
                'name' => 'title',
                'label' => 'Titre',
                'required' => true
            ],
            [
                'type' => 'textarea',
                'name' => 'abstract',
                'label' => 'Résumé'
            ],
            [
                'type' => 'select',
                'name' => 'type_id',
                'label' => 'Type',
                'options' => array_map(fn($t) => [
                    'id' => $t['id'],
                    'name' => $t['name']
                ], $this->types),
                'required' => true
            ],
            [
                'type' => 'file',
                'name' => 'publication_file',
                'label' => 'Fichier PDF',
                'required' => true
            ]
        ];

        $form = new Form(
            "index.php?action=createPublication",
            $fields,
            "Créer la publication"
        );

        $form->render();

        // ---- Auteurs (hors Form car multi-select custom) ----
        echo "<h4>Auteurs</h4>";
        echo "<select name='authors[]' multiple form='publicationForm'>";
        foreach ($this->users as $u) {
            echo "<option value='{$u['id']}'>"
                .htmlspecialchars($u['full_name'] ?? 'User').
                "</option>";
        }
        echo "</select>";
    }
}

