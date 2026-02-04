<?php
include_once 'traitements/logique_accueil.php';

// Vérifier si on est en mode édition
$edit = isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id']);
$infoTache = null;

if ($edit) {
    $infoTache = getTaskById($_GET['id']);
    if (!$infoTache) {
        $edit = false;
    }
}

// Récupérer les données des tâches
$taches = getTaches();
$total_taches = count($taches);
$taches_todo = count(array_filter($taches, fn($t) => $t['statut'] === 'A_FAIRE'));
$taches_inprogress = count(array_filter($taches, fn($t) => $t['statut'] === 'EN_COURS'));
$taches_completed = count(array_filter($taches, fn($t) => $t['statut'] === 'TERMINEE'));
$taches_urgentes = array_filter($taches, fn($t) => $t['priorite'] === 'HAUTE');

?>

<!-- Formulaire d'ajout de tâche (fragment) -->
<style>
  .form-card {
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(23, 32, 84, 0.08);
    overflow: hidden;
    border: 1px solid rgba(13,110,253,0.06);
  }
  .form-card .card-body {
    padding: 2rem;
  }
  .form-title {
    font-weight: 700;
    color: #0b2b4a;
    letter-spacing: -0.2px;
  }
  .form-label {
    font-weight: 600;
    color: #374151;
  }
  input[type="text"], textarea, .form-select, input[type="date"] {
    border-radius: 8px;
    border: 1px solid #e6eef8;
    padding: 0.7rem 0.9rem;
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    transition: box-shadow .15s ease, border-color .15s ease;
  }
  input[type="text"]:focus, textarea:focus, .form-select:focus, input[type="date"]:focus {
    outline: none;
    border-color: rgba(13,110,253,0.6);
    box-shadow: 0 6px 20px rgba(13,110,253,0.08);
  }
  .btn-primary {
    background: linear-gradient(90deg,#0d6efd 0%, #0dcaf0 100%);
    border: none;
    box-shadow: 0 8px 18px rgba(13,110,253,0.12);
    border-radius: 8px;
    padding: 0.6rem 1.1rem;
    font-weight: 700;
  }
  .btn-secondary {
    border-radius: 8px;
    padding: 0.5rem 1rem;
  }
  .helper {
    font-size: 0.85rem;
    color: #6b7280;
    margin-top: 0.35rem;
  }

  /* ===== Styles pour les tâches (migré de tableauDeBord) ===== */
  .task-card {
    border-left: 5px solid;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
  }
  
  .task-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  }
  
  .task-card.urgent {
    border-left-color: #dc3545;
    background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
  }
  
  .task-card.high {
    border-left-color: #fd7e14;
    background: linear-gradient(135deg, #fff7f3 0%, #ffeddf 100%);
  }
  
  .task-card.medium {
    border-left-color: #ffc107;
    background: linear-gradient(135deg, #fffbf0 0%, #fff8d6 100%);
  }
  
  .task-card.low {
    border-left-color: #28a745;
    background: linear-gradient(135deg, #f5fff7 0%, #e8ffe9 100%);
  }

  .priority-badge {
    border-radius: 20px;
    padding: 0.4rem 0.8rem;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }
  
  .priority-haute {
    background-color: #f8d7da;
    color: #842029;
  }
  
  .priority-moyenne {
    background-color: #fff3cd;
    color: #664d03;
  }
  
  .priority-basse {
    background-color: #d1ecf1;
    color: #0c5460;
  }
  
  .task-title {
    font-weight: 700;
    color: #212529;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
  }
  
  .task-description {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  
  .task-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
    color: #6c757d;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  
  .task-meta-item {
    display: flex;
    align-items: center;
    gap: 0.3rem;
  }

  .section-title {
    font-weight: 800;
    color: #212529;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 1rem;
  }
  
  .section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #0d6efd 0%, #0dcaf0 100%);
    border-radius: 2px;
  }

  .status-buttons {
    display: flex;
    gap: 0.5rem;
  }

  .status-btn {
    padding: 0.4rem 0.8rem;
    border: 2px solid #dee2e6;
    background-color: #fff;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
  }

  .status-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .status-btn.active {
    font-weight: 700;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  .status-btn.todo {
    border-color: #6c757d;
    color: #495057;
  }

  .status-btn.todo.active {
    background-color: #e7e7e7;
    border-color: #6c757d;
  }

  .status-btn.inprogress {
    border-color: #0d6efd;
    color: #084298;
  }

  .status-btn.inprogress.active {
    background-color: #cfe2ff;
    border-color: #0d6efd;
  }

  .status-btn.completed {
    border-color: #198754;
    color: #0f5132;
  }

  .status-btn.completed.active {
    background-color: #d1e7dd;
    border-color: #198754;
  }

  .task-card.overdue {
    border-left-color: #dc3545 !important;
    border-top: 3px solid #dc3545;
    background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%) !important;
  }

  .overdue-badge {
    background-color: #dc3545;
    color: #fff;
    border-radius: 4px;
    padding: 0.4rem 0.8rem;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    animation: pulse-overdue 1.5s infinite;
  }

  @keyframes pulse-overdue {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
  }

  .overdue-alert {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 0.75rem 1rem;
    border-radius: 4px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .overdue-alert i {
    font-size: 1.1rem;
  }

  @media (max-width: 576px) {
    .form-card .card-body { padding: 1rem; }
  }
</style>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card form-card">
        <div class="card-body">
          <h3 class="card-title mb-3 form-title"><?php if ($edit) { echo "Modifier une tâche"; } else { echo "Ajouter une tâche"; } ?></h3>
          <p class="helper">Remplissez les informations de la tâche. Les champs marqués d'une * sont obligatoires.</p>
          <form id="formAjouterTache" method="post" action="traitements/action.php">
            <input type="hidden" name="action" value="add">

            <div class="mb-3">
              <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="titre" name="titre" maxlength="50" value="<?php echo $infoTache ? $infoTache['titre'] : ''; ?>" required>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="5"><?php echo $infoTache ? $infoTache['description'] : ''; ?></textarea>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="priorite" class="form-label">Priorité <span class="text-danger">*</span></label>
                <select class="form-select" id="priorite" name="priorite" required>
                  <option value="BASSE" <?php if ($infoTache && $infoTache['priorite'] === 'BASSE') echo 'selected'; ?>>BASSE</option>
                  <option value="MOYENNE" <?php if ($infoTache && $infoTache['priorite'] === 'MOYENNE') echo 'selected'; ?>>MOYENNE</option>
                  <option value="HAUTE" <?php if ($infoTache && $infoTache['priorite'] === 'HAUTE') echo 'selected'; ?>>HAUTE</option>
                </select>
                <div class="helper">Choisissez l'importance de la tâche</div>
              </div>

              <div class="col-md-6 mb-3">
                <label for="dateLimite" class="form-label">Date limite <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="dateLimite" name="dateLimite" value="<?php echo $infoTache ? $infoTache['dateLimite'] : ''; ?>" required>
                <div class="helper">Date limite au format JJ/MM/AAAA</div>
              </div>
            </div>

            <div class="d-flex justify-content-end">
              <a href="index.php?page=tableauDeBord" class="btn btn-secondary me-2">Annuler</a>
              <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== SECTION D'AFFICHAGE DES TÂCHES (migré de tableauDeBord) ===== -->
<div class="container-fluid py-5">
    <!-- Section de recherche et filtrage -->
    <div class="row mb-4">
        <div class="col mb-3">
            <label for="" class="form-label">Rechercher par mot clé</label>
            <input
                type="text"
                class="form-control"
                name=""
                id="inputKeyword"
                aria-describedby="helpId"
                placeholder=""
            />
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <div class="col mb-3">
            <label for="" class="form-label ">Filtrer par statut</label>
            <select
                class="form-select form-select-md"
                name=""
                id="statutFilter"
            >
                <option value="" selected>Selectionner</option>
                <option value="A_FAIRE">A Faire</option>
                <option value="EN_COURS">En cours</option>
                <option value="TERMINEE">Terminée</option>
            </select>
        </div>
        <div class="col mb-3">
            <label for="" class="form-label ">Filtrer par priorité</label>
            <select
                class="form-select form-select-md"
                name=""
                id="prioriteFilter"
            >
                <option value="" selected>Selectionner</option>
                <option value="HAUTE">Haute</option>
                <option value="MOYENNE">Moyenne</option>
                <option value="BASSE">Basse</option>
            </select>
        </div>
    </div>

    <?php if ($total_taches > 0): ?>
        <!-- Tâches urgentes en priorité -->
        <?php if (count($taches_urgentes) > 0): ?>
        <div class="mb-5">
            <h2 class="section-title">
                <i class="fas fa-exclamation-circle text-danger me-2"></i>
                Tâches Urgentes
            </h2>
            <div class="row">
                <?php foreach ($taches_urgentes as $tache): ?>
                <div class="col-lg-6 mb-3">
                    <div class="card task-card urgent h-100 <?= isTaskOverdue($tache) ? 'overdue' : '' ?>" data-statut="<?= $tache['statut'] ?>" data-overdue="<?= isTaskOverdue($tache) ? 'true' : 'false' ?>">
                        <div class="card-body">
                            <?php if (isTaskOverdue($tache)): ?>
                            <div class="overdue-alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><strong>Retard de <?= getDaysOverdue($tache) ?> jour(s)</strong></span>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <input type="hidden" value="<?= $tache['id'] ?>" class="task-id">
                                <h5 class="task-title"><?php echo htmlspecialchars($tache['titre']); ?></h5>
                                <span class="priority-badge priority-haute">
                                    <i class="fas fa-fire"></i> Haute
                                </span>
                            </div>
                            
                            <p class="task-description"><?php echo htmlspecialchars($tache['description']); ?></p>
                            
                            <div class="mb-3">
                                <label class="form-label" style="font-weight: 600; font-size: 0.9rem;">Statut:</label>
                                <div class="status-buttons" data-task-id="<?= $tache['id'] ?>">
                                    <button class="status-btn todo <?php echo $tache['statut'] === 'A_FAIRE' ? 'active' : ''; ?>" data-status="A_FAIRE">
                                        <i class="fas fa-list"></i> À faire
                                    </button>
                                    <button class="status-btn inprogress <?php echo $tache['statut'] === 'EN_COURS' ? 'active' : ''; ?>" data-status="EN_COURS">
                                        <i class="fas fa-spinner"></i> En cours
                                    </button>
                                    <button class="status-btn completed <?php echo $tache['statut'] === 'TERMINEE' ? 'active' : ''; ?>" data-status="TERMINEE">
                                        <i class="fas fa-check"></i> Terminée
                                    </button>
                                </div>
                            </div>
                            
                            <div class="task-meta" style="margin-top: 1.5rem;">
                                <div class="task-meta-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo formatDate($tache['dateLimite']); ?></span>
                                </div>
                                <?php 
                                $responsable = getUserById($tache['responsable']);
                                if ($responsable):
                                ?>
                                <div class="task-meta-item">
                                    <i class="fas fa-user"></i>
                                    <span><?php echo htmlspecialchars($responsable['prenom'] . ' ' . $responsable['nom']); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="task-meta-item">
                                    <a href="index.php?page=indexTaches&action=add" title="Ajouter"><i class="fas fa-plus-circle fs-3 text-primary"></i></a>
                                    <a href="index.php?page=indexTaches&action=edit&id=<?php echo $tache['id']; ?>" title="Modifier" class="ms-3"><i class="fas fa-edit fs-3 text-warning"></i></a>
                                    <a href="traitements/action.php?action=delete&id=<?php echo $tache['id']; ?>" title="Supprimer" class="ms-3"><i class="fas fa-times-circle fs-3 text-danger"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Toutes les tâches -->
        <div>
            <h2 class="section-title">
                <i class="fas fa-list-check me-2"></i>
                Toutes les Tâches
            </h2>
            <div class="row">
                <?php foreach ($taches as $tache): ?>
                <div class="col-lg-6 mb-3">
                    <div class="card task-card <?php echo getCardClass($tache['priorite']); ?> h-100 <?= isTaskOverdue($tache) ? 'overdue' : '' ?>" data-statut="<?= $tache['statut'] ?>" data-overdue="<?= isTaskOverdue($tache) ? 'true' : 'false' ?>">
                        <div class="card-body">
                            <?php if (isTaskOverdue($tache)): ?>
                            <div class="overdue-alert">
                                <i class="fas fa-exclamation-circle"></i>
                                <span><strong>Retard de <?= getDaysOverdue($tache) ?> jour(s)</strong></span>
                            </div>
                            <?php endif; ?>
                            <input type="hidden" value="<?= $tache['id'] ?>" class="task-id">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="task-title"><?php echo htmlspecialchars($tache['titre']); ?></h5>
                                <span class="priority-badge <?php echo getPriorityClass($tache['priorite']); ?>">
                                    <i class="<?php echo getPriorityIcon($tache['priorite']); ?>"></i> 
                                    <?php echo getPriorityLabel($tache['priorite']); ?>
                                </span>
                            </div>
                            
                            <p class="task-description"><?php echo htmlspecialchars($tache['description']); ?></p>
                            
                            <div class="mb-3">
                                <label class="form-label" style="font-weight: 600; font-size: 0.9rem;">Statut:</label>
                                <div class="status-buttons" data-task-id="<?= $tache['id'] ?>">
                                    <button class="status-btn todo <?php echo $tache['statut'] === 'A_FAIRE' ? 'active' : ''; ?>" data-status="A_FAIRE">
                                        <i class="fas fa-list"></i> À faire
                                    </button>
                                    <button class="status-btn inprogress <?php echo $tache['statut'] === 'EN_COURS' ? 'active' : ''; ?>" data-status="EN_COURS">
                                        <i class="fas fa-spinner"></i> En cours
                                    </button>
                                    <button class="status-btn completed <?php echo $tache['statut'] === 'TERMINEE' ? 'active' : ''; ?>" data-status="TERMINEE">
                                        <i class="fas fa-check"></i> Terminée
                                    </button>
                                </div>
                            </div>
                            
                            <div class="task-meta" style="margin-top: 1.5rem;">
                                <div class="task-meta-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo formatDate($tache['dateLimite']); ?></span>
                                </div>
                                <?php 
                                $responsable = getUserById($tache['responsable']);
                                if ($responsable):
                                ?>
                                <div class="task-meta-item">
                                    <i class="fas fa-user"></i>
                                    <span><?php echo htmlspecialchars($responsable['prenom'] . ' ' . $responsable['nom']); ?></span>
                                </div>
                                <?php endif; ?>
                                <div class="task-meta-item">
                                    <a href="index.php?page=indexTaches&action=add" title="Ajouter"><i class="fas fa-plus-circle fs-3 text-primary"></i></a>
                                    <a href="index.php?page=indexTaches&action=edit&id=<?php echo $tache['id']; ?>" title="Modifier" class="ms-3"><i class="fas fa-edit fs-3 text-warning"></i></a>
                                    <a href="traitements/action.php?action=delete&id=<?php echo $tache['id']; ?>" title="Supprimer" class="ms-3"><i class="fas fa-times-circle fs-3 text-danger"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php else: ?>
        <!-- État vide -->
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3 class="mt-3 mb-2">Aucune tâche pour le moment</h3>
            <p class="text-muted">Commencez par créer votre première tâche</p>
            <a href="?page=indexTaches" class="btn btn-primary mt-3">
                <i class="fas fa-plus me-2"></i>
                Créer une tâche
            </a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const taches = <?php echo json_encode($taches); ?>;
  const users = <?php echo json_encode($users); ?>;

  // Gestion des changements de statut
  document.querySelectorAll('.status-buttons').forEach(buttonGroup => {
    buttonGroup.querySelectorAll('.status-btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const taskId = buttonGroup.getAttribute('data-task-id');
        const newStatus = this.getAttribute('data-status');

        // Appel AJAX pour mettre à jour le statut
        fetch('traitements/action.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `action=updateStatus&id=${taskId}&statut=${newStatus}`
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Mettre à jour l'état visuel des boutons
            buttonGroup.querySelectorAll('.status-btn').forEach(b => {
              b.classList.remove('active');
            });
            this.classList.add('active');

            // Animation de succès
            const card = this.closest('.task-card');
            card.style.animation = 'pulse 0.5s ease-in-out';
            setTimeout(() => {
              card.style.animation = '';
            }, 500);
          } else {
            alert('Erreur: ' + data.message);
          }
        })
        .catch(error => {
          console.error('Erreur:', error);
          alert('Une erreur est survenue lors de la mise à jour');
        });
      });
    });
  });

  // Animation pulse pour le retour visuel
  const style = document.createElement('style');
  style.textContent = `
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.02); }
      100% { transform: scale(1); }
    }
  `;
  document.head.appendChild(style);

  // ===== FILTRAGE DES TÂCHES =====
  const statutFilter = document.getElementById('statutFilter');
  const prioriteFilter = document.getElementById('prioriteFilter');
  const inputKeyword = document.getElementById('inputKeyword');

  // Fonction pour filtrer les tâches
  function filterTasks() {
    const selectedStatut = statutFilter.value;
    const selectedPriorite = prioriteFilter.value;
    const keyword = inputKeyword.value.toLowerCase();

    // Récupérer toutes les cartes de tâches (urgentes et autres)
    const allTaskCards = document.querySelectorAll('.task-card');

    allTaskCards.forEach(card => {
      // Récupérer le statut de la tâche depuis l'attribut data-statut sur la carte (fallback: bouton actif)
      let taskStatus = card.getAttribute('data-statut') || '';
      if (!taskStatus) {
        const activeStatusBtn = card.querySelector('.status-btn.active');
        taskStatus = activeStatusBtn ? activeStatusBtn.getAttribute('data-status') : '';
      }

      // Récupérer la priorité de la tâche
      const priorityBadge = card.querySelector('.priority-badge');
      let taskPriority = '';
      if (priorityBadge.classList.contains('priority-haute')) {
        taskPriority = 'HAUTE';
      } else if (priorityBadge.classList.contains('priority-moyenne')) {
        taskPriority = 'MOYENNE';
      } else if (priorityBadge.classList.contains('priority-basse')) {
        taskPriority = 'BASSE';
      }

      // Récupérer le titre et description de la tâche
      const taskTitle = card.querySelector('.task-title').textContent.toLowerCase();
      const taskDescription = card.querySelector('.task-description').textContent.toLowerCase();

      // Vérifier le filtre de statut
      let statusMatch = selectedStatut === '' || taskStatus === selectedStatut;

      // Vérifier le filtre de priorité
      let priorityMatch = selectedPriorite === '' || taskPriority === selectedPriorite;

      // Vérifier le filtre de mot-clé
      let keywordMatch = keyword === '' || taskTitle.includes(keyword) || taskDescription.includes(keyword);

      // Afficher ou masquer la carte
      const parentCol = card.closest('.col-lg-6');
      if (statusMatch && priorityMatch && keywordMatch) {
        parentCol.style.display = '';
      } else {
        parentCol.style.display = 'none';
      }
    });

    // Vérifier s'il y a des tâches visibles dans chaque section
    updateEmptyStates();
  }

  // Fonction pour vérifier et afficher les états vides
  function updateEmptyStates() {
    const sections = document.querySelectorAll('.row');
    sections.forEach(section => {
      const visibleCards = section.querySelectorAll('.col-lg-6[style=""]');
      const hiddenCards = section.querySelectorAll('.col-lg-6[style*="display: none"]');
      
      // Vérifier si tous les éléments sont cachés
      if (visibleCards.length === 0 && hiddenCards.length > 0) {
        // Ajouter un message "aucune tâche" si nécessaire
      }
    });
  }

  // Ajouter les événements écouteurs
  statutFilter.addEventListener('change', filterTasks);
  prioriteFilter.addEventListener('change', filterTasks);
  inputKeyword.addEventListener('input', filterTasks);
  inputKeyword.addEventListener('keyup', filterTasks);
</script>
