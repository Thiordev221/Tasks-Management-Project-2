<?php
$path = "http://localhost/gestion_taches_template/public";
include_once 'includes/header.php';
include_once 'includes/navbar.php';
include_once 'includes/sidebar.php';
include_once 'traitements/requete.php';
include_once 'traitements/logique_accueil.php'; 
include_once 'traitements/action.php';

$page = isset($_GET["page"]) ? $_GET["page"] : "tableauDeBord";
$users = getUsers();

$add = isset($_GET["action"]) && $_GET["action"] === "add";
$edit = isset($_GET["action"]) && $_GET["action"] === "edit";

if(file_exists("pages/$page.php")){
    include_once "pages/$page.php";
}else{
    include_once "pages/error404.php";
}
include_once 'includes/footer.php';
?>

<script src="public/js/recherEtFiltre.js"></script>