<?php
    include_once 'requete.php';

    // Supprimer une tâche (GET)
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];
        deleteTask($id);
        header('Location: ../index.php?page=tableauDeBord');
        exit();
    }

    // Ajouter une tâche (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $dateLimite = $_POST['dateLimite'] ?? '';
        $priorite = $_POST['priorite'] ?? 'MOYENNE';
        $statut = $_POST['statut'] ?? 'A_FAIRE';

        if ($titre && $dateLimite) {
            saveTask($titre, $description, $dateLimite, $priorite, $statut);
            header('Location: ../index.php?page=tableauDeBord');
            exit();
        }
    }

    // Modifier une tâche (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = $_POST['id'] ?? '';
        $titre = $_POST['titre'] ?? '';
        $description = $_POST['description'] ?? '';
        $dateLimite = $_POST['dateLimite'] ?? '';
        $priorite = $_POST['priorite'] ?? 'MOYENNE';
        $statut = $_POST['statut'] ?? 'A_FAIRE';

        if ($id && $titre && $dateLimite) {
            updateTask($id, $titre, $description, $dateLimite, $priorite, $statut);
            header('Location: ../index.php?page=tableauDeBord');
            exit();
        }
    }

    // Mettre à jour le statut d'une tâche (AJAX)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'updateStatus') {
        header('Content-Type: application/json');
        
        $id = $_POST['id'] ?? '';
        $newStatut = $_POST['statut'] ?? '';
        
        if (!$id || !$newStatut) {
            echo json_encode(['success' => false, 'message' => 'Données invalides']);
            exit();
        }
        
        if (updateTaskStatus($id, $newStatut)) {
            echo json_encode(['success' => true, 'message' => 'Statut mis à jour']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
        }
        exit();
    }
?>