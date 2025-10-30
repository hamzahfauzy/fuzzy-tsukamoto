<?php

namespace Be;

use Libs\Traits\CrudTrait;

class RuleController {
    
    use CrudTrait;
    private $tableName = 'rules';

    private function beforeStore()
    {
        $_POST['rule_content'] = json_encode($_POST['rule_content']);
    }
    
    private function beforeUpdate()
    {
        $_POST['rule_content'] = json_encode($_POST['rule_content']);
    }

}