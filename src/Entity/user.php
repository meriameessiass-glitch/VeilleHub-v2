<?php
class User{
    protected readonly int $id  ;
    protected string $nom  ;
    protected string $email;
    public function __construct(int $id,string $nom,string $email){
        $this->id=$id;
        $this->nom=$nom;
        $this->email=$email;
    }
    public function getNam(){
        return $this->nom ;
    }
    public function getEmail(){
        return $this->email;
    }
    public function getRole(){
        return 'user';
    }  
}
?>