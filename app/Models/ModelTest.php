<?php
namespace App\Models;
use \CodeIgniter\Model;

class ModelTest extends Model{
    public function getData(){
        $data=[
            ["username"=>"User1","password"=> "123"],
            ["username"=>"User2","password"=> "1234"]
        ];
        return $data;
    }
}
?>