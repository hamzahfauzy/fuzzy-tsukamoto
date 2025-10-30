<?php

namespace Be;

use Libs\Traits\CrudTrait;

class VariableController {
    
    use CrudTrait;
    private $tableName = 'variables';

    private function beforeStore()
    {
        $_POST['low_value'] = json_encode($_POST['low_value']);
        $_POST['middle_value'] = json_encode($_POST['middle_value']);
        $_POST['high_value'] = json_encode($_POST['high_value']);
    }
    
    private function beforeUpdate()
    {
        $_POST['low_value'] = json_encode($_POST['low_value']);
        $_POST['middle_value'] = json_encode($_POST['middle_value']);
        $_POST['high_value'] = json_encode($_POST['high_value']);
    }

}