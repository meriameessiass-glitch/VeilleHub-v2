<?php
require_once __DIR__."/../config/database.php";
$pdo=(new Database())->connect();
$id=$_GET['id'];
$apprenant=$pdo->query("select *from apprenants where id=$id")->fetch();
var_dump($apprenant);
$erreur=[];
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
    var_dump(1);
    $Nom=$_POST['Nom']??'';
    $Email=$_POST['Email']??'';
    $classe=$_POST['classe']??'';
    $idm=$_POST['id'];
    if (!is_string($Nom) || trim($Nom) === '') {
        $erreur[] = 'Entrer un nom valide';
        var_dump(1);
    }
    if (!is_string($Email) || trim($Email) === '' || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $erreur[] = 'Entrer un email valide';
        var_dump(1);
    }
    if (!is_string($classe) || trim($classe) === '') {
        $erreur[] = 'Entrer une classe';
    }if(count($erreur)==0){
     try{
         $nv=$pdo->prepare("update apprenants set  Nom=:Nom,Email=:Email,classe=:classe where id=:id ");
         $nv->execute(["Nom"=>"$Nom","Email"=>"$Email","classe"=>"$classe","id"=>$idm]);
        header('Location: index.php?message=edit');
        exit;
     }catch(PDOException $e){
        $erreur[]='ce email est déjat existe. ';
     }

    }
 }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentation/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
 <?php if(count($erreur)!=0):?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
     <?php foreach($erreur as $err):?>
    <ul>
        <li> <?=htmlspecialchars($err)?></li>
    </ul>
     <?php endforeach;?>
</div>
 <?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="<?=htmlspecialchars($apprenant['id'])?>">

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="Nom" name="Nom" value="<?=htmlspecialchars($apprenant['Nom'])?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="Email" value="<?=htmlspecialchars($apprenant['Email']) ?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?=htmlspecialchars($apprenant['classe']) ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
