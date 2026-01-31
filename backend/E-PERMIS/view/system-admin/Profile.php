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
                <h1>Profile</h1>
            </div>
        </div>

        <div class="container">
            <div class="table">
                <table>
                    <tbody>
                        <tr>
                            <th>Email</th>
                            <td><?php echo isset($_SESSION['admin_email']) ? htmlspecialchars($_SESSION['admin_email']) : ''; ?></td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td><?php echo isset($_SESSION['admin_user_role']) ? htmlspecialchars($_SESSION['admin_user_role']) : ''; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>




