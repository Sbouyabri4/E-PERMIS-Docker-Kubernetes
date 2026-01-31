<?php
include_once("sa-dbh.inc.php");
include_once("sa-head.php");
include_once("sa-sidebar.php");
include_once("sa-navbar.php");

// Inclure les fonctions du tableau de bord
require_once(__DIR__ . '/../../functions/dashboard.func.php');

// Récupérer les statistiques réelles
$stats = getDashboardStats($con);
$weekly_stats = getWeeklyStats($con);
?>

<section class="home-section">
    <div class="content">
        <div class="title-bar">
            <div class="heading">
                <h1>📊 Tableau de Bord - Métriques de Performance</h1>
            </div>
            <div class="action-buttons">
                <button type="button" class="btn btn-primary" onclick="refreshStats()">
                    <i class='bx bx-refresh'></i> Actualiser
                </button>
            </div>
        </div>

        <!-- Statut du système -->
        <div class="system-status">
            <div class="status-indicator <?php echo $stats['system_status'] === 'OPÉRATIONNEL' ? 'status-ok' : 'status-error'; ?>">
                <i class='bx <?php echo $stats['system_status'] === 'OPÉRATIONNISATION' ? 'bx-check-circle' : 'bx-error-circle'; ?>'></i>
                <span>Système <?php echo $stats['system_status']; ?></span>
            </div>
            <div class="last-update">
                Dernière mise à jour : <?php echo $stats['last_update']; ?>
            </div>
        </div>

        <!-- Métriques principales -->
        <div class="dashboard-grid">
            <!-- Performance -->
            <div class="metric-card performance">
                <div class="metric-icon">⚡</div>
                <h3>Performance</h3>
                <div class="metric-value"><?php echo $stats['avg_response_time']; ?>s</div>
                <div class="metric-label">Temps de réponse moyen</div>
                <div class="metric-sub">Disponibilité : <?php echo $stats['availability']; ?></div>
            </div>

            <!-- Utilisateurs actifs -->
            <div class="metric-card users">
                <div class="metric-icon">👥</div>
                <h3>Utilisateurs</h3>
                <div class="metric-value"><?php echo $stats['active_users']; ?></div>
                <div class="metric-label">Actifs (7 derniers jours)</div>
                <div class="metric-sub">Total : <?php echo $stats['total_citizens']; ?> citoyens</div>
            </div>

            <!-- Infractions -->
            <div class="metric-card violations">
                <div class="metric-icon">📋</div>
                <h3>Infractions</h3>
                <div class="metric-value"><?php echo $stats['total_violations']; ?></div>
                <div class="metric-label">Total enregistrées</div>
                <div class="metric-sub">Aujourd'hui : <?php echo $stats['violations_today']; ?></div>
            </div>

            <!-- Renouvellements -->
            <div class="metric-card renewals">
                <div class="metric-icon">🔄</div>
                <h3>Renouvellements</h3>
                <div class="metric-value"><?php echo $stats['pending_renewals']; ?></div>
                <div class="metric-label">En attente</div>
                <div class="metric-sub">Approuvés ce mois : <?php echo $stats['approved_renewals_month']; ?></div>
            </div>

            <!-- Notifications -->
            <div class="metric-card notifications">
                <div class="metric-icon">📧</div>
                <h3>Notifications</h3>
                <div class="metric-value"><?php echo $stats['emails_sent_today']; ?></div>
                <div class="metric-label">Emails envoyés aujourd'hui</div>
                <div class="metric-sub">Système automatique</div>
            </div>

            <!-- Base de données -->
            <div class="metric-card database">
                <div class="metric-icon">🗄️</div>
                <h3>Base de Données</h3>
                <div class="metric-value"><?php echo $stats['db_connections']; ?></div>
                <div class="metric-label">Connexions actives</div>
                <div class="metric-sub">Conducteurs : <?php echo $stats['total_drivers']; ?></div>
            </div>

            <!-- Points moyens -->
            <div class="metric-card points">
                <div class="metric-icon">⭐</div>
                <h3>Points Moyens</h3>
                <div class="metric-value"><?php echo $stats['avg_points_per_citizen']; ?></div>
                <div class="metric-label">Par citoyen</div>
                <div class="metric-sub">Sur 30 points max</div>
            </div>

            <!-- Statut des violations -->
            <div class="metric-card status">
                <div class="metric-icon">📊</div>
                <h3>Statut Violations</h3>
                <div class="status-breakdown">
                    <?php foreach ($stats['violation_status'] as $status => $count): ?>
                        <div class="status-item">
                            <span class="status-name"><?php echo ucfirst($status); ?></span>
                            <span class="status-count"><?php echo $count; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Graphique des 7 derniers jours -->
        <div class="charts-section">
            <div class="chart-card">
                <h3>📈 Activité des 7 derniers jours</h3>
                <div class="chart-container">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top violations -->
        <?php if (!empty($stats['top_violations'])): ?>
        <div class="top-violations">
            <h3>🏆 Top 3 des Types d'Infractions</h3>
            <div class="violations-list">
                <?php foreach ($stats['top_violations'] as $index => $violation): ?>
                    <div class="violation-item">
                        <div class="violation-rank"><?php echo $index + 1; ?>.</div>
                        <div class="violation-info">
                            <div class="violation-type"><?php echo htmlspecialchars($violation['type']); ?></div>
                            <div class="violation-count"><?php echo $violation['count']; ?> occurrences</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Correction du scroll */
.home-section {
    overflow-y: auto !important;
    height: 100vh !important;
}

.content {
    padding-bottom: 50px !important;
    min-height: calc(100vh - 100px) !important;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.metric-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
    border-left: 5px solid;
}

.metric-card:hover {
    transform: translateY(-5px);
}

.metric-card.performance { border-left-color: #FF6B6B; }
.metric-card.users { border-left-color: #4ECDC4; }
.metric-card.violations { border-left-color: #45B7D1; }
.metric-card.renewals { border-left-color: #96CEB4; }
.metric-card.notifications { border-left-color: #FFEAA7; }
.metric-card.database { border-left-color: #DDA0DD; }
.metric-card.points { border-left-color: #98D8C8; }
.metric-card.status { border-left-color: #F7DC6F; }

.metric-icon {
    font-size: 2.5em;
    margin-bottom: 10px;
}

.metric-card h3 {
    color: #333;
    margin: 0 0 15px 0;
    font-size: 1.1em;
    font-weight: 600;
}

.metric-value {
    font-size: 2.8em;
    font-weight: bold;
    color: #2E86AB;
    margin: 10px 0;
    line-height: 1;
}

.metric-label {
    color: #666;
    font-size: 0.95em;
    margin-bottom: 5px;
}

.metric-sub {
    color: #999;
    font-size: 0.85em;
}

.system-status {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.status-indicator.status-ok {
    color: #27AE60;
}

.status-indicator.status-error {
    color: #E74C3C;
}

.last-update {
    color: #666;
    font-size: 0.9em;
}

.charts-section {
    margin: 30px 0;
}

.chart-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.chart-card h3 {
    margin: 0 0 20px 0;
    color: #333;
}

.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
}

/* Assurer que tout le contenu est visible */
.top-violations {
    margin-bottom: 50px;
}

/* Scrollbar personnalisée */
.home-section::-webkit-scrollbar {
    width: 8px;
}

.home-section::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.home-section::-webkit-scrollbar-thumb {
    background: #2E86AB;
    border-radius: 10px;
}

.home-section::-webkit-scrollbar-thumb:hover {
    background: #1e5f7a;
}

.status-breakdown {
    text-align: left;
}

.status-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

.status-item:last-child {
    border-bottom: none;
}

.status-name {
    color: #666;
    font-size: 0.9em;
}

.status-count {
    font-weight: bold;
    color: #2E86AB;
}

.top-violations {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin: 20px 0;
}

.top-violations h3 {
    margin: 0 0 20px 0;
    color: #333;
}

.violations-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.violation-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.violation-rank {
    background: #2E86AB;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.violation-type {
    font-weight: 600;
    color: #333;
}

.violation-count {
    color: #666;
    font-size: 0.9em;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #2E86AB;
    color: white;
}

.btn-primary:hover {
    background: #1e5f7a;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Données pour le graphique hebdomadaire
const weeklyData = <?php echo json_encode($weekly_stats); ?>;

// Créer le graphique des 7 derniers jours
const ctx = document.getElementById('weeklyChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: weeklyData.map(item => item.date),
        datasets: [{
            label: 'Infractions',
            data: weeklyData.map(item => item.violations),
            borderColor: '#FF6B6B',
            backgroundColor: 'rgba(255, 107, 107, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Connexions',
            data: weeklyData.map(item => item.connections),
            borderColor: '#4ECDC4',
            backgroundColor: 'rgba(78, 205, 196, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            },
            x: {
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            }
        },
        plugins: {
            legend: {
                position: 'top',
            }
        }
    }
});

// Fonction pour actualiser les statistiques
function refreshStats() {
    location.reload();
}

// Actualisation automatique toutes les 5 minutes
setTimeout(() => {
    location.reload();
}, 300000);
</script>
