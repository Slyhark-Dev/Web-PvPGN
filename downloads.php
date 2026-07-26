<?php
require_once("config.php");
$page_title = "Centro de Descargas";
require_once("header.php");

$external_links = [
    [
        'name' => 'Warcraft III 1.27b',
        'url'  => 'https://www.mediafire.com/file/9ubrribwrxf6m7k/127B-WAR.rar/file',
        'size' => 'Enlace Mediafire'
    ]
];

$folder = "assets/files/";
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}
$files = array_diff(scandir($folder), array('.', '..', 'index.php', '.htaccess'));
?>

<div style="max-width:900px; margin:0 auto;">
    <div class="breadcrumb">
        <a href="<?php echo $homepage; ?>">Home</a>
        <span class="breadcrumb-separator">></span>
        <strong>Descargas</strong>
    </div>


    <div class="card text-center">
        <h1 style="font-size: 2rem; color: #daa520; margin-bottom: 0.5rem;">
            Centro de Descargas
        </h1>
        <p class="text-muted">Descarga instaladores, mapas y herramientas necesarias para jugar</p>
    </div>

    <div class="card">
        <h2 class="card-header">Enlaces Externos</h2>
        <div class="icons-grid">
            <?php foreach ($external_links as $link): ?>
                <div class="icon-item">
                    <div style="width: 48px; height: 48px; display: flex; justify-content: center; align-items: center; font-size: 2rem; flex-shrink: 0; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); cursor: default; user-select: none;">
                        🔗
                    </div>
                    <div class="icon-name" style="cursor: default; user-select: none;">
                        <?php echo htmlspecialchars($link['name']); ?>
                    </div>
                    <div class="icon-requirement" style="display: flex; align-items: center; gap: 1.5rem;">
                        <span style="color: #a8b2c1; font-weight: 500;"><?php echo htmlspecialchars($link['size']); ?></span>
                        <a href="<?php echo htmlspecialchars($link['url']); ?>" target="_blank" rel="noopener noreferrer" class="btn-search" style="padding: 0.4rem 1rem; font-size: 0.85rem; text-decoration: none;">
                            Descargar
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <h2 class="card-header">Herramientas</h2>
        <div class="icons-grid">
            <?php if (count($files) > 0): ?>
                <?php foreach ($files as $file): ?>
                    <?php 
                    $path = $folder . $file;
                    if(is_dir($path)) continue; 
                    
                    $bytes = filesize($path);
                    if ($bytes >= 1073741824) {
                        $size = number_format($bytes / 1073741824, 2) . ' GB';
                    } elseif ($bytes >= 1048576) {
                        $size = number_format($bytes / 1048576, 2) . ' MB';
                    } else {
                        $size = number_format($bytes / 1024, 2) . ' KB';
                    }
                    $download_url = $base_path . $folder . rawurlencode($file);
                    ?>
                    <div class="icon-item">
                        <div style="width: 48px; height: 48px; display: flex; justify-content: center; align-items: center; font-size: 2rem; flex-shrink: 0; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); cursor: default; user-select: none;">
                            📦
                        </div>
                        <div class="icon-name" style="cursor: default; user-select: none;"><?php echo htmlspecialchars($file); ?></div>
                        <div class="icon-requirement" style="display: flex; align-items: center; gap: 1.5rem;">
                            <span style="color: #a8b2c1; font-weight: 500;"><?php echo $size; ?></span>
                            <a href="<?php echo $download_url; ?>" download class="btn-search" style="padding: 0.4rem 1rem; font-size: 0.85rem; text-decoration: none;">
                                Descargar
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: #95a5a6;">
                    No hay archivos disponibles en este momento.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once("footer.php"); ?>
