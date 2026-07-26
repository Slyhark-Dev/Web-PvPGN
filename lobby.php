<?php
require_once("config.php");

// Obtener el gameid de la URL
$gameid = isset($_GET['gameid']) ? intval($_GET['gameid']) : 0;
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : 'rank';

if ($gameid <= 0) {
    header("Location: " . $homepage . "champions");
    exit;
}

// Crear conexión
$conn = getDBConnection();
$conn->select_db("ghostmele1");

// Consulta para obtener información de la partida
$sql_game_info = "SELECT 
                    id,
                    gamename,
                    datetime,
                    duration,
                    server,
                    map,
                    ownername
                FROM games
                WHERE id = $gameid
                LIMIT 1";

$result_game_info = $conn->query($sql_game_info);

if (!$result_game_info || $result_game_info->num_rows == 0) {
    $conn->close();
    header("Location: " . $homepage . "champions");
    exit;
}

$game_info = $result_game_info->fetch_assoc();

// Consulta para obtener los jugadores de la partida con sus estadísticas
$sql_players = "SELECT 
                    gameplayers.name,
                    gameplayers.colour,
                    gameplayers.team,
                    w3mmdplayers.flag,
                    MAX(CASE WHEN w3mmdvars.varname = 'KILL' THEN w3mmdvars.value_int END) as kills,
                    MAX(CASE WHEN w3mmdvars.varname = 'DEATHS' THEN w3mmdvars.value_int END) as deaths,
                    MAX(CASE WHEN w3mmdvars.varname = 'ASSISTS' THEN w3mmdvars.value_int END) as assists,
                    MAX(CASE WHEN w3mmdvars.varname = 'CS' THEN w3mmdvars.value_int END) as cs,
                    MAX(CASE WHEN w3mmdvars.varname = 'DENIES' THEN w3mmdvars.value_int END) as denies
                FROM gameplayers
                LEFT JOIN w3mmdplayers ON gameplayers.name = w3mmdplayers.name 
                    AND gameplayers.gameid = w3mmdplayers.gameid
                    AND w3mmdplayers.category = '$category'
                LEFT JOIN w3mmdvars ON w3mmdplayers.pid = w3mmdvars.pid
                    AND w3mmdvars.gameid = $gameid
                WHERE gameplayers.gameid = $gameid
                GROUP BY gameplayers.name, gameplayers.colour, gameplayers.team, w3mmdplayers.flag
                ORDER BY gameplayers.colour ASC";

$result_players = $conn->query($sql_players);

$players = array();
if ($result_players && $result_players->num_rows > 0) {
    while ($row = $result_players->fetch_assoc()) {
        $players[] = $row;
    }
}

// Función para obtener el color en formato RGB
function getColorRGB($colour) {
    $colors = array(
        0 => 'rgb(255, 3, 3)',
        1 => 'rgb(0, 66, 255)',
        2 => 'rgb(28, 230, 185)',
        3 => 'rgb(84, 0, 129)',
        4 => 'rgb(255, 252, 1)',
        5 => 'rgb(254, 138, 14)',
        6 => 'rgb(32, 192, 0)',
        7 => 'rgb(229, 91, 176)',
        8 => 'rgb(149, 150, 151)',
        9 => 'rgb(126, 191, 241)',
        10 => 'rgb(16, 98, 70)',
        11 => 'rgb(78, 42, 4)'
    );
    
    return isset($colors[$colour]) ? $colors[$colour] : 'rgb(255, 255, 255)';
}

// Calcular duración
$duration_minutes = floor($game_info['duration'] / 60);
$duration_seconds = $game_info['duration'] % 60;
$duration_text = sprintf("%d:%02d", $duration_minutes, $duration_seconds);

// Formatear fecha
$game_date = date('F j, Y - g:i A', strtotime($game_info['datetime']));

$page_title = "Game Lobby - " . htmlspecialchars($game_info['gamename']);
require_once("header.php");
?>

<div style="max-width:900px; margin:0 auto;">
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?php echo $homepage; ?>">Ladders Home</a>
    <span class="breadcrumb-separator">></span>
    <a href="<?php echo $homepage; ?>champions?category=<?php echo urlencode($category); ?>">Champions</a>
    <span class="breadcrumb-separator">></span>
    <strong>Game #<?php echo $gameid; ?></strong>
</div>

<div class="lobby-container">
    
    <!-- Información de la Partida -->
    <div class="card">
        <h2 class="card-header"><?php echo htmlspecialchars($game_info['gamename']); ?></h2>
        
        <div class="lobby-info-grid">
            <div class="lobby-info-card">
                <div class="lobby-info-label">Game ID</div>
                <div class="lobby-info-value">#<?php echo $gameid; ?></div>
            </div>
            
            <div class="lobby-info-card">
                <div class="lobby-info-label">Date</div>
                <div class="lobby-info-value" style="font-size: 0.9rem;"><?php echo $game_date; ?></div>
            </div>
            
            <div class="lobby-info-card">
                <div class="lobby-info-label">Duration</div>
                <div class="lobby-info-value"><?php echo $duration_text; ?></div>
            </div>
            
            <div class="lobby-info-card">
                <div class="lobby-info-label">Server</div>
                <div class="lobby-info-value" style="font-size: 0.95rem;"><?php echo htmlspecialchars($game_info['server']); ?></div>
            </div>
            
            <div class="lobby-info-card">
                <div class="lobby-info-label">Map</div>
                <div class="lobby-info-value" style="font-size: 0.9rem;"><?php echo htmlspecialchars($game_info['map']); ?></div>
            </div>
            
            <div class="lobby-info-card">
                <div class="lobby-info-label">Host</div>
                <div class="lobby-info-value" style="font-size: 0.95rem;"><?php echo htmlspecialchars($game_info['ownername']); ?></div>
            </div>
        </div>
    </div>

    <!-- Tabla de Jugadores -->
    <div class="card">
        <h2 class="card-header">Players in Match</h2>
        
        <?php if (count($players) > 0): ?>
            <table class="lobby-table">
                <thead>
                    <tr>
                        <th>Slot</th>
                        <th>Player Name</th>
                        <th>Result</th>
                        <th>Kills</th>
                        <th>Deaths</th>
                        <th>Assists</th>
                        <th>K/D Ratio</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $slot = 1;
                    foreach ($players as $player): 
                        $flag = strtolower($player['flag'] ?? '');
                        $flag_color = '#9e9e9e';
                        $flag_text = 'N/A';
                        
                        if ($flag == 'winner') {
                            $flag_color = '#4CAF50';
                            $flag_text = 'Winner';
                        } elseif ($flag == 'loser') {
                            $flag_color = '#f44336';
                            $flag_text = 'Loser';
                        } elseif ($flag == 'drawer') {
                            $flag_color = '#9e9e9e';
                            $flag_text = 'Draw';
                        } elseif (empty($flag)) {
                            $flag_color = '#ff9800';
                            $flag_text = 'Disconnected';
                        }
                        
                        $kills = $player['kills'] ?? 0;
                        $deaths = $player['deaths'] ?? 0;
                        $assists = $player['assists'] ?? 0;
                        
                        if ($deaths > 0) {
                            $kd_ratio = number_format($kills / $deaths, 2);
                        } else {
                            $kd_ratio = $kills > 0 ? $kills . '.00' : '0.00';
                        }
                        
                        $color_rgb = getColorRGB($player['colour']);
                    ?>
                        <tr>
                            <td>
                                <span class="player-color-box" style="background-color: <?php echo $color_rgb; ?>;"></span>
                                <?php echo $slot; ?>
                            </td>
                            <td class="player-name-cell">
                                <a href="<?php echo $homepage; ?>player?name=<?php echo urlencode($player['name']); ?>&category=<?php echo urlencode($category); ?>" 
                                   style="color: #e8e8e8; text-decoration: none; font-weight: 600;">
                                    <?php echo htmlspecialchars($player['name']); ?>
                                </a>
                            </td>
                            <td style="color: <?php echo $flag_color; ?>; font-weight: 600;">
                                <?php echo $flag_text; ?>
                            </td>
                            <td style="color: #4CAF50; font-weight: 600;"><?php echo $kills; ?></td>
                            <td style="color: #f44336; font-weight: 600;"><?php echo $deaths; ?></td>
                            <td style="color: #daa520; font-weight: 600;"><?php echo $assists; ?></td>
                            <td style="font-weight: 600;"><?php echo $kd_ratio; ?></td>
                        </tr>
                    <?php 
                        $slot++;
                    endforeach; 
                    ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; padding: 2rem; color: #a8b2c1;">No player data found for this game.</p>
        <?php endif; ?>
    </div>

    <!-- Botón de regreso -->
    <div style="text-align: center; margin-top: 2rem;">
        <a href="javascript:history.back()" 
           class="btn-search" 
           style="display: inline-block; padding: 0.8rem 2rem; text-decoration: none;">
            Back to Player Profile
        </a>
    </div>

</div>
</div>

<?php 
$conn->close();
require_once("footer.php"); 
?>
