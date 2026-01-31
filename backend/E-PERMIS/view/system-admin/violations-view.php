<?php
include_once("sa-dbh.inc.php");
include_once("sa-head.php");
include_once("sa-sidebar.php");
include_once("sa-navbar.php");
?>

<section class="home-section">
    <div class="content">
        <div class="title-bar">
            <div class="heading">
                <h1>Historique des Infractions</h1>
            </div>
            <div class="action-buttons">
                <button type="button" class="btn btn-primary" onclick="openAddViolationModal()">
                    <i class='bx bx-plus'></i> Ajouter une infraction
                </button>
            </div>
        </div>

        <!-- Barre de recherche -->
        <div class="search-container" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e9ecef;">
            <div class="search-form" style="display: flex; align-items: center; gap: 10px;">
                <div class="search-input-group" style="flex: 1; display: flex; align-items: center; gap: 10px;">
                    <i class='bx bx-search' style="font-size: 18px; color: #6c757d;"></i>
                    <input type="text" id="searchLicence" placeholder="Rechercher par numéro de permis (ex: 12/345678)" 
                           style="flex: 1; padding: 10px 15px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; outline: none; transition: border-color 0.3s;"
                           onkeyup="filterTable()" oninput="filterTable()">
                    <button type="button" onclick="clearSearch()" class="btn btn-secondary" style="padding: 10px 15px; border-radius: 6px; border: 1px solid #6c757d; background: #6c757d; color: white; cursor: pointer; transition: background-color 0.3s;">
                        <i class='bx bx-x'></i> Effacer
                    </button>
                </div>
            </div>
        </div>

        <div class="container">
            <?php
            // Afficher les messages de succès/erreur
            if (isset($_GET['success'])) {
                echo '<div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                        <i class="bx bx-check-circle"></i> ' . htmlspecialchars($_GET['success']) . '
                      </div>';
            }
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-error" style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                        <i class="bx bx-error-circle"></i> ' . htmlspecialchars($_GET['error']) . '
                      </div>';
            }
            ?>
            <div class="table table-responsive" style="overflow-x:auto; overflow-y:auto; max-height:500px; -webkit-overflow-scrolling:touch; display:block;">
                <table style="min-width:1200px;width:100%; border-collapse:collapse; white-space:nowrap;">
                    <thead>
                        <tr>
                            <th>ID de l'infraction</th>
                            <th>Numéro du permis</th>
                            <th>Nom du conducteur</th>
                            <th>Email du conducteur</th>
                            <th>Infraction</th>
                            <th>Montant</th>
                            <th>Points</th>
                            <th>Date</th>
                            <th>Numéro de véhicule</th>
                            <th>ID de l'agent</th>
                            <th>Lieu</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT f.fine_id, f.licence_no, f.violation, f.amount, f.points, f.violation_date, f.vehicle_no, f.officer_id, f.location, d.name, d.email FROM fine f LEFT JOIN driver d ON f.licence_no = d.licence_no ORDER BY f.fine_id DESC");
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td data-label="ID de l\'infraction">' . htmlspecialchars($row['fine_id']) . '</td>';
                            echo '<td data-label="Numéro du permis">' . htmlspecialchars($row['licence_no']) . '</td>';
                            echo '<td data-label="Nom du conducteur">' . htmlspecialchars($row['name'] ?? 'N/A') . '</td>';
                            echo '<td data-label="Email du conducteur">' . htmlspecialchars($row['email'] ?? 'N/A') . '</td>';
                            echo '<td data-label="Infraction">' . htmlspecialchars($row['violation']) . '</td>';
                            echo '<td data-label="Montant">' . htmlspecialchars($row['amount']) . '</td>';
                            echo '<td data-label="Points">' . htmlspecialchars($row['points']) . '</td>';
                            echo '<td data-label="Date">' . htmlspecialchars($row['violation_date']) . '</td>';
                            echo '<td data-label="Numéro de véhicule">' . htmlspecialchars($row['vehicle_no']) . '</td>';
                            echo '<td data-label="ID de l\'agent">' . htmlspecialchars($row['officer_id']) . '</td>';
                            echo '<td data-label="Lieu">' . htmlspecialchars($row['location']) . '</td>';
                            echo '<td data-label="Actions">';
                            echo '<div class="action-buttons" style="display: flex; gap: 8px; align-items: center;">';
                            echo '<button class="btn-edit" onclick="editViolation(' . $row['fine_id'] . ', \'' . htmlspecialchars($row['name'] ?? '', ENT_QUOTES) . '\', \'' . htmlspecialchars($row['email'] ?? '', ENT_QUOTES) . '\', \'' . htmlspecialchars($row['licence_no'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['violation'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['amount'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['points'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['vehicle_no'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['officer_id'], ENT_QUOTES) . '\', \'' . htmlspecialchars($row['location'], ENT_QUOTES) . '\')" title="Modifier l\'infraction" style="background: #ffc107; border: none; border-radius: 6px; padding: 8px 10px; cursor: pointer; transition: all 0.3s; color: #212529; font-size: 14px; display: flex; align-items: center; justify-content: center; min-width: 40px; height: 36px;">';
                            echo '<i class="bx bx-edit-alt" style="font-size: 16px;"></i>';
                            echo '</button>';
                            echo '<button class="btn-delete" onclick="deleteViolation(' . $row['fine_id'] . ')" title="Supprimer l\'infraction" style="background: #dc3545; border: none; border-radius: 6px; padding: 8px 10px; cursor: pointer; transition: all 0.3s; color: white; font-size: 14px; display: flex; align-items: center; justify-content: center; min-width: 40px; height: 36px;">';
                            echo '<i class="bx bx-trash" style="font-size: 16px;"></i>';
                            echo '</button>';
                            echo '</div>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Ajouter Infraction -->
<div id="addViolationModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ajouter une infraction</h2>
            <span class="close" onclick="closeAddViolationModal()">&times;</span>
        </div>
        <form id="addViolationForm" method="post" action="../../includes/system-admin/add-violation.inc.php">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="driver_name">Nom complet du conducteur *</label>
                        <input type="text" id="driver_name" name="driver_name" required 
                               placeholder="Ex: Ahmed El Mansouri" minlength="3">
                    </div>
                    <div class="form-group">
                        <label for="driver_email">Email du conducteur *</label>
                        <input type="email" id="driver_email" name="driver_email" required 
                               placeholder="Ex: conducteur@example.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="licence_no">Numéro du permis *</label>
                        <input type="text" id="licence_no" name="licence_no" required 
                               placeholder="Ex: 12/345678" pattern="[0-9]{2}\/[0-9]{6}">
                    </div>
                    <div class="form-group">
                        <label for="vehicle_no">Numéro de véhicule *</label>
                        <input type="text" id="vehicle_no" name="vehicle_no" required 
                               placeholder="Ex: 12345-A-12" pattern="^[0-9]{5}-[A-Z]-([1-9][0-9]?)$">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="violation_type">Type d'infraction *</label>
                        <select id="violation_type" name="violation_type" required>
                            <option value="">Sélectionner...</option>
                            <option value="Excès de vitesse">Excès de vitesse</option>
                            <option value="Feu rouge grillé">Feu rouge grillé</option>
                            <option value="Stationnement interdit">Stationnement interdit</option>
                            <option value="Conduite sans permis">Conduite sans permis</option>
                            <option value="Téléphone au volant">Téléphone au volant</option>
                            <option value="Non-respect des distances">Non-respect des distances</option>
                            <option value="Dépassement dangereux">Dépassement dangereux</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="location">Lieu de l'infraction *</label>
                        <input type="text" id="location" name="location" required 
                               placeholder="Ex: Avenue Mohamed 6, Marrakech">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="amount">Montant de l'amende (MAD) *</label>
                        <input type="number" id="amount" name="amount" required 
                               min="10" max="5000" step="0.01" placeholder="Ex: 150.00">
                    </div>
                    <div class="form-group">
                        <label for="points">Points à retirer *</label>
                        <input type="number" id="points" name="points" required 
                               min="1" max="12" placeholder="Ex: 5">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="officer_id">ID de l'agent *</label>
                    <input type="text" id="officer_id" name="officer_id" required 
                           placeholder="Ex: 1" pattern="[0-9]{1,6}">
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes supplémentaires</label>
                    <textarea id="notes" name="notes" rows="3" 
                              placeholder="Informations complémentaires..."></textarea>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAddViolationModal()">
                    Annuler
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Enregistrer l'infraction
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modifier Infraction -->
<div id="editViolationModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Modifier l'infraction</h2>
            <span class="close" onclick="closeEditViolationModal()">&times;</span>
        </div>
        <form id="editViolationForm" method="post" action="../../includes/system-admin/edit-violation.inc.php">
            <input type="hidden" id="edit_fine_id" name="fine_id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_driver_name">Nom complet du conducteur *</label>
                        <input type="text" id="edit_driver_name" name="driver_name" required 
                               placeholder="Ex: Ahmed El Mansouri" minlength="3">
                    </div>
                    <div class="form-group">
                        <label for="edit_driver_email">Email du conducteur *</label>
                        <input type="email" id="edit_driver_email" name="driver_email" required 
                               placeholder="Ex: conducteur@example.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_licence_no">Numéro du permis *</label>
                        <input type="text" id="edit_licence_no" name="licence_no" required 
                               placeholder="Ex: 12/345678" pattern="[0-9]{2}\/[0-9]{6}">
                    </div>
                    <div class="form-group">
                        <label for="edit_vehicle_no">Numéro de véhicule *</label>
                        <input type="text" id="edit_vehicle_no" name="vehicle_no" required 
                               placeholder="Ex: 12345-A-12" pattern="^[0-9]{5}-[A-Z]-([1-9][0-9]?)$">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_violation_type">Type d'infraction *</label>
                        <select id="edit_violation_type" name="violation_type" required>
                            <option value="">Sélectionner...</option>
                            <option value="Excès de vitesse">Excès de vitesse</option>
                            <option value="Feu rouge grillé">Feu rouge grillé</option>
                            <option value="Stationnement interdit">Stationnement interdit</option>
                            <option value="Conduite sans permis">Conduite sans permis</option>
                            <option value="Téléphone au volant">Téléphone au volant</option>
                            <option value="Non-respect des distances">Non-respect des distances</option>
                            <option value="Dépassement dangereux">Dépassement dangereux</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_location">Lieu de l'infraction *</label>
                        <input type="text" id="edit_location" name="location" required 
                               placeholder="Ex: Avenue Mohamed 6, Marrakech">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_amount">Montant de l'amende (MAD) *</label>
                        <input type="number" id="edit_amount" name="amount" required 
                               min="10" max="5000" step="0.01" placeholder="Ex: 150.00">
                    </div>
                    <div class="form-group">
                        <label for="edit_points">Points à retirer *</label>
                        <input type="number" id="edit_points" name="points" required 
                               min="1" max="12" placeholder="Ex: 5">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="edit_officer_id">ID de l'agent *</label>
                    <input type="text" id="edit_officer_id" name="officer_id" required 
                           placeholder="Ex: 1" pattern="[0-9]{1,6}">
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditViolationModal()">
                    Annuler
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddViolationModal() {
    console.log('Tentative d\'ouverture du modal...');
    const modal = document.getElementById('addViolationModal');
    if (modal) {
        modal.style.display = 'block';
        console.log('Modal affiché');
        // Reset form
        document.getElementById('addViolationForm').reset();
    } else {
        console.error('Modal non trouvé !');
        alert('Erreur: Modal non trouvé. Vérifiez la console.');
    }
}

function closeAddViolationModal() {
    document.getElementById('addViolationModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('addViolationModal');
    if (event.target === modal) {
        closeAddViolationModal();
    }
}

// Auto-fill points based on violation type
document.getElementById('violation_type').addEventListener('change', function() {
    const pointsInput = document.getElementById('points');
    const violationType = this.value;
    
    const pointsMap = {
        'Excès de vitesse': 3,
        'Feu rouge grillé': 4,
        'Stationnement interdit': 1,
        'Conduite sans permis': 6,
        'Téléphone au volant': 3,
        'Non-respect des distances': 2,
        'Dépassement dangereux': 4,
        'Autre': 2
    };
    
    if (pointsMap[violationType]) {
        pointsInput.value = pointsMap[violationType];
    }
});

// Gérer la soumission du formulaire
document.getElementById('addViolationForm').addEventListener('submit', function(e) {
    console.log('Formulaire soumis');
    // Laisser le backend gérer la validation et la redirection
});

// Fonctions pour l'édition
function editViolation(fineId, driverName, driverEmail, licenceNo, violationType, amount, points, vehicleNo, officerId, location) {
    // Pré-remplir le formulaire avec les données existantes
    document.getElementById('edit_fine_id').value = fineId;
    document.getElementById('edit_driver_name').value = driverName;
    document.getElementById('edit_driver_email').value = driverEmail;
    document.getElementById('edit_licence_no').value = licenceNo;
    document.getElementById('edit_violation_type').value = violationType;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_points').value = points;
    document.getElementById('edit_vehicle_no').value = vehicleNo;
    document.getElementById('edit_officer_id').value = officerId;
    document.getElementById('edit_location').value = location;
    
    // Ouvrir le modal
    document.getElementById('editViolationModal').style.display = 'block';
}

function closeEditViolationModal() {
    document.getElementById('editViolationModal').style.display = 'none';
}

// Fonction pour la suppression avec boîte de dialogue améliorée
function deleteViolation(fineId) {
    // Créer une boîte de dialogue personnalisée
    const dialog = document.createElement('div');
    dialog.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    `;
    
    const dialogContent = document.createElement('div');
    dialogContent.style.cssText = `
        background: white;
        border-radius: 12px;
        padding: 30px;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        text-align: center;
        animation: dialogSlideIn 0.3s ease-out;
    `;
    
    dialogContent.innerHTML = `
        <div style="margin-bottom: 20px;">
            <div style="width: 60px; height: 60px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <i class="bx bx-error-circle" style="font-size: 30px; color: #dc2626;"></i>
            </div>
            <h3 style="margin: 0 0 10px; color: #1f2937; font-size: 20px; font-weight: 600;">Confirmer la suppression</h3>
            <p style="margin: 0; color: #6b7280; font-size: 16px; line-height: 1.5;">
                Êtes-vous sûr de vouloir supprimer cette infraction ?<br>
                <strong style="color: #dc2626;">Cette action est irréversible.</strong>
            </p>
        </div>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button id="cancelDelete" style="
                background: #f3f4f6;
                border: 1px solid #d1d5db;
                color: #374151;
                padding: 12px 24px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 14px;
                font-weight: 500;
                transition: all 0.2s;
                min-width: 100px;
            " onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                Annuler
            </button>
            <button id="confirmDelete" style="
                background: #dc2626;
                border: 1px solid #dc2626;
                color: white;
                padding: 12px 24px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 14px;
                font-weight: 500;
                transition: all 0.2s;
                min-width: 100px;
            " onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                <i class="bx bx-trash" style="margin-right: 6px;"></i>Supprimer
            </button>
        </div>
    `;
    
    dialog.appendChild(dialogContent);
    document.body.appendChild(dialog);
    
    // Ajouter l'animation CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes dialogSlideIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
    
    // Gérer les événements
    document.getElementById('cancelDelete').onclick = () => {
        document.body.removeChild(dialog);
        document.head.removeChild(style);
    };
    
    document.getElementById('confirmDelete').onclick = () => {
        // Créer un formulaire temporaire pour la suppression
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../../includes/system-admin/delete-violation.inc.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'fine_id';
        input.value = fineId;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    };
    
    // Fermer en cliquant à l'extérieur
    dialog.onclick = (e) => {
        if (e.target === dialog) {
            document.body.removeChild(dialog);
            document.head.removeChild(style);
        }
    };
}

// Fonction de recherche
function filterTable() {
    const input = document.getElementById('searchLicence');
    const filter = input.value.toUpperCase();
    const table = document.querySelector('table');
    const tr = table.getElementsByTagName('tr');
    
    for (let i = 1; i < tr.length; i++) { // Commencer à 1 pour ignorer l'en-tête
        const td = tr[i].getElementsByTagName('td')[1]; // Index 1 = colonne licence_no
        if (td) {
            const txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = '';
            } else {
                tr[i].style.display = 'none';
            }
        }
    }
}

// Fonction pour effacer la recherche
function clearSearch() {
    document.getElementById('searchLicence').value = '';
    filterTable();
}

// Auto-fill points pour le modal d'édition
document.getElementById('edit_violation_type').addEventListener('change', function() {
    const pointsInput = document.getElementById('edit_points');
    const violationType = this.value;
    
    const pointsMap = {
        'Excès de vitesse': 3,
        'Feu rouge grillé': 4,
        'Stationnement interdit': 1,
        'Conduite sans permis': 6,
        'Téléphone au volant': 3,
        'Non-respect des distances': 2,
        'Dépassement dangereux': 4,
        'Autre': 2
    };
    
    if (pointsMap[violationType]) {
        pointsInput.value = pointsMap[violationType];
    }
});
</script>


