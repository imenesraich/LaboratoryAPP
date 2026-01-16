<?php
require_once __DIR__ . '/../../config/BaseView.php';

class Table extends BaseView
{
    private $headers;
    private $keys;
    private $rows;
    private $links;
    private $title;

    public function __construct($headers = [], $keys = [], $rows = [], $links = [], $title = '')
    {
        $this->headers = $headers;
        $this->keys = $keys;
        $this->rows = $rows;
        $this->links = $links;
        $this->title = $title;
    }

    public function render()
    {
        if (empty($this->rows)) {
            if ($this->title) {
                echo "<h3>" . htmlspecialchars($this->title) . "</h3>";
                echo "<p style='color:#666;'>No data available.</p>";
            }
            return; // skip table entirely
        }

        if ($this->title) {
            echo "<h3>" . htmlspecialchars($this->title) . "</h3>";
        }

        echo "<table class='table'>";
        echo "<thead><tr>";
        foreach ($this->headers as $header) {
            echo "<th>" . htmlspecialchars($header) . "</th>";
        }
        echo "</tr></thead><tbody>";

        foreach ($this->rows as $row) {
            echo "<tr>";
            foreach ($this->keys as $key) {
                $raw = $row[$key] ?? '';
                $isRawHtml = false;

                if (is_array($raw) && isset($raw['html'])) {
                    $cellValue = $raw['html'];
                    $isRawHtml = true;
                } else {
                    if ($key === 'status' && !is_null($raw) && $raw !== '') {
                        $badgeClass = 'pending';
                        switch ($raw) {
                            case 'approved': case 'completed': case 'libre': case 'active': case 'approved_user':
                                $badgeClass = 'success'; break;
                            case 'rejected': case 'on-hold': case 'maintenance': case 'banned': case 'inactive':
                                $badgeClass = 'danger'; break;
                            case 'pending': case 'in-progress': case 'reserve':
                                $badgeClass = 'warning'; break;
                        }
                        $cellValue = '<span class="badge '.$badgeClass.'">' . htmlspecialchars((string)$raw) . '</span>';
                        $isRawHtml = true;
                    } elseif ($raw === null || $raw === '') {
                        $cellValue = '<em>-</em>';
                        $isRawHtml = true;
                    } else {
                        $cellValue = htmlspecialchars((string)$raw);
                    }
                }

             
                if (isset($this->links[$key])) {
                    $scalarRow = array_map(fn($v) => is_scalar($v) ? $v : '', $row);
                    $url = str_replace(
                        array_map(fn($k) => '{'.$k.'}', array_keys($scalarRow)),
                        array_values($scalarRow),
                        $this->links[$key]
                    );
                    $cellValue = "<a href='$url'>{$cellValue}</a>";
                }

                echo "<td>$cellValue</td>";
            }
            echo "</tr>";
        }

        echo "</tbody></table>";
    }
}
?>
