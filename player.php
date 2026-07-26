<?php
require_once("config.php");
require_once("geoiploc.php");

// Obtener el nombre del jugador de la URL
$player_name = isset($_GET['name']) ? sanitizeInput($_GET['name']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : 'rank';

if (empty($player_name)) {
    header("Location: " . $homepage . "champions");
    exit;
}

// Fórmula de LEVEL (debe ser igual a champions.php)
$level_formula_wins = 2;
$level_formula_losses = 1;
$level_formula_draws = 0.5;

// Crear conexión
$conn = getDBConnection();
$conn->select_db("ghostmele1");

// Query para obtener los datos del jugador
$sql = "SELECT 
            w3mmd_stats.name,
            w3mmd_stats.category,
            MAX(w3mmd_stats.total_games) as total_games,
            MAX(w3mmd_stats.wins) as wins,
            MAX(w3mmd_stats.losses) as losses,
            MAX(w3mmd_stats.draws) as draws,
            MAX(w3mmd_stats.leaves) as leaves,
            MAX(w3mmd_stats.mmr) as mmr,
            MAX(w3mmd_stats.peak_mmr) as peak_mmr,
            ((MAX(w3mmd_stats.wins) * $level_formula_wins) + (MAX(w3mmd_stats.losses) * $level_formula_losses) + (MAX(w3mmd_stats.draws) * $level_formula_draws)) as level,
            first_ip.ip as player_ip
        FROM w3mmd_stats 
        LEFT JOIN (
            SELECT gp1.name, gp1.ip
            FROM gameplayers gp1
            INNER JOIN (
                SELECT name, MIN(id) as first_id
                FROM gameplayers
                GROUP BY name
            ) gp2 ON gp1.name = gp2.name AND gp1.id = gp2.first_id
        ) as first_ip ON w3mmd_stats.name = first_ip.name
        WHERE w3mmd_stats.name = '$player_name' 
        AND w3mmd_stats.category = '$category'
        GROUP BY w3mmd_stats.name
        LIMIT 1";

$result = $conn->query($sql);

$found = false;
$player_data = null;

if ($result && $result->num_rows > 0) {
    $player_data = $result->fetch_assoc();
    $found = true;
}

// Función para obtener tier según MMR
function getRaceIcon($mmr) {
    if ($mmr < 1000) return 'tier1';
    elseif ($mmr < 1150) return 'tier2';
    elseif ($mmr < 1300) return 'tier3';
    elseif ($mmr < 1450) return 'tier4';
    elseif ($mmr < 1600) return 'tier5';
    elseif ($mmr < 1750) return 'tier6';
    elseif ($mmr < 1900) return 'tier7';
    elseif ($mmr < 2050) return 'tier8';
    else return 'tier9';
}

// Calcular nivel siguiente
function getNextLevelXP($current_level, $formula_wins, $formula_losses, $formula_draws) {
    // Nivel siguiente requiere 10 juegos más (ajustable)
    return ($current_level + 1) * 10;
}

$page_title = "Player Profile - " . htmlspecialchars($player_name);
require_once("header.php");
?>

<div style="max-width:900px; margin:0 auto;">
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?php echo $ladderroot; ?>">Ladders Home</a>
    <span class="breadcrumb-separator">></span>
    <a href="<?php echo $homepage; ?>champions?category=<?php echo urlencode($category); ?>">Champions</a>
    <span class="breadcrumb-separator">></span>
    <strong><?php echo htmlspecialchars($player_name); ?></strong>
</div>

<?php if ($found): ?>
    <?php
    // Extraer datos
    $wins = $player_data['wins'] ?? 0;
    $losses = $player_data['losses'] ?? 0;
    $draws = $player_data['draws'] ?? 0;
    $leaves = $player_data['leaves'] ?? 0;
    $total_games = $player_data['total_games'] ?? 0;
    $mmr = round($player_data['mmr'], 0);
    $peak_mmr = round($player_data['peak_mmr'], 0);
    $level = round($player_data['level'], 1);
    $tier = getRaceIcon($mmr);
    $winrate = getWinPercentage($wins, $losses);
    
    // Obtener bandera
    $ip = $player_data['player_ip'] ?? '';
    if (!empty($ip)) {
        $flagFrom = getCountryFromIP($ip, "code");
    } else {
        $flagFrom = '00';
    }
    
    // Calcular progreso de nivel (simulado)
    $current_level_floor = floor($level);
    $next_level_xp = getNextLevelXP($current_level_floor, $level_formula_wins, $level_formula_losses, $level_formula_draws);
    $exp_progress = (($level - $current_level_floor) * 100);
    ?>

    <div class="profile-container">
        
        <!-- Header del Perfil -->
        <div class="card">
            <div class="profile-header">
                <div>
                    <img src="./assets/profile/logos/<?php echo $tier; ?>.png" 
                         alt="<?php echo htmlspecialchars($player_name); ?>" 
                         class="player-portrait"
                         onerror="this.src='./assets/profile/logos/tier1.png'">
                </div>
                <div class="profile-info">
                    <div class="profile-username">
                        <?php echo htmlspecialchars($player_name); ?>
                        <img src="./assets/images/flagsMedium/<?php echo $flagFrom; ?>.png" 
                             width="32" 
                             height="24" 
                             alt="<?php echo $flagFrom; ?>" 
                             style="margin-left: 10px; vertical-align: middle;">
                    </div>
                    <div class="profile-rank">
                        <?php echo strtoupper($category); ?> Category
                    </div>
                    <div class="mt-2" style="font-size: 1.1rem; color: #6c757d;">
                        Level <strong><?php echo $level; ?></strong>
                    </div>
                </div>
            </div>

            <!-- Barra de Experiencia (Progreso de Nivel) -->
            <div class="exp-container">
                <div class="exp-header">
                    <span>Level Progress</span>
                    <span>Level <?php echo floor($level); ?> → <?php echo floor($level) + 1; ?></span>
                </div>
                <div class="exp-bar-wrapper">
                    <div class="exp-bar-fill" style="width: <?php echo $exp_progress; ?>%;">
                        <span class="exp-bar-text"><?php echo number_format($exp_progress, 1); ?>%</span>
                    </div>
                </div>
                <div class="level-indicator">
                    <span><?php echo floor($level) > 0 ? 'Level ' . (floor($level) - 1) : '—'; ?></span>
                    <span><strong>Level <?php echo floor($level); ?></strong></span>
                    <span>Level <?php echo floor($level) + 1; ?></span>
                </div>
            </div>
        </div>

        <!-- Estadísticas Generales (incluyendo MMR y Peak MMR) -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">MMR</div>
                <div class="stat-value" style="color: #daa520;"><?php echo formatNumber($mmr); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Peak MMR</div>
                <div class="stat-value" style="color: #ff9800;"><?php echo formatNumber($peak_mmr); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Win Rate</div>
                <div class="stat-value">
                    <?php echo $winrate; ?>%
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Games</div>
                <div class="stat-value"><?php echo formatNumber($total_games); ?></div>
            </div>
        </div>

        <!-- Segunda fila de estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Wins</div>
                <div class="stat-value wins"><?php echo formatNumber($wins); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Losses</div>
                <div class="stat-value losses"><?php echo formatNumber($losses); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Leavers</div>
                <div class="stat-value" style="color: #ff9800;"><?php echo formatNumber($leaves); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Draws</div>
                <div class="stat-value" style="color: #9e9e9e;"><?php echo formatNumber($draws); ?></div>
            </div>
        </div>

        <!-- Últimas Partidas Jugadas -->
        <div class="card">
            <h2 class="card-header">Game Statistics - Match History</h2>
            <?php
            // Sistema de paginación
            $games_per_page = 10;
            $current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
            $offset = ($current_page - 1) * $games_per_page;
            
            // Contar total de partidas
            $sql_count = "SELECT COUNT(*) as total 
                         FROM gameplayers 
                         WHERE gameplayers.name = '$player_name'";
            $result_count = $conn->query($sql_count);
            $total_games_played = $result_count->fetch_assoc()['total'];
            $total_pages = ceil($total_games_played / $games_per_page);
            
            // Consulta para obtener las partidas con paginación
            $sql_games = "SELECT 
                            gameplayers.id,
                            gameplayers.gameid,
                            w3mmdplayers.flag,
                            games.datetime,
                            games.duration,
                            games.gamename,
                            games.server
                        FROM gameplayers
                        LEFT JOIN w3mmdplayers ON gameplayers.name = w3mmdplayers.name 
                            AND gameplayers.gameid = w3mmdplayers.gameid
                            AND w3mmdplayers.category = '$category'
                        LEFT JOIN games ON gameplayers.gameid = games.id
                        WHERE gameplayers.name = '$player_name'
                        ORDER BY gameplayers.id DESC
                        LIMIT $games_per_page OFFSET $offset";
            
            $result_games = $conn->query($sql_games);
            ?>
            
            <div style="margin-bottom: 1rem; color: #a8b2c1; font-size: 0.9rem;">
                Showing matches <?php echo $offset + 1; ?> - <?php echo min($offset + $games_per_page, $total_games_played); ?> of <?php echo $total_games_played; ?> total
            </div>
            
            <?php if ($result_games && $result_games->num_rows > 0): ?>
                <table class="race-stats-table">
                    <thead>
                        <tr>
                            <th style="text-align: center;">ID</th>
                            <th>Game Name</th>
                            <th style="text-align: center;">Result</th>
                            <th style="text-align: center;">Server</th>
                            <th style="text-align: center;">Date</th>
                            <th style="text-align: center;">Duration</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($game = $result_games->fetch_assoc()): ?>
                            <?php
                            // Determinar el color según el resultado
                            $flag = strtolower($game['flag'] ?? '');
                            $flag_color = '#9e9e9e'; // default gris
                            $flag_text = 'N/A';
                            
                            if ($flag == 'winner') {
                                $flag_color = '#4CAF50'; // verde
                                $flag_text = 'Winner';
                            } elseif ($flag == 'loser') {
                                $flag_color = '#f44336'; // rojo
                                $flag_text = 'Loser';
                            } elseif ($flag == 'drawer') {
                                $flag_color = '#9e9e9e'; // gris
                                $flag_text = 'Draw';
                            } elseif (empty($flag)) {
                                $flag_color = '#ff9800'; // naranja
                                $flag_text = 'Disconnected';
                            }
                            
                            // Formatear duración
                            $duration_minutes = floor($game['duration'] / 60);
                            $duration_text = $duration_minutes . ' min';
                            
                            // Formatear fecha
                            $date = date('M j, Y', strtotime($game['datetime']));
                            ?>
                            <tr>
                                <td style="text-align: center; font-weight: 600;"><?php echo $game['gameid']; ?></td>
                                <td><?php echo htmlspecialchars($game['gamename']); ?></td>
                                <td style="text-align: center; color: <?php echo $flag_color; ?>; font-weight: 600;">
                                    <?php echo $flag_text; ?>
                                </td>
                                <td style="text-align: center;"><?php echo htmlspecialchars($game['server']); ?></td>
                                <td style="text-align: center;"><?php echo $date; ?></td>
                                <td style="text-align: center;"><?php echo $duration_text; ?></td>
                                <td style="text-align: center;">
                                    <a href="<?php echo $homepage; ?>lobby?gameid=<?php echo $game['gameid']; ?>&category=<?php echo urlencode($category); ?>" 
                                       class="btn-search" 
                                       style="padding: 0.4rem 1rem; font-size: 0.85rem; display: inline-block; text-decoration: none;">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- Paginación -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination-container" style="display: flex; justify-content: center; align-items: center; gap: 0.5rem; margin-top: 1.5rem; flex-wrap: wrap;">
                        
                        <!-- Botón Previous -->
                        <?php if ($current_page > 1): ?>
                            <a href="?name=<?php echo urlencode($player_name); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $current_page - 1; ?>" 
                               class="pagination-btn" 
                               style="padding: 0.5rem 1rem; background: rgba(15, 25, 45, 0.8); color: #daa520; text-decoration: none; border-radius: 6px; font-weight: 600; border: 1px solid rgba(218, 165, 32, 0.3); transition: all 0.2s;">
                                « Previous
                            </a>
                        <?php else: ?>
                            <span class="pagination-btn-disabled" 
                                  style="padding: 0.5rem 1rem; background: rgba(15, 25, 45, 0.4); color: #6c757d; border-radius: 6px; font-weight: 600; border: 1px solid rgba(108, 117, 125, 0.3);">
                                « Previous
                            </span>
                        <?php endif; ?>
                        
                        <!-- Números de página -->
                        <?php
                        $start_page = max(1, $current_page - 2);
                        $end_page = min($total_pages, $current_page + 2);
                        
                        if ($start_page > 1): ?>
                            <a href="?name=<?php echo urlencode($player_name); ?>&category=<?php echo urlencode($category); ?>&page=1" 
                               class="pagination-num"
                               style="padding: 0.5rem 0.75rem; background: rgba(15, 25, 45, 0.8); color: #e8e8e8; text-decoration: none; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.2s;">
                                1
                            </a>
                            <?php if ($start_page > 2): ?>
                                <span style="color: #6c757d;">...</span>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                            <?php if ($i == $current_page): ?>
                                <span class="pagination-num-active" 
                                      style="padding: 0.5rem 0.75rem; background: linear-gradient(135deg, #daa520 0%, #b8860b 100%); color: #0a1423; border-radius: 6px; font-weight: 700; border: 1px solid rgba(218, 165, 32, 0.5);">
                                    <?php echo $i; ?>
                                </span>
                            <?php else: ?>
                                <a href="?name=<?php echo urlencode($player_name); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $i; ?>" 
                                   class="pagination-num"
                                   style="padding: 0.5rem 0.75rem; background: rgba(15, 25, 45, 0.8); color: #e8e8e8; text-decoration: none; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.2s;">
                                    <?php echo $i; ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($end_page < $total_pages): ?>
                            <?php if ($end_page < $total_pages - 1): ?>
                                <span style="color: #6c757d;">...</span>
                            <?php endif; ?>
                            <a href="?name=<?php echo urlencode($player_name); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $total_pages; ?>" 
                               class="pagination-num"
                               style="padding: 0.5rem 0.75rem; background: rgba(15, 25, 45, 0.8); color: #e8e8e8; text-decoration: none; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.2s;">
                                <?php echo $total_pages; ?>
                            </a>
                        <?php endif; ?>
                        
                        <!-- Botón Next -->
                        <?php if ($current_page < $total_pages): ?>
                            <a href="?name=<?php echo urlencode($player_name); ?>&category=<?php echo urlencode($category); ?>&page=<?php echo $current_page + 1; ?>" 
                               class="pagination-btn" 
                               style="padding: 0.5rem 1rem; background: rgba(15, 25, 45, 0.8); color: #daa520; text-decoration: none; border-radius: 6px; font-weight: 600; border: 1px solid rgba(218, 165, 32, 0.3); transition: all 0.2s;">
                                Next »
                            </a>
                        <?php else: ?>
                            <span class="pagination-btn-disabled" 
                                  style="padding: 0.5rem 1rem; background: rgba(15, 25, 45, 0.4); color: #6c757d; border-radius: 6px; font-weight: 600; border: 1px solid rgba(108, 117, 125, 0.3);">
                                Next »
                            </span>
                        <?php endif; ?>
                        
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <p style="text-align: center; padding: 2rem; color: #a8b2c1;">No game history found for this player.</p>
            <?php endif; ?>
        </div>

        <style>
        /* Hover effects para botones de paginación */
        .pagination-btn:hover,
        .pagination-num:hover {
            background: rgba(218, 165, 32, 0.2) !important;
            border-color: rgba(218, 165, 32, 0.5) !important;
            transform: translateY(-2px);
        }
        </style>

        <!-- Botón de regreso -->
        <div style="text-align: center; margin-top: 2rem;">
            <a href="<?php echo $homepage; ?>champions?category=<?php echo urlencode($category); ?>" 
               class="btn-search" 
               style="display: inline-block; padding: 0.8rem 2rem; text-decoration: none;">
                ← Back to Champions
            </a>
        </div>

    </div>
<?php else: ?>
    <!-- Jugador no encontrado -->
    <div class="card text-center" style="padding: 3rem;">
        <h2 style="color: #e74c3c; margin-bottom: 1rem;">Player Not Found</h2>
        <p class="text-muted">The player "<?php echo htmlspecialchars($player_name); ?>" could not be found in the database.</p>
        <div class="mt-3">
            <a href="<?php echo $homepage; ?>champions" class="btn-search">Return to Champions</a>
        </div>
    </div>
<?php endif; ?>
</div>

<?php 
$conn->close();
require_once("footer.php"); 
?>