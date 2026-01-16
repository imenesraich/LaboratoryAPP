<?php
require_once __DIR__ . '/../../config/BaseView.php';

class Buttons extends BaseView {

    private $buttons;

    public function __construct($buttons = []) {
        $this->buttons = $buttons;
    }

    public function render() {
        foreach ($this->buttons as $button) {
            $label = $button['label'] ?? 'Button';
            $type = $button['type'] ?? 'button';
            $onClick = $button['onClick'] ?? '';
            echo "<button type='" . htmlspecialchars($type) . "' onclick='" . htmlspecialchars($onClick) . "'>" . htmlspecialchars($label) . "</button> ";
        }
    }

}