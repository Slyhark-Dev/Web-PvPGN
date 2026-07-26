<?php
require_once("config.php");
require_once("geoiploc.php");

$page_title = "Champions Rankings";

// Categoría por defecto
$default_category = "rank";

// Fórmula de LEVEL
$level_formula_wins = 2;      
$level_formula_losses = 1;    
$level_formula_draws = 0.5;   

// Configuración
$rows_per_page = 20;
$flag_width = 28;   
$flag_height = 20;  

// Función para obtener icono según MMR
function getRaceIcon($mmr) {
    if ($mmr < 1000) return 'tier1';
    if ($mmr < 1150) return 'tier2';
    if ($mmr < 1300) return 'tier3';
    if ($mmr < 1450) return 'tier4';
    if ($mmr < 1600) return 'tier5';
    if ($mmr < 1750) return 'tier6';
    if ($mmr < 1900) return 'tier7';
    if ($mmr < 2050) return 'tier8';
    return 'tier9';
}

// Obtener categoría
$selected_category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : $default_category;

// Crear conexión
$conn = getDBConnection();
$conn->select_db("ghostmele1");

// Obtener categorías
$sql_categories = "SELECT DISTINCT category FROM w3mmd_stats WHERE category IS NOT NULL ORDER BY category ASC";
$result_categories = $conn->query($sql_categories);
$categories = array();
if ($result_categories->num_rows > 0) {
    while ($row = $result_categories->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}

// Query principal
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
        WHERE w3mmd_stats.category = '$selected_category'";

// Búsqueda
if (isset($_GET['player_name']) && !empty($_GET['player_name'])) {
    $player_name = sanitizeInput($_GET['player_name']);
    $sql .= " AND w3mmd_stats.name LIKE '%$player_name%'";
}

$sql .= " GROUP BY w3mmd_stats.name";
$sql .= " ORDER BY mmr DESC, w3mmd_stats.name ASC";

$result = $conn->query($sql);

// Array de jugadores
$players = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $players[] = $row;
    }
}

// Paginación
$total_pages = ceil(count($players) / $rows_per_page);
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start_index = ($current_page - 1) * $rows_per_page;
$players_page = array_slice($players, $start_index, $rows_per_page);

$conn->close();

require_once("header.php");
?>

<div style="max-width:900px; margin:0 auto;">
<div class="champions-breadcrumb">
    <a href="<?php echo $homepage; ?>">Ladders Home</a>
    <span class="champions-breadcrumb-separator">></span>
    <strong>Champions Rankings</strong>
    <span class="champions-breadcrumb-separator">|</span>
    <span class="text-muted">Category: <?php echo strtoupper($selected_category); ?></span>
</div>

<div class="champions-ranking-container">
    
    <div class="champions-ranking-header">
        
        <div class="champions-category-filter">
            <label for="categoryFilter" class="champions-category-label">Category:</label>
            <select id="categoryFilter" class="champions-category-select" onchange="window.location.href='?category=' + this.value">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo ($cat == $selected_category) ? 'selected' : ''; ?>>
                        <?php echo strtoupper($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="champions-pagination">
            <a href="?category=<?php echo $selected_category; ?>&page=1<?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="champions-page-btn <?php echo ($current_page <= 1) ? 'champions-page-disabled' : ''; ?>">«</a>
            <a href="?category=<?php echo $selected_category; ?>&page=<?php echo $current_page - 1; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="champions-page-btn <?php echo ($current_page <= 1) ? 'champions-page-disabled' : ''; ?>">‹ Prev</a>
            
            <span class="champions-page-info">
                Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
            </span>
            
            <a href="?category=<?php echo $selected_category; ?>&page=<?php echo $current_page + 1; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="champions-page-btn <?php echo ($current_page >= $total_pages) ? 'champions-page-disabled' : ''; ?>">Next ›</a>
            <a href="?category=<?php echo $selected_category; ?>&page=<?php echo $total_pages; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="champions-page-btn <?php echo ($current_page >= $total_pages) ? 'champions-page-disabled' : ''; ?>">»</a>
        </div>

        <form method="get" class="champions-search-box">
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($selected_category); ?>">
            <input type="text" 
                   name="player_name" 
                   placeholder="Search player..." 
                   class="champions-search-input"
                   value="<?php echo isset($_GET['player_name']) ? htmlspecialchars($_GET['player_name']) : ''; ?>">
            <button type="submit" class="champions-btn-search">Search</button>
        </form>
    </div>

    <table class="champions-table">
        <thead>
            <tr>
                <th class="champions-col-rank">Rank</th>
                <th class="champions-col-level">Level</th>
                <th class="champions-col-tier">Tier</th>
                <th class="champions-col-name">Player Name</th>
                <th class="champions-col-from">From</th>
                <th class="champions-col-mmr">MMR</th>
                <th class="champions-col-wins">Wins</th>
                <th class="champions-col-losses">Losses</th>
                <th class="champions-col-disconnect">Leavers</th>
                <th class="champions-col-winrate">Win %</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($players_page) > 0): ?>
                <?php 
                $rank = $start_index + 1;
                foreach ($players_page as $player): 
                    $wins = $player['wins'] ?? 0;
                    $losses = $player['losses'] ?? 0;
                    $total_games = $player['total_games'] ?? 0;
                    
                    $disconnect = $total_games - ($wins + $losses);
                    $winrate = getWinPercentage($wins, $losses);
                    $level = round($player['level'], 1);
                    $mmr = round($player['mmr'], 0);
                    $icon = getRaceIcon($mmr);
                    
                    $ip = $player['player_ip'] ?? '';
                    $flagFrom = (!empty($ip)) ? getCountryFromIP($ip, "code") : '00';
                    
                    $iconflagFrom = sprintf("<img src='./assets/images/flagsMedium/%s.png' width='%d' height='%d' alt='%s' class='champions-flag-icon'>", 
                        $flagFrom, $flag_width, $flag_height, $flagFrom);
                ?>
                    <tr>
                        <td class="champions-col-rank champions-rank-cell">
                            <?php echo $rank . '<sup>' . getRankSuffix($rank) . '</sup>'; ?>
                        </td>
                        <td class="champions-col-level champions-level-cell">
                            <?php echo $level; ?>
                        </td>
                        <td class="champions-col-tier champions-tier-cell">
                            <img src="./assets/profile/logos/<?php echo $icon; ?>.png" 
                                 alt="Tier" 
                                 class="champions-tier-icon"
                                 onerror="this.src='./assets/profile/logos/tier1.png'">
                        </td>
                        <td class="champions-col-name champions-name-cell">
                            <a href="<?php echo $homepage; ?>player?name=<?php echo urlencode($player['name']); ?>&category=<?php echo urlencode($selected_category); ?>" class="champions-player-link">
                                <span class="champions-player-name">
                                    <?php echo htmlspecialchars($player['name']); ?>
                                </span>
                            </a>
                        </td>
                        <td class="champions-col-from champions-from-cell">
                            <?php echo $iconflagFrom; ?>
                        </td>
                        <td class="champions-col-mmr champions-mmr-cell">
                            <?php echo number_format($mmr, 0, '', ''); ?>
                        </td>
                        <td class="champions-col-wins champions-wins-cell">
                            <?php echo formatNumber($wins); ?>
                        </td>
                        <td class="champions-col-losses champions-losses-cell">
                            <?php echo formatNumber($losses); ?>
                        </td>
                        <td class="champions-col-disconnect champions-disconnect-cell">
                            <?php echo formatNumber($disconnect); ?>
                        </td>
                        <td class="champions-col-winrate champions-winrate-cell">
                            <?php echo $winrate; ?>%
                        </td>
                    </tr>
                <?php 
                    $rank++;
                endforeach; 
                ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="champions-no-results">
                        No players found in this category.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="champions-pagination champions-pagination-footer">
        <a href="?category=<?php echo $selected_category; ?>&page=1<?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="champions-page-btn <?php echo ($current_page <= 1) ? 'champions-page-disabled' : ''; ?>">«</a>
        <a href="?category=<?php echo $selected_category; ?>&page=<?php echo $current_page - 1; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="champions-page-btn <?php echo ($current_page <= 1) ? 'champions-page-disabled' : ''; ?>">‹ Prev</a>
        
        <span class="champions-page-info">
            Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
        </span>
        
        <a href="?category=<?php echo $selected_category; ?>&page=<?php echo $current_page + 1; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="champions-page-btn <?php echo ($current_page >= $total_pages) ? 'champions-page-disabled' : ''; ?>">Next ›</a>
        <a href="?category=<?php echo $selected_category; ?>&page=<?php echo $total_pages; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="champions-page-btn <?php echo ($current_page >= $total_pages) ? 'champions-page-disabled' : ''; ?>">»</a>
    </div>

</div>
</div>

<?php require_once("footer.php"); ?>
