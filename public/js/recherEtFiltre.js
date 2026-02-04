/**
 * Filtrage et recherche des tâches
 * Les données 'taches' doivent être passées en JSON depuis indexTaches.php
 */

let allTaches = []; // Stocke toutes les tâches
let filteredTaches = []; // Stocke les tâches filtrées

/**
 * Récupère les éléments du DOM
 */
function initializeElements() {
    return {
        inputKeywords: document.getElementById('inputKeywords'),
        statutFilter: document.getElementById('statutFilter'),
        prioriteFilter: document.getElementById('prioriteFilter'),
        listeFiltre: document.getElementById('listeFiltre')
    };
}

/**
 * Filtre les tâches par mots-clés (titre ou description)
 */
function filterByKeywords(keyword) {
    if (!keyword.trim()) return allTaches;
    
    const search = keyword.toLowerCase();
    return allTaches.filter(tache => 
        tache.titre.toLowerCase().includes(search) || 
        (tache.description && tache.description.toLowerCase().includes(search))
    );
}

/**
 * Filtre les tâches par statut
 */
function filterByStatut(statut) {
    if (!statut) return allTaches;
    return allTaches.filter(tache => tache.statut === statut);
}

/**
 * Filtre les tâches par priorité
 */
function filterByPriorite(priorite) {
    if (!priorite) return allTaches;
    return allTaches.filter(tache => tache.priorite === priorite);
}

/**
 * Applique tous les filtres et retourne les tâches correspondantes
 */
function applyAllFilters(keyword = '', statut = '', priorite = '') {
    let result = [...allTaches];
    
    // Appliquer les filtres individuels
    if (keyword.trim()) {
        result = result.filter(tache => 
            tache.titre.toLowerCase().includes(keyword.toLowerCase()) || 
            (tache.description && tache.description.toLowerCase().includes(keyword.toLowerCase()))
        );
    }
    
    if (statut) {
        result = result.filter(tache => tache.statut === statut);
    }
    
    if (priorite) {
        result = result.filter(tache => tache.priorite === priorite);
    }
    
    filteredTaches = result;
    return result;
}

/**
 * Affiche les tâches dans le DOM
 */
function displayTasks(tasks, elements) {
    if (!elements.listeFiltre) return;
    
    if (tasks.length === 0) {
        elements.listeFiltre.innerHTML = `
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                Aucune tâche ne correspond à vos filtres.
            </div>
        `;
        return;
    }
    
    let html = '<div class="row">';
    
    tasks.forEach(tache => {
        const statut = tache.statut;
        const priorite = tache.priorite;
        
        // Couleurs selon priorité
        let cardClass = '';
        if (priorite === 'HAUTE') cardClass = 'urgent';
        else if (priorite === 'MOYENNE') cardClass = 'medium';
        else if (priorite === 'BASSE') cardClass = 'low';
        
        // Badges statut
        let statusBadgeClass = '';
        if (statut === 'A_FAIRE') statusBadgeClass = 'status-todo';
        else if (statut === 'EN_COURS') statusBadgeClass = 'status-inprogress';
        else if (statut === 'TERMINEE') statusBadgeClass = 'status-completed';
        
        // Icône statut
        let statusIcon = '';
        if (statut === 'A_FAIRE') statusIcon = 'fas fa-circle-notch';
        else if (statut === 'EN_COURS') statusIcon = 'fas fa-spinner';
        else if (statut === 'TERMINEE') statusIcon = 'fas fa-check-circle';
        
        // Icône priorité
        let priorityIcon = '';
        if (priorite === 'HAUTE') priorityIcon = 'fas fa-fire';
        else if (priorite === 'MOYENNE') priorityIcon = 'fas fa-minus';
        else if (priorite === 'BASSE') priorityIcon = 'fas fa-arrow-down';
        
        html += `
            <div class="col-lg-6 mb-3">
                <div class="card task-card ${cardClass} h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="task-title">${escapeHtml(tache.titre)}</h5>
                            <span class="priority-badge priority-${priorite.toLowerCase()}">
                                <i class="${priorityIcon}"></i> ${priorite}
                            </span>
                        </div>
                        
                        <p class="task-description">${escapeHtml(tache.description || '')}</p>
                        
                        <div class="mb-3">
                            <span class="status-badge ${statusBadgeClass}">
                                <i class="${statusIcon}"></i>
                                ${getStatusLabel(statut)}
                            </span>
                        </div>
                        
                        <div class="task-meta">
                            <div class="task-meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>${formatDate(tache.dateLimite)}</span>
                            </div>
                            <div class="task-meta-item">
                                <a href="index.php?page=indexTaches&action=edit&id=${tache.id}" class="btn btn-sm btn-outline-warning me-2" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="traitements/action.php?action=delete&id=${tache.id}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette tâche ?')" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    elements.listeFiltre.innerHTML = html;
}

/**
 * Utilitaire: échappe les caractères HTML
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Utilitaire: formate la date
 */
function formatDate(date) {
    const d = new Date(date);
    const day = String(d.getDate()).padStart(2, '0');
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const year = d.getFullYear();
    return `${day}/${month}/${year}`;
}

/**
 * Utilitaire: obtient le libellé du statut
 */
function getStatusLabel(statut) {
    const labels = {
        'A_FAIRE': 'À faire',
        'EN_COURS': 'En cours',
        'TERMINEE': 'Terminée'
    };
    return labels[statut] || statut;
}

/**
 * Initialise les écouteurs d'événements
 */
function initializeListeners(elements) {
    if (elements.inputKeywords) {
        elements.inputKeywords.addEventListener('input', function() {
            const keyword = this.value;
            const statut = elements.statutFilter ? elements.statutFilter.value : '';
            const priorite = elements.prioriteFilter ? elements.prioriteFilter.value : '';
            
            const filtered = applyAllFilters(keyword, statut, priorite);
            displayTasks(filtered, elements);
        });
    }
    
    if (elements.statutFilter) {
        elements.statutFilter.addEventListener('change', function() {
            const keyword = elements.inputKeywords ? elements.inputKeywords.value : '';
            const statut = this.value;
            const priorite = elements.prioriteFilter ? elements.prioriteFilter.value : '';
            
            const filtered = applyAllFilters(keyword, statut, priorite);
            displayTasks(filtered, elements);
        });
    }
    
    if (elements.prioriteFilter) {
        elements.prioriteFilter.addEventListener('change', function() {
            const keyword = elements.inputKeywords ? elements.inputKeywords.value : '';
            const statut = elements.statutFilter ? elements.statutFilter.value : '';
            const priorite = this.value;
            
            const filtered = applyAllFilters(keyword, statut, priorite);
            displayTasks(filtered, elements);
        });
    }
}

/**
 * Initialisation au chargement du DOM
 */
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier que les données taches sont disponibles (passées depuis PHP)
    if (typeof taches !== 'undefined' && Array.isArray(taches)) {
        allTaches = taches;
        filteredTaches = [...allTaches];
        
        const elements = initializeElements();
        
        // Afficher toutes les tâches au chargement
        displayTasks(filteredTaches, elements);
        
        // Initialiser les écouteurs
        initializeListeners(elements);
    } else {
        console.warn('Les données "taches" ne sont pas disponibles. Assurez-vous qu\'elles sont passées depuis PHP.');
    }
});
                              