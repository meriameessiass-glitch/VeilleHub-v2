<?php
require __DIR__."/user.php";
class Formateur extends User {
    public function __construct(int $id,string $nom,string $email){
    parent::  __construct($id,$nom,$email);
    }
    public function Role(){
        return "Formateur";
    }
}
// $id=1;
// $nom="test";
// $email="dddd";
// $fl=new Formateur($id,$nom,$email);
// var_dump($fl->getNam());
?>