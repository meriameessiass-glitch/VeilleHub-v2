<?php
require_once __DIR__."/../config/database.php";
$pdo=(new Database())->connect();
$presentations=$pdo->query("select a.Nom, s.Titre, p.*from presentation as p inner join sujets as s on s.id=p.sujet_id inner join apprenants as a on a.id=p.apprenant_id ")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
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
<div class="page-head">
    <div>
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">La présentation a bien été enregistrée.</div>

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($presentations as $presentation):?>
            <tr>
                <td><?=htmlspecialchars($presentation['date_presentation'])?></td>
                <td><?=htmlspecialchars($presentation['Nom'])?></td>
                <td><?=htmlspecialchars($presentation['Titre'])?></td>
                <td><span class="badge badge-green"><?=htmlspecialchars($presentation['note'])?></span></td>
                <td><?=htmlspecialchars($presentation['feedback'])?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?=htmlspecialchars($presentation['id'])?>">Noter</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?=htmlspecialchars($presentation['id'])?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach ;?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
