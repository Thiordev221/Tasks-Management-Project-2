<?php
include_once 'db.php';
    
function getUsers(){
    global $pdo;
    $req = "SELECT * FROM `user` ORDER BY prenom";
    $exe = $pdo->query($req);
    return $exe->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Alias de getUsers() pour compatibilité
 */
function getAllUsers() {
    return getUsers();
}
    
function addUser($prenom, $nom, $login, $role, $password){
    global $pdo;
    // $req = "INSERT INTO `user` (prenom=:prenom, nom=:nom, login=:login, role=:role,
    //  password=:password)";
    //  $exe = $pdo->query($req);
    //  $pdo->bindParam(":prenom", $prenom);
    //  $pdo->bindParam(":nom", $nom);
    //  $pdo->bindParam(":login", $login);
    //  $pdo->bindParam(":role", $role);
    //  $pdo->bindParam(":password", $password);
    $req = "INSERT INTO `user` (prenom=?, nom=?, login=?, role=?,
     password=?)";
    $stmt = $pdo->prepare($req);
    $stmt = $stmt->execute([$prenom, $nom, $login, $role, $password]);
    return $stmt;
}

function getTaches(){
    global $pdo;
    $req = "SELECT * FROM `tache` ORDER BY dateLimite ASC";
    $exe = $pdo->query($req);
    return $exe->fetchAll();
}

/**
 * Alias de getTaches() pour compatibilité
 */
function getAllTasks() {
    return getTaches();
}

function getUserById($id){
    global $pdo;
    $req = "SELECT prenom, nom FROM `user` WHERE id = ?";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function saveTask($titre, $description, $dateLimite, $priorite, $statut) {
    global $pdo;
    $req = "INSERT INTO `tache` (titre, description, dateLimite, priorite, statut) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$titre, $description, $dateLimite, $priorite, $statut]);
}

function updateTask($id, $titre, $description, $dateLimite, $priorite, $statut) {
    global $pdo;
    $req = "UPDATE `tache` SET titre = ?, description = ?, dateLimite = ?, priorite = ?, statut = ? WHERE id = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$titre, $description, $dateLimite, $priorite, $statut, $id]);
}

function updateTaskStatus($id, $statut) {
    global $pdo;
    $req = "UPDATE `tache` SET statut = ? WHERE id = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$statut, $id]);
}

function deleteTask($id) {
    global $pdo;
    $req = "DELETE FROM `tache` WHERE id = ?";
    $stmt = $pdo->prepare($req);
    return $stmt->execute([$id]);
}

function getTaskById($id) {
    global $pdo;
    $req = "SELECT * FROM `tache` WHERE id = ?";
    $stmt = $pdo->prepare($req);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>