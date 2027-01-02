<?php
class FormateurRepository{
    public function __construct(private PDO $pdo){}
    public function findAll():array{
        $lignes=$this->pdo->prepare("SELECT *from Formateurs ")->fetchAll();
        $formateurs=[];
        foreach($lignes as $lig){
            $formateurs[]=new Formateur($lig['id'],$lig['Nom'],$lig['Email']);
        }
        return $formateurs;
    }
}
?>