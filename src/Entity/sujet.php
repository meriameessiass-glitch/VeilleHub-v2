<?php
require __DIR__."/database.php";
class Sujet{
    public function __construct(
        protected readonly ?int  $id,
        protected string $titre,
        protected int $formateur_id,
        protected string $categorie,
        protected string $description , 
        protected int $difficulte, 
        protected string $date_creation)
        {}



}
?>