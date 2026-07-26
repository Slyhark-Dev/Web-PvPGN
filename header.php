<?php
// header.php - Navigation Panel y Header Reutilizable
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . $site_name : $site_name; ?></title>
    
    <link rel="icon" type="image/png" href="./favicon.png">
    <!-- Preload fuentes para evitar FOUT -->
    <link rel="preload" href="<?php echo $base_path; ?>assets/fonts/Helsinki-Regular.otf" as="font" type="font/otf" crossorigin>
    <link rel="preload" href="<?php echo $base_path; ?>assets/fonts/Inter_24pt-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="<?php echo $base_path; ?>assets/fonts/Inter_24pt-Bold.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/modern-style.css">
</head>
<body<?php echo isset($body_class) ? ' class="' . $body_class . '"' : ''; ?>>
    <div class="main-container">
        
        <!-- Header -->
        <header class="main-header">
            <div class="header-content">

                <!-- Navegación Desktop izquierda -->
                <nav class="main-nav">
                    <a href="<?php echo $homepage; ?>" class="nav-link">HOME</a>
                    <a href="<?php echo $homepage; ?>W3XP_solo_entry" class="nav-link">LADDERS</a>
                    <a href="<?php echo $homepage; ?>champions" class="nav-link">CHAMPIONS</a>
                    <a href="<?php echo $homepage; ?>about" class="nav-link">ABOUT</a>
                </nav>

                <!-- Logo Centro -->
                <div class="header-logo">
                    <img src="<?php echo $base_path; ?>assets/bnet/images/main/nav-log.png" 
                         alt="<?php echo $site_name; ?>" 
                         class="header-logo-img"
                         draggable="false"
                         style="pointer-events: none;">
                </div>

                <!-- Botón Hamburguesa (solo móvil) -->
                <button class="hamburger-btn" id="hamburgerBtn" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </header>

        <!-- Menú Mobile Overlay -->
        <div class="mobile-menu-overlay" id="mobileMenu">
            <nav class="mobile-nav">
                <a href="<?php echo $homepage; ?>" class="mobile-nav-link">Home</a>
                <a href="<?php echo $homepage; ?>W3XP_solo_entry" class="mobile-nav-link">Ladders</a>
                <a href="<?php echo $homepage; ?>champions" class="mobile-nav-link">Champions</a>
                <a href="<?php echo $homepage; ?>about" class="mobile-nav-link">About</a>
            </nav>
        </div>

        <!-- Contenido Principal -->
        <main class="content-wrapper">
