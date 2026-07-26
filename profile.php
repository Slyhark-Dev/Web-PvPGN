<?php
require_once("config.php");

// Obtener username de la URL
$username = isset($_GET['acct_username']) ? sanitizeInput($_GET['acct_username']) : 'Unknown';
$page_title = $username;

// Crear conexión
$conn = getDBConnection();

// Query principal
$sql = "SELECT 
            $db_bnet.acct_username, 
            $db_record.W3XP_solo_rank, 
            $db_record.W3XP_solo_level,
            $db_record.W3XP_userselected_icon, 
            $db_record.W3XP_solo_xp, 
            $db_record.W3XP_solo_wins, 
            $db_record.W3XP_solo_losses,
            $db_record.W3XP_random_losses,
            $db_record.W3XP_nightelves_losses,
            $db_record.W3XP_undead_losses,
            $db_record.W3XP_humans_losses,
            $db_record.W3XP_orcs_losses,
            $db_record.W3XP_random_wins,
            $db_record.W3XP_nightelves_wins,
            $db_record.W3XP_undead_wins,
            $db_record.W3XP_humans_wins,
            $db_record.W3XP_orcs_wins,
            $db_record.W3XP_demons_wins
        FROM $db_bnet 
        LEFT JOIN $db_record ON $db_bnet.uid = $db_record.uid
        WHERE $db_bnet.acct_username = '$username'";

$result = $conn->query($sql);

// Variables por defecto
$rank = 'N/A';
$level = 0;
$icon = 'MUH1';
$exp = 0;
$wins = 0;
$losses = 0;
$found = false;

// Datos de razas
$races = array(
    'Random' => array('wins' => 0, 'losses' => 0),
    'Human' => array('wins' => 0, 'losses' => 0),
    'Orc' => array('wins' => 0, 'losses' => 0),
    'Undead' => array('wins' => 0, 'losses' => 0),
    'Night Elf' => array('wins' => 0, 'losses' => 0),
    'Tournament' => array('wins' => 0, 'losses' => 0)
);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $found = true;
    
    $rank = $row['W3XP_solo_rank'] ?: 'N/A';
    $level = $row['W3XP_solo_level'] ?: 0;
    $icon = $row['W3XP_userselected_icon'] ?: 'WAR3X';
    $exp = $row['W3XP_solo_xp'] ?: 0;
    $wins = $row['W3XP_solo_wins'] ?: 0;
    $losses = $row['W3XP_solo_losses'] ?: 0;
    
    $races['Random']['wins'] = $row['W3XP_random_wins'] ?: 0;
    $races['Random']['losses'] = $row['W3XP_random_losses'] ?: 0;
    $races['Human']['wins'] = $row['W3XP_humans_wins'] ?: 0;
    $races['Human']['losses'] = $row['W3XP_humans_losses'] ?: 0;
    $races['Orc']['wins'] = $row['W3XP_orcs_wins'] ?: 0;
    $races['Orc']['losses'] = $row['W3XP_orcs_losses'] ?: 0;
    $races['Undead']['wins'] = $row['W3XP_undead_wins'] ?: 0;
    $races['Undead']['losses'] = $row['W3XP_undead_losses'] ?: 0;
    $races['Night Elf']['wins'] = $row['W3XP_nightelves_wins'] ?: 0;
    $races['Night Elf']['losses'] = $row['W3XP_nightelves_losses'] ?: 0;
    $races['Tournament']['wins'] = $row['W3XP_demons_wins'] ?: 0;
    $races['Tournament']['losses'] = 0;
}

// Calcular totales
$total_wins = 0;
$total_losses = 0;
foreach ($races as $race_data) {
    $total_wins += $race_data['wins'];
    $total_losses += $race_data['losses'];
}

// Calcular progreso de EXP
$exp_progress = getExpProgress($exp, $level);

$conn->close();

require_once("header.php");
?>

<div style="max-width:900px; margin:0 auto;">
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?php echo $homepage; ?>">Ladders Home</a>
    <span class="breadcrumb-separator">></span>
    <a href="<?php echo $homepage; ?>W3XP_solo_entry">Solo</a>
    <span class="breadcrumb-separator">></span>
    <strong><?php echo $username; ?></strong>
</div>

<?php if ($found): ?>
    <div class="profile-container">
        
        <!-- Header del Perfil -->
        <div class="card">
            <div class="profile-header">
                <div>
                    <img src="<?php echo $portraits_path . $icon . '.gif'; ?>" 
                         alt="<?php echo $username; ?>" 
                         class="profile-portrait"
                         onerror="this.src='<?php echo $portraits_path; ?>WAR3X.gif'">
                </div>
                <div class="profile-info">
                    <div class="profile-username"><?php echo $username; ?></div>
                    <div class="profile-rank">
                        <?php 
                        if ($rank !== 'N/A') {
                            echo 'Rank: ' . $rank . '<sup>' . getRankSuffix($rank) . '</sup>';
                        } else {
                            echo 'Unranked';
                        }
                        ?>
                    </div>
                    <div class="mt-2" style="font-size: 1.1rem; color: #6c757d;">
                        Level <strong><?php echo $level; ?></strong>
                    </div>
                </div>
            </div>

            <!-- Barra de Experiencia -->
            <div class="exp-container">
                <div class="exp-header">
                    <span>Experience Progress</span>
                    <span><?php echo formatNumber($exp); ?> XP</span>
                </div>
                <div class="exp-bar-wrapper">
                    <div class="exp-bar-fill" style="width: <?php echo $exp_progress; ?>%;">
                        <span class="exp-bar-text"><?php echo number_format($exp_progress, 1); ?>%</span>
                    </div>
                </div>
                <div class="level-indicator">
                    <span><?php echo $level > 0 ? 'Level ' . ($level - 1) : '—'; ?></span>
                    <span><strong>Level <?php echo $level; ?></strong></span>
                    <span>Level <?php echo $level + 1; ?></span>
                </div>
            </div>
        </div>

        <!-- Estadísticas Generales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Wins</div>
                <div class="stat-value wins"><?php echo formatNumber($total_wins); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Losses</div>
                <div class="stat-value losses"><?php echo formatNumber($total_losses); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Win Rate</div>
                <div class="stat-value">
                    <?php echo number_format(getWinPercentage($total_wins, $total_losses), 1); ?>%
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Games</div>
                <div class="stat-value"><?php echo formatNumber($total_wins + $total_losses); ?></div>
            </div>
        </div>

        <!-- Play History -->
        <div class="card">
            <h2 class="card-header">Play History by Race</h2>
            <table class="race-stats-table">
                <thead>
                    <tr>
                        <th>Race</th>
                        <th style="text-align: center;">Wins</th>
                        <th style="text-align: center;">Losses</th>
                        <th style="text-align: center;">Win %</th>
                        <th style="text-align: center;">Games</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($races as $race_name => $race_data): ?>
                        <?php 
                        $race_wins = $race_data['wins'];
                        $race_losses = $race_data['losses'];
                        $race_total = $race_wins + $race_losses;
                        $race_winrate = getWinPercentage($race_wins, $race_losses);
                        ?>
                        <?php if ($race_total > 0): ?>
                            <tr>
                                <td><strong><?php echo $race_name; ?></strong></td>
                                <td style="text-align: center;" class="text-success">
                                    <?php echo $race_wins; ?>
                                </td>
                                <td style="text-align: center;" class="text-danger">
                                    <?php echo $race_losses; ?>
                                </td>
                                <td style="text-align: center;" class="win-percentage">
                                    <?php echo $race_winrate; ?>%
                                </td>
                                <td style="text-align: center;">
                                    <?php echo $race_total; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <!-- Total Row -->
                    <tr style="background-color: rgba(10, 20, 35, 0.8); font-weight: 600; color: #daa520;">
                        <td><strong>TOTAL</strong></td>
                        <td style="text-align: center;" class="text-success">
                            <?php echo $total_wins; ?>
                        </td>
                        <td style="text-align: center;" class="text-danger">
                            <?php echo $total_losses; ?>
                        </td>
                        <td style="text-align: center;" class="win-percentage">
                            <?php echo number_format(getWinPercentage($total_wins, $total_losses), 1); ?>%
                        </td>
                        <td style="text-align: center;">
                            <?php echo $total_wins + $total_losses; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
<?php else: ?>
    <div class="card text-center" style="padding: 3rem;">
        <h2 style="color: #e74c3c; margin-bottom: 1rem;">Player Not Found</h2>
        <p class="text-muted">The player "<?php echo $username; ?>" could not be found in the database.</p>
        <div class="mt-3">
            <a href="<?php echo $homepage; ?>W3XP_solo_entry" class="btn-search">Return to Ladders</a>
        </div>
    </div>
<?php endif; ?>
</div>

<?php require_once("footer.php"); ?>
