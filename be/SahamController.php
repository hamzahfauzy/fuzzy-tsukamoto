<?php

namespace Be;

use Libs\Database\DB;
use Libs\Traits\CrudTrait;

class SahamController {
    
    use CrudTrait;
    private $tableName = 'saham';

    private function beforeStore()
    {
        $rules = DB::table('rules')->get();
        $rulesOk = [];
        foreach($rules as $rule)
        {
            $values = array_values(json_decode($rule['rule_content'], 1));
            $values[] = $rule['result'];
            $rulesOk[] = $values;
        }

        $result = hitungFuzzyTsukamoto($_POST['stock_values'][1], $_POST['stock_values'][2], $_POST['stock_values'][3], $rulesOk);

        $_POST['stock_values'] = json_encode($_POST['stock_values']);

        $_POST['result'] = $result['nilai'];
        $_POST['category'] = $result['kategori'];
    }
    
    private function beforeUpdate()
    {
        $rules = DB::table('rules')->get();
        $rulesOk = [];
        foreach($rules as $rule)
        {
            $values = array_values(json_decode($rule['rule_content'], 1));
            $values[] = $rule['result'];
            $rulesOk[] = $values;
        }

        $result = hitungFuzzyTsukamoto($_POST['stock_values'][1], $_POST['stock_values'][2], $_POST['stock_values'][3], $rulesOk);

        $_POST['stock_values'] = json_encode($_POST['stock_values']);

        $_POST['result'] = $result['nilai'];
        $_POST['category'] = $result['kategori'];
    }

}