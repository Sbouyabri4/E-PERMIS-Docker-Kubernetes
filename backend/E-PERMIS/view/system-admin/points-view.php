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
                <h1>Gestion des points</h1>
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
            <div class="table table-responsive" style="overflow-x:auto; overflow-y:auto; max-height:500px; -webkit-overflow-scrolling:touch; display:block;">
                <table style="min-width:1000px;width:100%; border-collapse:collapse; white-space:nowrap;">
                    <thead>
                        <tr>
                            <th>Licence No</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Points restants</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT name, email, licence_no, point_balance FROM driver ORDER BY licence_no ASC LIMIT 50");
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td data-label="Licence No">' . htmlspecialchars($row['licence_no']) . '</td>';
                            echo '<td data-label="Nom">' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td data-label="Email">' . htmlspecialchars($row['email']) . '</td>';
                            // Calculer l'affichage correct des points (max 30, pas de valeurs négatives)
                            $points_display = max(0, min(30, $row['point_balance']));
                            echo '<td data-label="Points restants">' . $points_display . '/30</td>';
                            echo '<td data-label="Action">';
                            echo '<form method="post" action="../../includes/system-admin/points-update.inc.php" style="display:inline">';
                            echo '<input type="hidden" name="licence_no" value="' . htmlspecialchars($row['licence_no']) . '">';
                            echo '<input type="number" name="new_points" min="0" max="30" value="' . $points_display . '" style="width:70px"> ';
                            echo '<button class="btn btn-primary" type="submit">Mettre à jour</button>';
                            echo '</form>';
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
// Fonction de recherche pour la table des points
function filterTable() {
    const input = document.getElementById('searchLicence');
    const filter = input.value.toUpperCase();
    const table = document.querySelector('table');
    const tr = table.getElementsByTagName('tr');
    
    for (let i = 1; i < tr.length; i++) { // Commencer à 1 pour ignorer l'en-tête
        const td = tr[i].getElementsByTagName('td')[0]; // Index 0 = colonne licence_no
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

// Améliorer l'expérience utilisateur avec des effets visuels
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchLicence');
    
    // Effet de focus sur la barre de recherche
    searchInput.addEventListener('focus', function() {
        this.style.borderColor = '#007bff';
        this.style.boxShadow = '0 0 0 0.2rem rgba(0, 123, 255, 0.25)';
    });
    
    searchInput.addEventListener('blur', function() {
        this.style.borderColor = '#ced4da';
        this.style.boxShadow = 'none';
    });
    
    // Effet hover sur le bouton effacer
    const clearButton = document.querySelector('.btn-secondary');
    clearButton.addEventListener('mouseenter', function() {
        this.style.background = '#5a6268';
        this.style.borderColor = '#5a6268';
    });
    
    clearButton.addEventListener('mouseleave', function() {
        this.style.background = '#6c757d';
        this.style.borderColor = '#6c757d';
    });
});
</script>

