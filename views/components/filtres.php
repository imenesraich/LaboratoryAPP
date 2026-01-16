<?php

class Filters extends BaseView {
    private array $config;           
    private array $currentFilters;      
     private array $hiddenParams;     
    private string $targetAction;

    public function __construct(
        array $config = [],
        array $currentFilters = [],
        array $hiddenParams = [],
        string $targetAction = ''
    ) {
        $this->config = $config;
        $this->currentFilters = $currentFilters;
        $this->hiddenParams = $hiddenParams;
        $this->targetAction = $targetAction;
    }

   private function renderSelect(array $fieldConfig): void {
    $name = $fieldConfig['name'];
    $label = $fieldConfig['label'];
    $options = $fieldConfig['options'] ?? [];
    $valueKey = $fieldConfig['valueKey'] ?? null;
    $labelKey = $fieldConfig['labelKey'] ?? null;

    echo "<label style='min-width: 80px;'>$label:</label>";
    echo "<select name='$name' style='padding: 5px; margin-right: 10px;'>";
    echo "<option value=''>Tous</option>";

    $selectedValue = $this->currentFilters[$name] ?? '';

    foreach ($options as $option) {
        if (is_array($option)) {
            $value = $valueKey && isset($option[$valueKey]) ? $option[$valueKey] : '';
            $labelText = $labelKey && isset($option[$labelKey]) ? $option[$labelKey] : $value;
        } else { // simple array of strings
            $value = $option;
            $labelText = $option;
        }

        $selected = ($value == $selectedValue) ? 'selected' : '';
        echo "<option value='" . htmlspecialchars($value) . "' $selected>" . htmlspecialchars($labelText) . "</option>";
    }

    echo "</select>";
}


    private function renderText(array $fieldConfig): void {
        $name = $fieldConfig['name'];
        $label = $fieldConfig['label'];
        $value = htmlspecialchars($this->currentFilters[$name] ?? '');
        $placeholder = $fieldConfig['placeholder'] ?? '';
        
        echo "<label style='min-width: 80px;'>$label:</label>";
        echo "<input type='text' name='$name' placeholder='$placeholder' value='$value' style='padding: 5px; min-width: 150px;'>";
    }

    public function render(string $action = ''): void {
        $action = $action ?: $this->targetAction;
        
        echo "<form method='GET' action='index.php' style='margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px; display: flex; flex-wrap: wrap; gap: 15px; align-items: end;'>";
        echo "<input type='hidden' name='action' value='$action'>";
        foreach ($this->hiddenParams as $key => $value) {
            echo "<input type='hidden' name='$key' value='" . htmlspecialchars($value) . "'>";
        }

        
        foreach ($this->config as $field) {
            if ($field['type'] === 'select') {
                $this->renderSelect($field);
            } elseif ($field['type'] === 'text') {
                $this->renderText($field);
            }
        }

        echo "<button type='submit' style='padding: 8px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;'>Filtrer</button>";
        echo "<a href='index.php?action=$action' '>↻</a>";
        echo "</form>";
    }
}
