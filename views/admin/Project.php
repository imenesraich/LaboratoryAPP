<?php
require_once __DIR__ . '/../components/table.php';
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';
require_once __DIR__ . '/../components/buttons.php';

class Project extends BaseView {
    private $projects;
    public function __construct($projects){
        $this->projects = $projects;
    }
    public function render(){
        $headers = ['ID','Title','Category','Status','Actions'];
        $keys = ['id','title','category_name','status','Actions'];

        $rows = [];
        foreach($this->projects as $p){
            $actions = "<a href='index.php?action=showProject&id=".urlencode($p['id'])."'>View</a> ";
            $actions .= "<a href='index.php?action=showProject&id=".urlencode($p['id'])."&edit=1'>Edit</a> ";
            $actions .= "<a href='index.php?action=deleteProject&id=".urlencode($p['id'])."' style='color:red;' onclick=\"return confirm('Delete this project?');\">Delete</a>";
            $p['Actions'] = ['html'=>$actions];
            $rows[] = $p;
        }

        $table = new Table($headers,$keys,$rows,[]);
        $button = new Buttons([['label'=>'Add Project','type'=>'button','onClick'=>"window.location.href='index.php?action=addProjectForm'"]]);
        $button->render();
                $table->render();

    }
}
