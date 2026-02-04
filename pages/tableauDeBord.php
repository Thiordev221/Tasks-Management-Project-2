
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    /* ===== SECTION: Cartes de statistiques ===== */
    .stats-card {
        text-align: center;
        padding: 1.5rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        transition: all 0.3s ease;
    }
    
    .sauf3{
        padding: 2.1em;
    }
    
    .stats-card:hover {
        transform: scale(1.05);
    }
    
    .stats-number {
        font-size: 2rem;
        font-weight: 800;
        color: #0d6efd;
    }
    
    .stats-label {
        color: #6c757d;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .progress-stat {
        margin-top: 0.75rem;
    }

    .progress {
        height: 8px;
        border-radius: 4px;
    }

    /* ===== SECTION: Alerte des tâches en retard ===== */
    .overdue-section {
        margin-top: 3rem;
    }

    .overdue-alert-banner {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
        border: 2px solid #dc3545;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .overdue-alert-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #dc3545;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .overdue-task-item {
        background: white;
        border-left: 4px solid #dc3545;
        padding: 1rem;
        border-radius: 6px;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .overdue-task-title {
        font-weight: 600;
        color: #212529;
        font-size: 0.95rem;
    }

    .overdue-task-date {
        color: #dc3545;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .overdue-badge-large {
        background-color: #dc3545;
        color: white;
        border-radius: 20px;
        padding: 0.4rem 0.8rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>

<?php
// ===== SECTION: Imports et initialisation =====
include_once 'traitements/logique_accueil.php';

// ===== SECTION: Récupération des données =====
$taches = getTaches();
$total_taches = count($taches);
$taches_completed = count(array_filter($taches, fn($t) => $t['statut'] === 'TERMINEE'));
$taches_overdue_count = countTasksOverdue($taches);
$taches_overdue = getTasksOverdue($taches);

// ===== SECTION: Calculs des statistiques =====
$percentage_completed = $total_taches > 0 ? round(($taches_completed / $total_taches) * 100) : 0;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


<div class="container-fluid py-5">
    <!-- ===== SECTION: En-tête ===== -->
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold mb-3">
                <i class="fas fa-tasks text-primary me-3"></i>
                Gestionnaire de Tâches
            </h1>
            <p class="lead text-muted fw-normal">Organisez, suivez et gérez toutes vos tâches en un seul endroit</p>
        </div>
    </div>

    <!-- ===== SECTION: Statistiques principales ===== -->
    <div class="row mb-5">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card sauf3">
                <div class="stats-number"><?php echo $total_taches; ?></div>
                <div class="stats-label">Total des tâches</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card sauf3" style="background: linear-gradient(135deg, #d1e7dd 0%, #a8d5ba 100%);">
                <div class="stats-number" style="color: #198754;"><?php echo $taches_completed; ?></div>
                <div class="stats-label">Tâches terminées</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card" style="background: linear-gradient(135deg, #cfe2ff 0%, #9dbeff 100%);">
                <div class="stats-number" style="color: #0d6efd;"><?php echo $percentage_completed; ?>%</div>
                <div class="stats-label">Pourcentage complété</div>
                <div class="progress-stat">
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo $percentage_completed; ?>%; background: linear-gradient(90deg, #0d6efd 0%, #0dcaf0 100%);" aria-valuenow="<?php echo $percentage_completed; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card sauf3" style="background: linear-gradient(135deg, #ffe5e5 0%, #ffcccc 100%);">
                <div class="stats-number" style="color: #dc3545;"><?php echo $taches_overdue_count; ?></div>
                <div class="stats-label">Tâches en retard</div>
            </div>
        </div>
    </div>

    <!-- Section des tâches en retard -->
    <?php if ($taches_overdue_count > 0): ?>
    <div class="overdue-section">
        <div class="overdue-alert-banner">
            <div class="overdue-alert-title">
                <i class="fas fa-exclamation-triangle"></i>
                Tâches en retard (<?php echo $taches_overdue_count; ?>)
            </div>
            <div>
                <?php foreach ($taches_overdue as $tache): ?>
                <div class="overdue-task-item">
                    <div>
                        <div class="overdue-task-title"><?php echo htmlspecialchars($tache['titre']); ?></div>
                        <div class="overdue-task-date">
                            <i class="fas fa-calendar-alt"></i>
                            Retard de <?php echo getDaysOverdue($tache); ?> jour(s) - Deadline: <?php echo formatDate($tache['dateLimite']); ?>
                        </div>
                    </div>
                    <div class="overdue-badge-large">
                        <i class="fas fa-clock"></i> Urgent
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
