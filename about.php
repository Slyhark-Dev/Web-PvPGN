<?php
require_once("config.php");
$page_title = "W3XP Icons Guide";
require_once("header.php");
?>

<div style="max-width:900px; margin:0 auto;">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="<?php echo $ladderroot; ?>">Ladders Home</a>
        <span class="breadcrumb-separator">></span>
        <strong>Warcraft III: TFT - Icons Guide</strong>
    </div>

    <!-- Título -->
    <div class="card text-center">
        <h1 style="font-size: 2rem; color: #daa520; margin-bottom: 0.5rem;">
            Warcraft III: The Frozen Throne Ladder Icons
        </h1>
        <p class="text-muted">Complete guide to unlocking all race and tournament icons</p>
    </div>

    <!-- Introducción -->
    <div class="card">
        <h2 class="card-header">Play Game / Arranged Teams Icons</h2>
        <p style="line-height: 1.8;">
            Players that use Play Game or Arranged Teams can level up their icons to receive better and more rare icons. 
            The icons earned depend on the number of wins each player has in Solo, Team, FFA, 2 vs. 2, 3 vs. 3, and 4 vs. 4 games. 
            As a player wins more games, he or she can receive higher icons. Players do not receive credit for playing custom games.
        </p>
        <p style="line-height: 1.8; margin-top: 1rem;">
            Your icon's theme will be based on the race you play the most. As you play more games of a certain race or a random race, 
            you will receive the icon for that race which will show players which race you pick the most. However, players can pick up 
            their favorite avatar among the list of unlocked avatars.
        </p>
    </div>

    <!-- Icono Inicial -->
    <div class="card">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <img src="<?php echo $icons_path_about; ?>W3O1.gif" alt="Orc Peon" style="width: 48px; height: auto; object-fit: contain;">
            <div>
                <h3 style="color: #daa520; margin-bottom: 0.3rem;">Orc Peon</h3>
                <p class="text-muted" style="margin: 0;">All players start out as an Orc Peon.</p>
            </div>
        </div>
    </div>

    <!-- HUMANS -->
    <div class="card">
        <h2 class="card-header">Humans</h2>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3H2.gif" alt="Rifleman">
                <div class="icon-name">Rifleman</div>
                <div class="icon-requirement">25 Human Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3H3.gif" alt="Sorceress">
                <div class="icon-name">Sorceress</div>
                <div class="icon-requirement">150 Human Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3H4.gif" alt="Spellbreaker">
                <div class="icon-name">Spellbreaker</div>
                <div class="icon-requirement">350 Human Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3H5.gif" alt="Blood Mage">
                <div class="icon-name">Blood Mage</div>
                <div class="icon-requirement">750 Human Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3H6.gif" alt="Jaina">
                <div class="icon-name">Jaina</div>
                <div class="icon-requirement">1500 Human Wins</div>
            </div>
        </div>
    </div>

    <!-- ORCS -->
    <div class="card">
        <h2 class="card-header">Orcs</h2>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3O2.gif" alt="Troll Headhunter">
                <div class="icon-name">Troll Headhunter</div>
                <div class="icon-requirement">25 Orc Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3O3.gif" alt="Shaman">
                <div class="icon-name">Shaman</div>
                <div class="icon-requirement">150 Orc Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3O4.gif" alt="Spirit Walker">
                <div class="icon-name">Spirit Walker</div>
                <div class="icon-requirement">350 Orc Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3O5.gif" alt="Shadow Hunter">
                <div class="icon-name">Shadow Hunter</div>
                <div class="icon-requirement">750 Orc Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3O6.gif" alt="Rexxar">
                <div class="icon-name">Rexxar</div>
                <div class="icon-requirement">1500 Orc Wins</div>
            </div>
        </div>
    </div>

    <!-- NIGHT ELVES -->
    <div class="card">
        <h2 class="card-header">Night Elves</h2>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3N2.gif" alt="Huntress">
                <div class="icon-name">Huntress</div>
                <div class="icon-requirement">25 Night Elf Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3N3.gif" alt="Druid of the Talon">
                <div class="icon-name">Druid of the Talon</div>
                <div class="icon-requirement">150 Night Elf Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3N4.gif" alt="Dryad">
                <div class="icon-name">Dryad</div>
                <div class="icon-requirement">350 Night Elf Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3N5.gif" alt="Keeper of the Grove">
                <div class="icon-name">Keeper of the Grove</div>
                <div class="icon-requirement">750 Night Elf Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3N6.gif" alt="Maiev">
                <div class="icon-name">Maiev</div>
                <div class="icon-requirement">1500 Night Elf Wins</div>
            </div>
        </div>
    </div>

    <!-- UNDEAD -->
    <div class="card">
        <h2 class="card-header">Undead</h2>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3U2.gif" alt="Crypt Fiend">
                <div class="icon-name">Crypt Fiend</div>
                <div class="icon-requirement">25 Undead Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3U3.gif" alt="Banshee">
                <div class="icon-name">Banshee</div>
                <div class="icon-requirement">150 Undead Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3U4.gif" alt="Destroyer">
                <div class="icon-name">Destroyer</div>
                <div class="icon-requirement">350 Undead Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3U5.gif" alt="Crypt Lord">
                <div class="icon-name">Crypt Lord</div>
                <div class="icon-requirement">750 Undead Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3U6.gif" alt="Sylvanas">
                <div class="icon-name">Sylvanas</div>
                <div class="icon-requirement">1500 Undead Wins</div>
            </div>
        </div>
    </div>

    <!-- RANDOM -->
    <div class="card">
        <h2 class="card-header">Random</h2>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3R2.gif" alt="Myrmidon">
                <div class="icon-name">Myrmidon</div>
                <div class="icon-requirement">25 Random Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3R3.gif" alt="Siren">
                <div class="icon-name">Siren</div>
                <div class="icon-requirement">150 Random Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3R4.gif" alt="Dragon Turtle">
                <div class="icon-name">Dragon Turtle</div>
                <div class="icon-requirement">350 Random Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3R5.gif" alt="Sea Witch">
                <div class="icon-name">Sea Witch</div>
                <div class="icon-requirement">750 Random Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3R6.gif" alt="Illidan">
                <div class="icon-name">Illidan</div>
                <div class="icon-requirement">1500 Random Wins</div>
            </div>
        </div>
    </div>

    <!-- TOURNAMENT -->
    <div class="card">
        <h2 class="card-header">Tournament</h2>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3T1.gif" alt="Felguard">
                <div class="icon-name">Felguard</div>
                <div class="icon-requirement">10 Tournament Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3T2.gif" alt="Infernal">
                <div class="icon-name">Infernal</div>
                <div class="icon-requirement">75 Tournament Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3T3.gif" alt="Doomguard">
                <div class="icon-name">Doomguard</div>
                <div class="icon-requirement">150 Tournament Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3T4.gif" alt="Pit Lord">
                <div class="icon-name">Pit Lord</div>
                <div class="icon-requirement">250 Tournament Wins</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>W3T5.gif" alt="Archimonde">
                <div class="icon-name">Archimonde</div>
                <div class="icon-requirement">500 Tournament Wins</div>
            </div>
        </div>
    </div>

    <!-- GENERAL ICONS -->
    <div class="card">
        <h2 class="card-header">General Icons</h2>
        <p style="line-height: 1.8; margin-bottom: 1.5rem;">
            The following are Battle.net chat icons that can be seen in the Battle.net chat room while using Warcraft III.
        </p>
        <div class="icons-grid">
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-blizzard.gif" alt="Server Administrator">
                <div class="icon-name">Server Administrator / Channel Administrator</div>
                <div class="icon-requirement">High command group user</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-battlenet.gif" alt="Server Operator">
                <div class="icon-name">Server Operator / Channel Operator</div>
                <div class="icon-requirement">Can kick / ban people from channels</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-speaker.gif" alt="Voice Operator">
                <div class="icon-name">Voice Operator</div>
                <div class="icon-requirement">Can be heard by everyone in a Moderated Channel</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-squelch.gif" alt="Squelched">
                <div class="icon-name">Squelched</div>
                <div class="icon-requirement">Chat ability is being squelched, and affected user cannot be heard</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-channelops.gif" alt="Temporary Operator">
                <div class="icon-name">Temporary Operator (TempOP)</div>
                <div class="icon-requirement">Can kick players from channel, as first person settled on that channel</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>war3x.gif" alt="Warcraft III TFT">
                <div class="icon-name">Warcraft III: The Frozen Throne</div>
                <div class="icon-requirement">Client logged in with Warcraft III: The Frozen Throne. This user hasn't played any ladder games yet</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>war3.gif" alt="Warcraft III ROC">
                <div class="icon-name">Warcraft III: Reign of Chaos</div>
                <div class="icon-requirement">Client logged in with Warcraft III: The Reign of Chaos</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-chat.gif" alt="Chat Character">
                <div class="icon-name">Chat Character</div>
                <div class="icon-requirement">Client logged in with Topaz or any other chat client</div>
            </div>
            <div class="icon-item">
                <img src="<?php echo $icons_path_about; ?>bnet-unknown.gif" alt="Unknown Character">
                <div class="icon-name">Unknown Character</div>
                <div class="icon-requirement">Client not recognized by Battle.net. Mostly a user logged in with IRC client</div>
            </div>
        </div>
    </div>
</div>

<?php require_once("footer.php"); ?>