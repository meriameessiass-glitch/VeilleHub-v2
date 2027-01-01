<?php
require __DIR__."/database.php";
class Sujet{
    public function __construct(
        private readonly ?int  $id,
        private string $titre,
        private int $formateur_id,
        private string $categorie,
        private string $description , 
        private int $difficulte, 
        private string $date_creation)
        {}
    public function getCategorie(){
        return match($this->categorie){
            "front"=>"frentend",
            "back"=>"backend",
            "bdd"=>"Base de données",
            "outils"=>"Outils",
            "soft_skills"=>"soft skills",
        };
    }
    public function getDifficulte(){
        return match($this->difficulte){
            1=>"Facile",
            2=>"Moyen",
            3=>"Difficile",

        };
    }
     public function valider():array{
        $error=[];
        if($this->titre===''){
             $error[]="le titre est obligatoire ";
        }
        if($this->description===''){
            $error[]="la description est obligatoir ";
        }
        return $error;
     }
     public function getId(){
        return $this->id;
     }
     public function getTitre(){
        return $this->titre;
     }
     public function getDescription(){
        return $this->description;
     }
     public function getDateCreation(){
        return $this->date_creation;
     }
     public  function  getFormateurId(){
        return $this->formateur_id;
     }





}
?>