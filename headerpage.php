<?php 
$role = $_SESSION['role'] ?? 'user';
?>
<header>
    <nav class="menu">
        <a href="main.php">
            <h2 class="logo">Lumora</h2>
        </a>

        <span class="toggle" onclick="toggleMenu()">☰</span>

        <div class="navbar" id="navMenu">
            <?php
            $navarr = [
                "<a href='main.php'>Home</a>",
                "<a href='aboutpage.php'>About</a>",
                "<a href='servicepage.php'>Services</a>"
              
            ];

            foreach ($navarr as $navmenu) {
                echo $navmenu;
            }
            ?>
            <a href="userdatabase.php">Records</a>
            <?php if($role=='admin'){?>
            <a href='auditlogs.php'>Audit-Logs</a>
            <?php }?>
              <a href='profile.php' class='profile-link'>
                       <div id="profile_div"><img src='https://cdn-icons-png.flaticon.com/128/1144/1144760.png' class='profile-icon'> <?php echo strtoupper($_SESSION['user']) ?></div>
                 </a>
             <a href="profile.php" id="mob_profile">profile</a>
          
        </div>
    </nav>
</header>
