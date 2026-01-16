<?php
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/Table.php';
require_once __DIR__ . '/../components/SideBare.php';


class PublicationsTypes extends BaseView
{
    private $publicationsType;
    private $currentUserRole;

    public function __construct($publications, $currentUserRole)
    {
        $this->publicationsType = $publications;
        $this->currentUserRole = $currentUserRole;
    }

    public function render()
    {
        $inner = new class ($this->publicationsType, $this->currentUserRole) extends BaseView {
            private $publicationsType;
            private $currentUserRole;

            public function __construct($publications, $currentUserRole)
            {
                $this->publicationsType = $publications;
                $this->currentUserRole = $currentUserRole;
            }

            public function render()
            {
                echo "<h2>Publication Types</h2>";

                $rows = [];
                foreach ($this->publicationsType as $p) {
                    $p['status'] = $p['status'] ?? 'pending';

                    $actions = '';
                  //  if (in_array($this->currentUserRole, ['admin', 'superadmin'])) {
                        if ($p['status'] === 'pending') {
                            $actions .= "<a href='index.php?action=approvePublicationType&id={$p['id']}' class='btn success' onclick=\"return confirm('Approve this type?')\">Approve</a> ";
                            $actions .= "<a href='index.php?action=refusePublicationType&id={$p['id']}' class='btn danger' onclick=\"return confirm('Refuse this type?')\">Refuse</a> ";
                        }
                        $actions .= "<a href='index.php?action=deletePublicationType&id={$p['id']}' class='btn danger' onclick=\"return confirm('Delete this type?')\">Delete</a>";
                 //   }

                    $p['Submitted By'] = ['html' => htmlspecialchars($p['submitter_name'] ?? '-')];
                    $p['Actions'] = ['html' => $actions];
                    $rows[] = $p;
                }

                (new Table(
                    ['ID', 'Name', 'Status', 'Submitted By', 'Actions'],
                    ['id', 'name', 'status', 'Submitted By', 'Actions'],
                    $rows
                ))->render();


            
            }
        };

        $layout = new AdminLayout($inner, new SideBare(), null, 'Publication Types');
        $layout->render();
    }
}
?>