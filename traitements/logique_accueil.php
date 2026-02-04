<?php
/**
 * Logique de la page d'accueil
 * Récupère toutes les données et statistiques des tâches
 */

// Récupérer toutes les tâches
$taches = getTaches();

// Calcul des statistiques
$total_taches = count($taches);
$taches_todo = count(array_filter($taches, function($t) { return $t['statut'] === 'A_FAIRE'; }));
$taches_inprogress = count(array_filter($taches, function($t) { return $t['statut'] === 'EN_COURS'; }));
$taches_completed = count(array_filter($taches, function($t) { return $t['statut'] === 'TERMINEE'; }));
$taches_urgent = count(array_filter($taches, function($t) { return $t['priorite'] === 'HAUTE' && $t['statut'] !== 'TERMINEE'; }));

// Filtrer les tâches urgentes
$taches_urgentes = array_filter($taches, function($t) { 
    return $t['priorite'] === 'HAUTE' && $t['statut'] !== 'TERMINEE'; 
});

/**
 * Fonction utilitaire pour obtenir l'icône du statut
 */
function getStatusIcon($statut) {
    $icons = [
        'A_FAIRE' => 'fas fa-circle-notch',
        'EN_COURS' => 'fas fa-spinner',
        'TERMINEE' => 'fas fa-check-circle'
    ];
    return $icons[$statut] ?? 'fas fa-question-circle';
}

/**
 * Fonction utilitaire pour obtenir le libellé du statut
 */
function getStatusLabel($statut) {
    $labels = [
        'A_FAIRE' => 'À faire',
        'EN_COURS' => 'En cours',
        'TERMINEE' => 'Terminée'
    ];
    return $labels[$statut] ?? $statut;
}

/**
 * Fonction utilitaire pour obtenir l'icône de la priorité
 */
function getPriorityIcon($priorite) {
    $icons = [
        'HAUTE' => 'fas fa-fire',
        'MOYENNE' => 'fas fa-minus',
        'BASSE' => 'fas fa-arrow-down'
    ];
    return $icons[$priorite] ?? 'fas fa-question-circle';
}

/**
 * Fonction utilitaire pour obtenir le libellé de la priorité
 */
function getPriorityLabel($priorite) {
    $labels = [
        'HAUTE' => 'Haute',
        'MOYENNE' => 'Moyenne',
        'BASSE' => 'Basse'
    ];
    return $labels[$priorite] ?? $priorite;
}

/**
 * Fonction utilitaire pour obtenir la classe CSS du statut
 */
function getStatusClass($statut) {
    $classes = [
        'A_FAIRE' => 'status-todo',
        'EN_COURS' => 'status-inprogress',
        'TERMINEE' => 'status-completed'
    ];
    return $classes[$statut] ?? 'status-todo';
}

/**
 * Fonction utilitaire pour obtenir la classe CSS de la priorité
 */
function getPriorityClass($priorite) {
    $classes = [
        'HAUTE' => 'priority-haute',
        'MOYENNE' => 'priority-moyenne',
        'BASSE' => 'priority-basse'
    ];
    return $classes[$priorite] ?? 'priority-basse';
}

/**
 * Fonction utilitaire pour obtenir la classe CSS de la carte
 */
function getCardClass($priorite) {
    $classes = [
        'HAUTE' => 'urgent',
        'MOYENNE' => 'medium',
        'BASSE' => 'low'
    ];
    return $classes[$priorite] ?? 'low';
}

/**
 * Fonction utilitaire pour formater la date
 */
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

/**
 * Fonction utilitaire pour vérifier si une tâche est en retard
 */
function isTaskOverdue($tache) {
    // Une tâche est en retard si elle n'est pas terminée ET sa date limite est dépassée
    if ($tache['statut'] === 'TERMINEE') {
        return false;
    }
    
    $dateLimite = new DateTime($tache['dateLimite']);
    $today = new DateTime('today');
    
    return $dateLimite < $today;
}

/**
 * Fonction utilitaire pour obtenir le nombre de jours de retard
 */
function getDaysOverdue($tache) {
    $dateLimite = new DateTime($tache['dateLimite']);
    $today = new DateTime('today');
    
    if ($dateLimite >= $today) {
        return 0;
    }
    
    $diff = $today->diff($dateLimite);
    return $diff->days;
}

function filterTaches($taches, $keyword = '', $statut = '', $priorite = '') {
    return array_filter($taches, function($t) use ($keyword, $statut, $priorite) {
        $matchesKeyword = empty($keyword) || stripos($t['titre'], $keyword) !== false || stripos($t['description'], $keyword) !== false;
        $matchesStatut = empty($statut) || $t['statut'] === $statut;
        $matchesPriorite = empty($priorite) || $t['priorite'] === $priorite;
        return $matchesKeyword && $matchesStatut && $matchesPriorite;
    });
}

/**
 * Fonction utilitaire pour compter les tâches en retard
 */
function countTasksOverdue($taches) {
    return count(array_filter($taches, fn($t) => isTaskOverdue($t)));
}

/**
 * Fonction utilitaire pour récupérer les tâches en retard
 */
function getTasksOverdue($taches) {
    return array_filter($taches, fn($t) => isTaskOverdue($t));
}
?>
