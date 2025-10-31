<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto"> <!-- ms-auto pour aligner à droite -->
                <li class="nav-item">
                    <a class="nav-link" href="editerUsers.php?id=<?php echo $_SESSION['user']['iduser'] ?>">
                        <i class="bi bi-person"></i> <?php echo ' ' . $_SESSION['user']['login'] ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="seDeconnecter.php">
                        <i class="bi bi-box-arrow-right"></i> Se deconnecter
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>