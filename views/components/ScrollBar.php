<?php
require_once __DIR__ . '/../../config/BaseView.php';

class ScrollBar extends BaseView {
    private array $options; // array of ['id'=>..., 'label'=>..., 'selected'=>bool]
    private string $name;
    private int $height; // in px
    private bool $multiple;

    public function __construct(array $options = [], string $name = 'select', int $height = 150, bool $multiple = false){
        $this->options = $options;
        $this->name = $name;
        $this->height = $height;
        $this->multiple = $multiple;
    }

    public function render() {
        $multipleAttr = $this->multiple ? 'multiple' : '';
        $size = $this->multiple ? count($this->options) : 1;
        echo "<select name='" . htmlspecialchars($this->name) . ($this->multiple ? '[]' : '') . "' 
                     style='height:{$this->height}px; overflow-y:scroll;' 
                     size='$size' $multipleAttr class='form-control'>";
        foreach($this->options as $option){
            $selected = !empty($option['selected']) ? 'selected' : '';
            echo "<option value='" . htmlspecialchars($option['id']) . "' $selected>" 
                 . htmlspecialchars($option['label']) . "</option>";
        }
        echo "</select>";
    }
}
?>
