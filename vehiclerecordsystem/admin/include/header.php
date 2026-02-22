<header class="app-header">
    <!-- Logo du site -->
    <a class="app-header__logo" href="index.html">Enregistrement de Véhicules</a>

    <!-- Bouton pour basculer la barre latérale -->
    <a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Masquer la barre latérale"></a>

    <!-- Menu de navigation à droite -->
    <ul class="app-nav">
        <!-- Menu Utilisateur -->
        <li class="dropdown">
            <a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Ouvrir le menu Profil">
                <i class="fa fa-user fa-lg"></i> 
                <strong>Bienvenue : </strong>Admin
            </a>
            <ul class="dropdown-menu settings-menu dropdown-menu-right">
                <li>
                    <a class="dropdown-item" href="change-password.php">
                        <i class="fa fa-cog fa-lg"></i> Changer le mot de passe
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="profile.php">
                        <i class="fa fa-user fa-lg"></i> Profil
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="logout.php">
                        <i class="fa fa-sign-out fa-lg"></i> Déconnexion
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</header>
