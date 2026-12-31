<?php
require __DIR__."user.php";
class Apprenant extends User {
    private string $classe ;
    public function __construct(int $id,string $nom,string $email,string $classe){
        $this->classe=$classe;
    parent::  __construct($id,$nom,$email);
    }
    public function Role(){
        return 'Apprenant';
    }
    public function getClass(){
        return $this->classe;
    }
}
?>
