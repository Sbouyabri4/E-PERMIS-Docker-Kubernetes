<!-- Not optimized -->

<?php 
include_once("sa-dbh.inc.php");
include_once("sa-head.php");
require_once(__DIR__ . '/../../config/paths.php');
?>

<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<div class="sidebar">
    <div class="logo" style="display: flex; align-items: center; padding: 10px 0;">
        <i class='bx bx-menu' style="margin-right: 5px;"></i>
        <a href="sa-home.php">
            <img src="../../public/img/Epermis_Logo.png" alt="E-Permis" style="height: 90px !important; width: auto !important; min-width: 150px; background: transparent; border: none; outline: none; object-fit: contain;">
        </a>
    </div>

    <ul class="nav-links">
        <li <?php if ($current_page == 'sa-home.php') {
                echo 'class="current"';
            } ?>>
            <a href="sa-home.php">
                <i class='bx bx-grid-alt'></i>
                <span class="link_name">Accueil</span>
                <ul class="sub-menu blank">
                    <li><a class="link_name">Accueil</a></li>
                </ul>
            </a>
        </li>

        <li <?php if ($current_page == 'dashboard.php') {
                echo 'class="current"';
            } ?>>
            <a href="dashboard.php">
                <i class='bx bx-bar-chart-alt-2'></i>
                <span class="link_name">Tableau de Bord</span>
                <ul class="sub-menu blank">
                    <li><a class="link_name">Tableau de Bord</a></li>
                </ul>
            </a>
        </li>

        <li <?php if ($current_page == 'violations-view.php') {
                echo 'class="current"';
            } ?>>
            <a href="violations-view.php">
                <i class='bx bx-error-circle'></i>
                <span class="link_name">Infractions</span>
                <ul class="sub-menu blank">
                    <li><a class="link_name">Infractions</a></li>
                </ul>
            </a>
        </li>

        <li <?php if ($current_page == 'renewals-view.php') {
                echo 'class="current"';
            } ?>>
            <a href="renewals-view.php">
                <i class='bx bx-refresh'></i>
                <span class="link_name">Renouvellements</span>
                <ul class="sub-menu blank">
                    <li><a class="link_name">Renouvellements</a></li>
                </ul>
            </a>
        </li>

        <li <?php if ($current_page == 'points-view.php') {
                echo 'class="current"';
            } ?>>
            <a href="points-view.php">
                <i class='bx bx-target-lock'></i>
                <span class="link_name">Points</span>
                <ul class="sub-menu blank">
                    <li><a class="link_name">Points</a></li>
                </ul>
            </a>
        </li>

        

        <li>
            <div class="iocn-link">
                <a href="Profile.php">
                    <i class='bx bx-user'></i>
                    <span class="link_name">Profile</span>
                </a>
                <i class='bx bxs-chevron-down arrow'></i>
            </div>
            <ul class="sub-menu">
                <li><a class="link_name" href="Profile.php">Profile</a></li>
                <li><a href="#">Change Details </a></li>
            </ul>
        </li>

        <li>
            <div class="profile-details">
                <!-- <div class="profile-content">
                        <img src="image/profile.jpg" alt="profileImg">
                    </div> -->
                <div class="name-job">
                    <div class="profile_name">
                        <?php echo isset($_SESSION['admin_user_role']) ? htmlspecialchars($_SESSION['admin_user_role']) : 'System Admin'; ?>
                    </div>
                    <div class="job">
                        <?php echo isset($_SESSION['admin_email']) ? htmlspecialchars($_SESSION['admin_email']) : ''; ?>
                    </div>
                </div>
                <a href="logout.php"><i class='bx bx-log-out'></i></a>
            </div>
        </li>
    </ul>
</div>

<script src="<?php echo url('/public/js/sidebar.js'); ?>"></script>