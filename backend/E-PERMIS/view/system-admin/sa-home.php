<!-- Not optimized -->

<?php
include_once("sa-dbh.inc.php");
include_once("sa-head.php");
include_once("sa-sidebar.php");
include_once("sa-navbar.php");
?>

<section class="home-section">
    <?php // Dashboard avec quelques indicateurs utiles ?>
    <div class="container" style="padding: 24px;">
        <h2>Overview</h2>
        <p>Bienvenue, <?php echo isset($_SESSION['admin_email']) ? htmlspecialchars($_SESSION['admin_email']) : 'Admin'; ?>. Voici un aperçu rapide du système.</p>

        <?php
        // Petits indicateurs
        $count_fines = 0; $count_drivers = 0;
        if (isset($con)) {
            $res = mysqli_query($con, "SELECT COUNT(*) AS c FROM fine");
            if ($res) { $row = mysqli_fetch_assoc($res); $count_fines = (int)$row['c']; }
            $res = mysqli_query($con, "SELECT COUNT(*) AS c FROM driver");
            if ($res) { $row = mysqli_fetch_assoc($res); $count_drivers = (int)$row['c']; }
        }
        ?>

        <div class="cards" style="display:flex; gap:16px; flex-wrap:wrap; margin-top:16px;">
            <div class="card" style="flex:1 1 220px; border:1px solid #e1e1e1; border-radius:8px; padding:16px;">
                <h3 style="margin:0 0 8px;">Infractions</h3>
                <div style="font-size:28px; font-weight:700;"><?php echo $count_fines; ?></div>
                <div style="color:#666;">Nombre total d'infractions enregistrées</div>
            </div>
            <div class="card" style="flex:1 1 220px; border:1px solid #e1e1e1; border-radius:8px; padding:16px;">
                <h3 style="margin:0 0 8px;">Conducteurs</h3>
                <div style="font-size:28px; font-weight:700;"><?php echo $count_drivers; ?></div>
                <div style="color:#666;">Profils de conducteurs</div>
            </div>
        </div>

        <div style="margin-top:24px; line-height:1.6; color:#333;">
            <h3 style="margin:0 0 8px;">Conseils rapides</h3>
            <ul style="margin:0 0 0 18px; padding:0;">
                <li>Utilisez l'onglet <strong>Violations</strong> pour consulter l'historique des infractions.</li>
                <li>Gérez les <strong>Renouvellements</strong> pour mettre à jour les dates d'expiration des permis.</li>
                <li>Mettez à jour les <strong>Points</strong> après une infraction via le bouton dédié.</li>
            </ul>
        </div>
    </div>
</section>