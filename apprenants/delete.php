 <?php
require_once __DIR__."/../config/database.php";
$pdo=(new Database())->connect();
 $id=$_POST['id'];
 $apprsup=$pdo->exec("DELETE from apprenants where id=$id");
 header("Location: index.php?message=sup")
 ?>