<?php
require_once __DIR__ . '/../components/forms.php';
require_once __DIR__ . '/../components/buttons.php';

class AddEquipmentView extends BaseView
{
    private array $types;

    public function __construct(array $types)
    {
        $this->types = $types;
    }

    public function render()
    {
        $fields = [
            [
                'type' => 'text',
                'name' => 'name',
                'label' => 'Equipment Name',
                'required' => true
            ],
            [
                'type' => 'select',
                'name' => 'type_id',
                'label' => 'Equipment Type',
                'options' => $this->types,
                'valueKey' => 'id',
                'labelKey' => 'name',
                'required' => true
            ],
    
        ];

        $form = new Form(
            'index.php?action=storeEquipment',
            $fields,
            'Add Equipment'
        );

        $form->render();
    }
}
