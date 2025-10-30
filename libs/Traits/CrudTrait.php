<?php

namespace Libs\Traits;

use Libs\Database\DB;
use Libs\Web\Response;

trait CrudTrait {

    function store()
    {
        if(method_exists($this, 'beforeStore'))
        {
            $this->beforeStore();
        }

        DB::table($this->tableName)->insert($_POST);

        return Response::json([], 'insert data success');
    }
    
    function update()
    {
        $id = $_GET['id'];

        if(method_exists($this, 'beforeUpdate'))
        {
            $this->beforeUpdate();
        }
        
        DB::table($this->tableName)->where('id', $id)->update($_POST);

        return Response::json([], 'update data success');
    }
    
    function delete()
    {
        $id = $_GET['id'];
        DB::table($this->tableName)->where('id', $id)->delete();

        return Response::json([], 'delete data success');
    }

    function show()
    {
        $id = $_GET['id'];
        $user = DB::table($this->tableName)->where('id', $id)->first();

        return Response::json($user, 'data retrieved');
    }

}