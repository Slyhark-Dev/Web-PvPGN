<?php
require_once("config.php");
$page_title = "Warcraft III TFT Solo Rankings";

$rows_per_page = 20;
$conn = getDBConnection();

// Construir filtro de exclusión
$exclude_filter = buildExcludeFilter("$db_bnet.acct_username");

// Contar usuarios válidos
$sql_total = "SELECT COUNT(*) AS total FROM $db_bnet
              WHERE ($db_bnet.acct_username IS NOT NULL AND $db_bnet.acct_username != '')
              AND $exclude_filter";
$result_total = $conn->query($sql_total);
$total_users = $result_total->fetch_assoc()['total'];

// Ordenamiento
$allowed_sort = array(
    'rank'   => "$db_record.W3XP_solo_rank",
    'level'  => "$db_record.W3XP_solo_level",
    'name'   => "$db_bnet.acct_username",
    'xp'     => "$db_record.W3XP_solo_xp",
    'wins'   => "$db_record.W3XP_solo_wins",
    'losses' => "$db_record.W3XP_solo_losses",
);

$sort = isset($_GET['sort']) && array_key_exists($_GET['sort'], $allowed_sort) ? $_GET['sort'] : 'rank';
$dir  = isset($_GET['dir']) && $_GET['dir'] === 'asc' ? 'asc' : ($sort === 'rank' && !isset($_GET['dir']) ? 'asc' : 'desc');

// Después
function sortUrl($col, $current_sort, $current_dir) {
    $text_cols = array('name', 'rank');
    $default_dir = in_array($col, $text_cols) ? 'asc' : 'desc';
    $new_dir = ($current_sort === $col) ? ($current_dir === 'asc' ? 'desc' : 'asc') : $default_dir;
    $params = $_GET;
    $params['sort'] = $col;
    $params['dir']  = $new_dir;
    $params['page'] = 1;
    return '?' . http_build_query($params);
}

function sortArrow($col, $current_sort, $current_dir) {
    if ($current_sort !== $col) return '<span style="color:#4a5568; margin-left:4px;">↕</span>';
    return $current_dir === 'asc'
        ? '<span style="color:#daa520; margin-left:4px;">↑</span>'
        : '<span style="color:#daa520; margin-left:4px;">↓</span>';
}

// ORDER BY según selección
if ($sort === 'rank') {
    $order_sql = "CASE WHEN $db_record.W3XP_solo_rank IS NULL OR $db_record.W3XP_solo_rank = '' THEN 1 ELSE 0 END ASC,
                  $db_record.W3XP_solo_rank " . strtoupper($dir) . ",
                  $db_bnet.acct_username ASC";
} else {
    $sort_field = $allowed_sort[$sort];
    $order_sql = "$sort_field IS NULL ASC, $sort_field " . strtoupper($dir) . ", $db_bnet.acct_username ASC";
}

// Query principal
$sql = "SELECT 
            $db_bnet.acct_username,
            clan.name as clan_name,
            clan.short as clan_tag,
            $db_record.W3XP_solo_rank, 
            $db_record.W3XP_solo_level,
            $db_record.W3XP_userselected_icon, 
            $db_record.W3XP_solo_xp, 
            $db_record.W3XP_solo_wins, 
            $db_record.W3XP_solo_losses
        FROM $db_bnet 
        LEFT JOIN $db_record ON $db_bnet.uid = $db_record.uid
        LEFT JOIN clanmember ON $db_bnet.uid = clanmember.uid
        LEFT JOIN clan ON clanmember.cid = clan.cid
        WHERE ($db_bnet.acct_username IS NOT NULL AND $db_bnet.acct_username != '')
        AND $exclude_filter";

if (isset($_GET['player_name']) && !empty($_GET['player_name'])) {
    $player_name = sanitizeInput($_GET['player_name']);
    $sql .= " AND $db_bnet.acct_username LIKE '%$player_name%'";
}

$sql .= " ORDER BY $order_sql";
$result = $conn->query($sql);

$users = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

$total_pages = ceil(count($users) / $rows_per_page);
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start_index = ($current_page - 1) * $rows_per_page;
$users_page = array_slice($users, $start_index, $rows_per_page);

$conn->close();

require_once("header.php");
?>

<style>
    .page-btn.disabled { opacity: 0.3; cursor: not-allowed; pointer-events: none; }
    .sortable-th { cursor: pointer; user-select: none; white-space: nowrap; }
    .sortable-th:hover { color: #daa520; }
    .sortable-th a { color: inherit; text-decoration: none; display: block; }
</style>

<div style="max-width:900px; margin:0 auto;">
<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="<?php echo $homepage; ?>">Ladders Home</a>
    <span class="breadcrumb-separator">></span>
    <strong>Warcraft III: TFT - Solo</strong>
    <span class="breadcrumb-separator">|</span>
    <span class="text-muted">Total Users: <?php echo formatNumber($total_users); ?></span>
</div>

<div class="ranking-container">
    
    <div class="ranking-header">
        <div class="pagination">
            <a href="?page=1&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="page-btn <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">«</a>
            <a href="?page=<?php echo $current_page - 1; ?>&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="page-btn <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">‹ Prev</a>
            <span style="padding: 0.2rem 0.5rem; font-weight: 600; white-space: nowrap; font-size: 0.85rem;">
                Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
            </span>
            <a href="?page=<?php echo $current_page + 1; ?>&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="page-btn <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">Next ›</a>
            <a href="?page=<?php echo $total_pages; ?>&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
               class="page-btn <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">»</a>
        </div>

        <form method="get" class="search-box">
            <input type="hidden" name="sort" value="<?php echo $sort; ?>">
            <input type="hidden" name="dir" value="<?php echo $dir; ?>">
            <input type="text" name="player_name" placeholder="Search player..." class="search-input"
                   value="<?php echo isset($_GET['player_name']) ? htmlspecialchars($_GET['player_name']) : ''; ?>">
            <button type="submit" class="btn-search">Search</button>
        </form>
    </div>

    <table class="ranking-table">
        <thead>
            <tr>
                <th class="sortable-th" style="width: 7%; text-align: center;">
                    <a href="<?php echo sortUrl('rank', $sort, $dir); ?>">Rank<?php echo sortArrow('rank', $sort, $dir); ?></a>
                </th>
                <th class="sortable-th" style="width: 10%; text-align: center;">
                    <a href="<?php echo sortUrl('level', $sort, $dir); ?>">Level<?php echo sortArrow('level', $sort, $dir); ?></a>
                </th>
                <th style="width: 7%; text-align: center;">Race</th>
                <th style="width: 10%; text-align: center;">Clan</th>
                <th class="sortable-th" style="width: 26%; text-align: left;">
                    <a href="<?php echo sortUrl('name', $sort, $dir); ?>">Player Name<?php echo sortArrow('name', $sort, $dir); ?></a>
                </th>
                <th class="sortable-th" style="width: 13%; text-align: center;">
                    <a href="<?php echo sortUrl('xp', $sort, $dir); ?>">XP<?php echo sortArrow('xp', $sort, $dir); ?></a>
                </th>
                <th class="sortable-th" style="width: 13%; text-align: center;">
                    <a href="<?php echo sortUrl('wins', $sort, $dir); ?>">Wins<?php echo sortArrow('wins', $sort, $dir); ?></a>
                </th>
                <th class="sortable-th" style="width: 14%; text-align: center;">
                    <a href="<?php echo sortUrl('losses', $sort, $dir); ?>">Losses<?php echo sortArrow('losses', $sort, $dir); ?></a>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users_page) > 0): ?>
                <?php foreach ($users_page as $user): ?>
                    <?php 
                    $level = $user['W3XP_solo_level'] ?? 0;
                    $exp = $user['W3XP_solo_xp'] ?? 0;
                    $level_progress = getExpProgress($exp, $level);
                    ?>
                    <tr>
                        <td style="text-align: center;" class="rank-cell">
                            <?php 
                            if (!empty($user['W3XP_solo_rank'])) {
                                $rank = $user['W3XP_solo_rank'];
                                echo $rank . '<sup>' . getRankSuffix($rank) . '</sup>';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td style="text-align: center;">
                            <div class="level-bar-mini-wrapper">
                                <div class="level-bar-mini-bg">
                                    <div class="level-bar-mini-fill" style="width: <?php echo $level_progress; ?>%;"></div>
                                    <span class="level-number-centered"><?php echo $level; ?></span>
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <?php 
                            $icon = $user['W3XP_userselected_icon'] ?? 'WAR3X';
                            if (empty($icon)) $icon = 'WAR3X';
                            ?>
                            <img src="<?php echo $icons_path . $icon . '.gif'; ?>" alt="Race" class="race-icon"
                                 onerror="this.src='<?php echo $icons_path; ?>null.gif'">
                        </td>
                        <td style="text-align: center;">
                            <?php 
                            if (!empty($user['clan_tag'])) {
                                echo '<span class="clan-tag">' . htmlspecialchars($user['clan_tag']) . '</span>';
                            } elseif (!empty($user['clan_name'])) {
                                echo '<span class="clan-tag">' . htmlspecialchars($user['clan_name']) . '</span>';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td style="text-align: left;">
                            <a href="<?php echo $homepage; ?>profile?acct_username=<?php echo urlencode($user['acct_username']); ?>" class="player-name">
                                <?php echo htmlspecialchars($user['acct_username']); ?>
                            </a>
                        </td>
                        <td style="text-align: center;"><?php echo formatNumber($user['W3XP_solo_xp'] ?? 0); ?></td>
                        <td style="text-align: center;" class="text-success"><?php echo $user['W3XP_solo_wins'] ?? 0; ?></td>
                        <td style="text-align: center;" class="text-danger"><?php echo $user['W3XP_solo_losses'] ?? 0; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #95a5a6;">No players found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination">
        <a href="?page=1&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="page-btn <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">«</a>
        <a href="?page=<?php echo $current_page - 1; ?>&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="page-btn <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">‹ Prev</a>
        <span style="padding: 0.2rem 0.5rem; font-weight: 600; white-space: nowrap; font-size: 0.85rem;">
            Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
        </span>
        <a href="?page=<?php echo $current_page + 1; ?>&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="page-btn <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">Next ›</a>
        <a href="?page=<?php echo $total_pages; ?>&sort=<?php echo $sort; ?>&dir=<?php echo $dir; ?><?php echo isset($_GET['player_name']) ? '&player_name=' . urlencode($_GET['player_name']) : ''; ?>" 
           class="page-btn <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">»</a>
    </div>

</div>
</div>

<?php require_once("footer.php"); ?>
