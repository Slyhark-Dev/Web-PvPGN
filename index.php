<?php
require_once("config.php");
$page_title = "Ladders";
require_once("header.php");
?>

<!-- Título de Sección -->
<div class="card">
    <h1 class="card-header text-center">Select Your Game</h1>
    <p class="text-center text-muted">
        Choose a game to view rankings, statistics, and player profiles
    </p>
</div>

<!-- Grid de Juegos -->
<div class="games-grid">
    <?php foreach ($games_config as $game): ?>
        <?php if ($game['enabled']): ?>
            <a href="<?php echo $ladderroot . $game['code'] . '_' . $game['type'] . '_entry'; ?>" 
               class="game-card">
                <img src="<?php echo $assets_path . 'bnet/images/main/' . $game['logo']; ?>" 
                     alt="<?php echo $game['name']; ?>" 
                     class="game-logo">
                <div class="game-name"><?php echo $game['name']; ?></div>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<!-- Información Adicional -->
<div class="card mt-4">
    <h2 class="card-header">About PvPGN Stats</h2>
    <div style="line-height: 1.8;">
        <p class="mb-2">
            Welcome to the PvPGN Statistics System. Track your gaming performance, 
            view rankings, and compare your stats with other players.
        </p>
        <p>
            <strong>Version:</strong> <?php echo $stats_version; ?>
        </p>
    </div>
</div>

<?php require_once("footer.php"); ?>
