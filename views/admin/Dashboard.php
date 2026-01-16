<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/buttons.php';

class Dashboard extends BaseView
{
    private array $users;           
    private array $roles;           
    private array $specialites;    
    private array $statuts;        
    private array $filters;         

    public function __construct(array $users, array $roles = [], array $specialites = [], array $statuts = [], array $filters = [])
    {
        $this->users = $users;
        $this->roles = $roles;
        $this->specialites = $specialites;
        $this->statuts = $statuts;
        $this->filters = $filters;
    }
  private function renderSelect(
    string $name,
    string $label,
    array $options,
    ?string $valueKey = null,
    ?string $labelKey = null
): void {
    echo "<label>$label: </label>";
    echo "<select name='$name'>";
    echo "<option value=''>-- Tous --</option>";

    $selectedValue = $this->filters[$name] ?? '';

    foreach ($options as $option) {
       
        if (is_array($option)) {
            $value = $valueKey ? $option[$valueKey] : '';
            $labelText = $labelKey ? $option[$labelKey] : $value;
        } else { 
            $value = $option;
            $labelText = $option;
        }
    
        $selected = ($value == $selectedValue) ? 'selected' : '';

        echo "<option value='" . htmlspecialchars($value) . "' $selected>";
        echo htmlspecialchars($labelText);
        echo "</option>";
    }

    echo "</select> ";
}


    private function renderFilters(): void
    {
        echo "<form method='GET' action='index.php' style='margin-bottom:20px'>";
        echo "<input type='hidden' name='action' value='dashboard'>";


        $this->renderSelect('role', 'Role', $this->roles,'name', 'name');
        $this->renderSelect('speciality', 'speciality', $this->specialites);
        $this->renderSelect('statue', 'statue', $this->statuts);

        $minPub = htmlspecialchars($this->filters['min_publications'] ?? '');
        echo "<input type='number' name='min_publications' placeholder='Min publications' value='$minPub'>";

        echo "<button type='submit'>Filtrer</button>";
        echo "</form>";
    }
    public function render()
    {
         $this->renderFilters();
        $tableLinks = [
            'Role' => 'index.php?action=editUserRolesForm&user_id={id}'
        ];


        $usersWithActions = [];
        foreach ($this->users as $u) {
            $actions = '';
            $actions .= "<a href='index.php?action=editUserForm&user_id=" . urlencode($u['id']) . "'>Edit</a> ";
            $actions .= "<a href='index.php?action=editUserRolesForm&user_id=" . urlencode($u['id']) . "'>Manage Roles</a> ";
            $actions .= "<a href='index.php?action=deleteUser&user_id=" . urlencode($u['id']) . "' style='color:red;' onclick=\"return confirm('Delete this user?');\">Delete</a>";
            $u['Actions'] = ['html' => $actions];
            $usersWithActions[] = $u;
        }

        $table = new table(
            ['id', 'Name', 'Email', 'Role', 'Specialité', 'statue', 'nombre de publication', 'Actions'],

            ['id', 'Name', 'Email', 'Role', 'speciality', 'statue', 'NombreDePublication', 'Actions'],
            $usersWithActions,
            $tableLinks
        );


        $buttonAddUser = new Buttons([['label' => 'Add User', 'type' => 'button', 'onClick' => "window.location.href='index.php?action=addUserForm'"]]);
        $buttonAddUser->render();
        $table->render();
       
    }

}

