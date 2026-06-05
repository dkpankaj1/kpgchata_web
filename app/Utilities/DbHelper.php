<?php

namespace App\Utilities;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class DbHelper
{
    // create table
    public static function createTable($table_name, $fields = [])
    {
        // laravel check if table is not already exists
        if (!Schema::hasTable($table_name)) {
            Schema::create($table_name, function (Blueprint $table) use ($fields, $table_name) {
                $table->increments('id');
                if (count($fields) > 0) {
                    foreach ($fields as $field) {
                        $table->{$field['type']}($field['name']);
                    }
                }
                $table->timestamps();
            });

            return true;
        }
        return false;
    }

    // remove table
    public function removeTable($table_name)
    {
        Schema::dropIfExists($table_name);
        return true;
    }

    // operate
    public function operate()
    {
        // set dynamic table name according to your requirements
        $table_name = 'products';
        // set your dynamic fields (you can fetch this data from database this is just an example)
        $fields = [
            ['name' => 'field_1', 'type' => 'string'],
            ['name' => 'field_2', 'type' => 'text'],
            ['name' => 'field_3', 'type' => 'integer'],
            ['name' => 'field_4', 'type' => 'longText']
        ];

        if($this->createTable($table_name, $fields)){
            echo "table create success";
        }else{
            echo "table exists in database";
        }
    }
}
