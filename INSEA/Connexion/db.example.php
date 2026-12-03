<?php
// Copier ce fichier en db.php et y mettre vos identifiants MySQL locaux.
// db.php est ignoré par git : ne jamais le committer.
$user="your_mysql_user";
$pass="your_mysql_password";

try{
    $db=new PDO("mysql:host=localhost;dbname=etudiant;charset=utf8mb4",$user,$pass);
}
catch(PDOException $e){
    print "Erreur : " . $e->getMessage() . "<br>";
    die;
}

?>
