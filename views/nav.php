<hr/>
<nav>
    <a href='index.php'>Home</a>
    <?php
    if (isset($_SESSION['username'])) {
        echo "<a href='index.php?action=logout'>Logout</a>";
        echo "<span style='color:grey; font-size: 80%'>
                    <i>Está usted logueado como ".$_SESSION['username']."</i>
                  </span>";
    }
    else {
        echo "<a href='index.php?action=mostrarFormLogin'>Login</a>";
    }

    ?>
</nav>
<hr/>