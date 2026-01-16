<?php
require_once __DIR__ . '/../components/forms.php';
require_once __DIR__ . '/../layouts/AdminLayout.php';
require_once __DIR__ . '/../components/SideBare.php';

class AddUser extends BaseView {
    public function render() {
        $form = new form('index.php?action=addUser', [
            ['type'=>'text','name'=>'username','placeholder'=>'Username'],
            ['type'=>'text','name'=>'full_name','placeholder'=>'Full Name'],
            ['type'=>'email','name'=>'email','placeholder'=>'Email'],
            ['type'=>'password','name'=>'password','placeholder'=>'Password']
        ]);
        $button= new Buttons([['label' => 'back', 'type' => 'submit', 'onClick' => "window.location.href='index.php?action=dashboard'"]]);
        $layout = new AdminLayout($form,sidebar: new SideBare(),button:$button);
        $layout->render();
    }
}
