<?php
require_once __DIR__ . '/../../config/BaseView.php';

class Form extends BaseView
{
    private string $action;
    private array $fields;
    private string $submitLabel;
    private string $method;
    private string $enctype;

    public function __construct(
        string $action,
        array $fields,
        string $submitLabel = "Valider",
        string $method = "POST",
        string $enctype = "multipart/form-data"
    ) {
        $this->action = $action;
        $this->fields = $fields;
        $this->submitLabel = $submitLabel;
        $this->method = $method;
        $this->enctype = $enctype;
    }

    public function render()
    {
        echo "<form method='{$this->method}' action='{$this->action}' enctype='{$this->enctype}'>";

        foreach ($this->fields as $field) {
            $type = $field['type'] ?? 'text';
            $name = $field['name'] ?? '';
            $value = $field['value'] ?? '';
            $placeholder = $field['placeholder'] ?? '';
            $readonly = isset($field['readonly']) && $field['readonly'] ? 'readonly' : '';
            $required = isset($field['required']) && $field['required'] ? 'required' : '';
            $label = $field['label'] ?? '';

            if ($label) {
                echo "<label for='{$name}'>{$label}</label>";
            }
            if ($type === 'select') {
                echo "<select name='{$name}' {$required}>";
                echo "<option value=''>-- Select --</option>";
                foreach ($field['options'] as $opt) {
                    $id = $opt['id'];
                    $nameOpt = htmlspecialchars($opt['name']);
                    $selected = ($value == $id) ? 'selected' : '';
                    echo "<option value='{$id}' {$selected}>{$nameOpt}</option>";
                }
                echo "</select>";
            } elseif
            ($type === 'textarea') {
                echo "<textarea name='{$name}' placeholder='{$placeholder}' {$readonly} {$required}>{$value}</textarea>";
            } else {
                echo "<input 
                        type='{$type}' 
                        name='{$name}' 
                        value='{$value}' 
                        placeholder='{$placeholder}' 
                        {$readonly} 
                        {$required}>";
            }
        }

        echo "<button type='submit'>{$this->submitLabel}</button>";
        echo "</form>";
    }
}
?>