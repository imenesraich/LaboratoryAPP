<?php

class MenuNav {
    private array $menuItems;
    private string $currentUrl;

    public function __construct(array $menuItems, string $currentUrl = '') {
        $this->menuItems = $menuItems;
        $this->currentUrl = $currentUrl ?: $_SERVER['REQUEST_URI'];
    }

    private function buildTree(array $items, $parentId = null): array {
        $branch = [];
        foreach ($items as $item) {
            if (($item['parent_id'] ?? null) === $parentId) {
                $children = $this->buildTree($items, $item['id']);
                if ($children) {
                    $item['children'] = $children;
                }
                $branch[] = $item;
            }
        }
        return $branch;
    }

    private function renderItems(array $items): string {
        $html = '<ul class="nav-list">';
        foreach ($items as $item) {
            $isActive = $item['url'] === $this->currentUrl ? 'active' : '';
            $html .= "<li class='nav-item $isActive'>";
            $html .= "<a href='".htmlspecialchars($item['url'])."' class='nav-link'>$item[title]</a>";
            if (!empty($item['children'])) {
                $html .= $this->renderItems($item['children']);
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
        return $html;
    }

    public function render(): void {
        $tree = $this->buildTree($this->menuItems);
        echo '<nav class="main-navbar">';
        echo $this->renderItems($tree);
        echo '</nav>';
    }
}
