<?php
// ============================================================================
// PvPGN Stats System - Configuración Unificada
// Versión 3.0 - Rediseño Moderno
// ============================================================================

// ============================================================================
// CONFIGURACIÓN DE BASE DE DATOS
// ============================================================================
$db_type = "mysql";
$db_host = "127.0.0.1";
$db_port = 3306;
$db_database = "pvpgn";
$db_user = "root";
$db_pass = "contraseña";
$db_prefix = "";

// Tablas de base de datos
$db_record = $db_prefix . "Record";
$db_bnet = $db_prefix . "BNET";
$db_profile = $db_prefix . "profile";
$db_teams = $db_prefix . "team";
$db_friend = $db_prefix . "friend";
$db_counters = $db_prefix . "counters";
$db_d2 = $db_prefix . "d2ladder";

// ============================================================================
// CONFIGURACIÓN DEL SITIO
// ============================================================================
$site_name = "PvPGN Stats";
$site_description = "Player vs Player Gaming Network Statistics";
//$base_path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
$base_path  = '/pvpgn/';
$homepage = $base_path;
$ladderroot = $base_path;

// ============================================================================
// CONFIGURACIÓN DE ARCHIVOS Y DIRECTORIOS
// ============================================================================
$pvpgn_dir = "C:/xampp/htdocs/pvpgn/";
$ladders_dir = $pvpgn_dir . "var/ladders/";
$pvpgn_users = "C:/PVPGN/var/users";
$d2ladder_file = "C:/PVPGN/var/ladder.D2DV";

// ============================================================================
// CONFIGURACIÓN DE TEMAS Y RECURSOS
// ============================================================================
$theme = "modern";
$assets_path = "./assets/";
$icons_path = $assets_path . "profile/icons/";
$portraits_path = $assets_path . "profile/TFT/";
$icons_path_about = "./assets/profile/ladder_icons/";

// ============================================================================
// CONFIGURACIÓN DE PÁGINAS
// ============================================================================
$page_max = 50; // Usuarios por página
$default_game = "W3XP";
$default_type = "solo";
$date_format = "F j - G:i";

// ============================================================================
// CONFIGURACIÓN DE NIVELES E ICONOS
// ============================================================================
$icon_level1 = 25;
$icon_level2 = 50;
$icon_level3 = 100;
$icon_level4 = 200;
$icon_level5 = 500;

// ============================================================================
// CONFIGURACIÓN DE ADMINISTRACIÓN
// ============================================================================
$max_rank = 1000;
$default_sort_by = "auth_admin";
$default_sort_dir = "DESC";

// ============================================================================
// CONFIGURACIÓN DEL SISTEMA
// ============================================================================
$use_files = false;
$use_php_xslt = true;
$xslt_command = "xsltproc";
$d2update_time = 3600; // segundos
$stats_version = "3.0";

// ============================================================================
// FILTROS DE USUARIOS - BOTS Y CUENTAS INVÁLIDAS
// ============================================================================

// Nombres EXACTOS a excluir (bots, cuentas especiales)
$excluded_users_exact = array(
    'ghost',
    'bot',
    'pvpgn',
    // Agrega más nombres exactos aquí
);

// Patrones a excluir listado de bots (excluye nicks que EMPIECEN con estas palabras)
$excluded_users_pattern = array(
    'prueba',   // excluye prueba1, prueba2 ... prueba99, pero NO El__pruebas
    'test',     // excluye test1, test2, pero NO mytest o contest
    // Agrega más patrones aquí
);

// ============================================================================
// CONFIGURACIÓN DE JUEGOS DISPONIBLES
// ============================================================================
$games_config = array(
    array(
        "code" => "W2BN",
        "type" => "0",
        "name" => "Warcraft II: BNE",
        "logo" => "BNE-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "WAR3",
        "type" => "solo",
        "name" => "Warcraft III",
        "logo" => "W3-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "W3XP",
        "type" => "solo",
        "name" => "Warcraft III: TFT",
        "logo" => "W3X-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "STAR",
        "type" => "0",
        "name" => "StarCraft",
        "logo" => "SC-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "SEXP",
        "type" => "0",
        "name" => "StarCraft: Brood War",
        "logo" => "SCX-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "DRTL",
        "type" => "0",
        "name" => "Diablo",
        "logo" => "D1-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "D2DV",
        "type" => "SC",
        "name" => "Diablo II",
        "logo" => "D2-logo.gif",
        "enabled" => true
    ),
    array(
        "code" => "D2XP",
        "type" => "SC",
        "name" => "Diablo II: LoD",
        "logo" => "D2X-logo.gif",
        "enabled" => true
    )
);

// ============================================================================
// FUNCIONES AUXILIARES
// ============================================================================

/**
 * Crear conexión a base de datos
 */
function getDBConnection() {
    global $db_host, $db_user, $db_pass, $db_database;
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

/**
 * Construir condición SQL para excluir usuarios filtrados
 */
function buildExcludeFilter($field) {
    global $excluded_users_exact, $excluded_users_pattern;
    $conditions = array();

    // Filtro por nombres exactos
    if (!empty($excluded_users_exact)) {
        $exact = array_map(function($n) { return "'" . addslashes(strtolower($n)) . "'"; }, $excluded_users_exact);
        $conditions[] = "LOWER($field) NOT IN (" . implode(',', $exact) . ")";
    }

    // Filtro por patrones
    foreach ($excluded_users_pattern as $pattern) {
        $conditions[] = "LOWER($field) NOT LIKE '" . addslashes(strtolower($pattern)) . "%'";
    }

    return !empty($conditions) ? implode(' AND ', $conditions) : '1=1';
}

/**
 * Calcular experiencia necesaria para siguiente nivel
 */
function getExpForLevel($level) {
    return $level * $level;
}

/**
 * Calcular progreso de experiencia (0-100)
 */
function getExpProgress($exp, $level) {
    if ($level <= 0) return 0;
    $expNeeded = getExpForLevel($level);
    if ($expNeeded == 0) return 0;
    $progress = ($exp / $expNeeded) * 2.5;
    return min(100, max(0, $progress));
}

/**
 * Obtener sufijo ordinal para ranking
 */
function getRankSuffix($rank) {
    if ($rank <= 0) return "";
    $suffixes = array("st", "nd", "rd", "th");
    if ($rank <= 3) return $suffixes[$rank - 1];
    return $suffixes[3];
}

/**
 * Calcular porcentaje de victorias
 */
function getWinPercentage($wins, $losses) {
    $total = $wins + $losses;
    if ($total == 0) return 0;
    $percentage = ($wins / $total) * 100;
    return round($percentage, 1);
}

/**
 * Formatear número con separadores
 */
function formatNumber($number) {
    return number_format($number, 0, '.', ',');
}

/**
 * Sanitizar entrada del usuario
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
