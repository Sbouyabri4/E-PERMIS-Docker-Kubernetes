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
                <h1>Demandes de renouvellement</h1>
            </div>
        </div>

        <div class="container">
            <?php if (isset($_GET['success']) && $_GET['success'] == 'renewal_approved'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <strong>Succès !</strong> Le permis a été renouvelé avec succès. L'utilisateur recevra une notification.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Erreur !</strong> <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="table table-responsive" style="overflow-x:auto; overflow-y:auto; max-height:500px; -webkit-overflow-scrolling:touch; display:block;">
                <table style="min-width:1400px;width:100%; border-collapse:collapse; white-space:nowrap;">
                    <thead>
                        <tr>
                            <th>Licence No</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Date expiration actuelle</th>
                            <th>Raison</th>
                            <th>Demande de renouvellement</th>
                            <th>Statut</th>
                            <th>Nouvelle date</th>
                            <th>Date Déplacement</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT d.licence_no, d.name, d.email, d.current_expiry_date, 
                                       d.renewal_requested, d.renewal_status, d.renewal_request_date, d.new_expiry_date,
                                       d.renewal_reason, d.renewal_comments, d.pickup_date
                                FROM driver d 
                                WHERE d.renewal_requested = 'yes' AND (d.renewal_status = 'requested' OR d.renewal_status = 'approved' OR d.renewal_status = 'rejected')
                                ORDER BY d.renewal_request_date DESC LIMIT 100";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            $lic = $row['licence_no'];
                            $formId = 'renew_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $lic);
                            echo '<tr>';
                            echo '<td data-label="Licence No">' . htmlspecialchars($lic) . '</td>';
                            echo '<td data-label="Nom">' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td data-label="Email">' . htmlspecialchars($row['email']) . '</td>';
                            $current = $row['current_expiry_date'] ? htmlspecialchars($row['current_expiry_date']) : 'Non renseignée';
                            echo '<td data-label="Date expiration actuelle">';
                            if ($current && $current !== 'Non renseignée') {
                                echo '<span class="badge badge-info">' . $current . '</span>';
                            } else {
                                echo '<span class="text-muted">Non renseignée</span>';
                            }
                            echo '</td>';
                            
                            // Colonne "Raison"
                            $renewal_reason = $row['renewal_reason'] ?? '';
                            $reason_text = '';
                            switch($renewal_reason) {
                                case 'expiration':
                                    $reason_text = 'Expiration proche';
                                    break;
                                case 'lost':
                                    $reason_text = 'Permis perdu/volé';
                                    break;
                                case 'damaged':
                                    $reason_text = 'Permis endommagé';
                                    break;
                                case 'address_change':
                                    $reason_text = 'Changement d\'adresse';
                                    break;
                                case 'other':
                                    $reason_text = 'Autre';
                                    break;
                                default:
                                    $reason_text = 'Non spécifiée';
                                    break;
                            }
                            echo '<td data-label="Raison"><span class="badge badge-info">' . $reason_text . '</span></td>';
                            
                            // Colonne "Demande de renouvellement"
                            $renewal_requested = $row['renewal_requested'] ?? 'no';
                            if ($renewal_requested == 'yes') {
                                echo '<td data-label="Demande de renouvellement"><span class="badge badge-success">Oui</span></td>';
                            } else {
                                echo '<td data-label="Demande de renouvellement"><span class="badge badge-secondary">Non</span></td>';
                            }
                            
                            // Colonne "Statut"
                            $renewal_status = $row['renewal_status'] ?? 'none';
                            $status_class = '';
                            $status_text = '';
                            switch($renewal_status) {
                                case 'requested':
                                    $status_class = 'badge-warning';
                                    $status_text = 'En attente';
                                    break;
                                case 'approved':
                                    $status_class = 'badge-success';
                                    $status_text = 'Approuvé';
                                    break;
                                case 'rejected':
                                    $status_class = 'badge-danger';
                                    $status_text = 'Rejeté';
                                    break;
                                default:
                                    $status_class = 'badge-secondary';
                                    $status_text = 'Aucune';
                                    break;
                            }
                            echo '<td data-label="Statut"><span class="badge ' . $status_class . '">' . $status_text . '</span></td>';
                            
                            echo '<td data-label="Nouvelle date">';
                            if ($renewal_requested == 'yes' && $renewal_status == 'requested') {
                                // Seule la raison "expiration proche" permet de modifier la date
                                if ($renewal_reason == 'expiration') {
                                    echo '<input type="date" name="new_expiry" form="' . $formId . '" required />';
                                } else {
                                    // Tous les autres cas : calendrier bloqué et vide
                                    echo '<input type="date" name="new_expiry" form="' . $formId . '" readonly style="background-color: #f8f9fa; cursor: not-allowed;" />';
                                }
                            } else {
                                echo '<span class="text-muted">-</span>';
                            }
                            echo '</td>';
                            
                            // Colonne "Date Déplacement"
                            echo '<td data-label="Date Déplacement">';
                            if ($renewal_requested == 'yes' && $renewal_status == 'requested') {
                                echo '<input type="date" name="pickup_date" form="' . $formId . '" required />';
                            } else {
                                echo '<span class="text-muted">-</span>';
                            }
                            echo '</td>';
                            
                            echo '<td data-label="Action">';
                            if ($renewal_requested == 'yes' && $renewal_status == 'requested') {
                                echo '<div style="display: flex; align-items: center; gap: 8px;">';
                                
                                // Bouton Valider (icône verte avec texte)
                                echo '<form id="' . $formId . '" method="post" action="../../includes/system-admin/renewal-approve.inc.php" style="display:inline">';
                                echo '<input type="hidden" name="licence_no" value="' . htmlspecialchars($lic) . '">';
                                echo '<input type="hidden" name="new_expiry" id="new_expiry_' . $lic . '">';
                                echo '<input type="hidden" name="pickup_date" id="pickup_date_' . $lic . '">';
                                echo '<button class="btn btn-success" type="submit" title="Approuver le renouvellement" onclick="submitRenewal(\'' . $lic . '\')" style="padding: 6px 12px; border-radius: 4px; border: none; background-color: #28a745; color: white; cursor: pointer; font-size: 12px;">';
                                echo '<i class="fas fa-check" style="margin-right: 4px;"></i>Valider';
                                echo '</button>';
                                echo '</form>';
                                
                                // Bouton Rejeter (icône rouge avec texte)
                                echo '<form method="post" action="../../includes/system-admin/renewal-reject.inc.php" style="display:inline;">';
                                echo '<input type="hidden" name="licence_no" value="' . htmlspecialchars($lic) . '">';
                                echo '<button class="btn btn-danger" type="submit" title="Rejeter la demande" style="padding: 6px 12px; border-radius: 4px; border: none; background-color: #dc3545; color: white; cursor: pointer; font-size: 12px;">';
                                echo '<i class="fas fa-times" style="margin-right: 4px;"></i>Rejeter';
                                echo '</button>';
                                echo '</form>';
                                
                                echo '</div>';
                            } elseif ($renewal_status == 'approved') {
                                echo '<span class="text-success"><i class="fas fa-check"></i> Renouvelé</span>';
                            } elseif ($renewal_status == 'rejected') {
                                echo '<span class="text-danger"><i class="fas fa-times"></i> Rejeté</span>';
                            } else {
                                echo '<span class="text-muted">Aucune demande</span>';
                            }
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

<script>
function submitRenewal(licenceNo) {
    // Récupérer les valeurs des champs de date dans la même ligne
    const row = event.target.closest('tr');
    const newExpiryInput = row.querySelector('input[name="new_expiry"]');
    const pickupDateInput = row.querySelector('input[name="pickup_date"]');
    
    // Vérifier seulement la date de déplacement (obligatoire)
    if (!pickupDateInput || !pickupDateInput.value) {
        alert('Veuillez remplir la date de déplacement');
        return false;
    }
    
    // Remplir les champs cachés
    // Pour new_expiry : si vide, laisser vide (le serveur gérera)
    document.getElementById('new_expiry_' + licenceNo).value = newExpiryInput ? newExpiryInput.value : '';
    document.getElementById('pickup_date_' + licenceNo).value = pickupDateInput.value;
    
    // Confirmer l'action
    if (confirm('Êtes-vous sûr de vouloir approuver cette demande de renouvellement ?')) {
        return true;
    } else {
        return false;
    }
}
</script>


