<?php
$current = basename($_SERVER['PHP_SELF']);
$contacts_nonlus_nav = isset($pdo) ? $pdo->query("SELECT COUNT(*) FROM contacts WHERE lu=0")->fetchColumn() : 0;
$insc_attente_nav = isset($pdo) ? $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut='en_attente'")->fetchColumn() : 0;
?>
<nav class="navbar">
  <div class="navbar-inner">

    <!-- BRAND -->
    <a href="dashboard.php" class="navbar-brand">
      <img src="../images/logo.png" alt="A&C Academy" class="brand-logo"/>
      <div class="brand-text">
        <span class="brand-name">A&C Academy</span>
        <span class="brand-sub">Administration</span>
      </div>
    </a>

    <!-- NAV LINKS -->
    <div class="navbar-nav">
      <a href="dashboard.php" class="nav-link <?= $current==='dashboard.php'?'active':'' ?>">
        <i class="fi fi-rr-chart-pie-alt"></i> Dashboard
      </a>
      <div class="nav-dropdown">
        <button type="button" class="nav-link dropdown-toggle <?= in_array($current,['eleves.php','enseignants.php'])?'active':'' ?>">
          <i class="fi fi-rr-users"></i> Personnes <i class="fi fi-rr-angle-down" style="font-size:.65rem"></i>
        </button>
        <div class="dropdown-menu">
          <a href="eleves.php" class="dropdown-item <?= $current==='eleves.php'?'active':'' ?>">
            <i class="fi fi-rr-graduation-cap"></i> Élèves
          </a>
          <a href="enseignants.php" class="dropdown-item <?= $current==='enseignants.php'?'active':'' ?>">
            <i class="fi fi-rr-chalkboard-user"></i> Enseignants
          </a>
        </div>
      </div>
      <div class="nav-dropdown">
        <button type="button" class="nav-link dropdown-toggle <?= in_array($current,['emploi_temps.php','paiements.php','inscriptions.php'])?'active':'' ?>">
          <i class="fi fi-rr-book-open-cover"></i> Académique <i class="fi fi-rr-angle-down" style="font-size:.65rem"></i>
          <?php if($insc_attente_nav>0): ?><span class="nav-dot"></span><?php endif; ?>
        </button>
        <div class="dropdown-menu">
          <a href="inscriptions.php" class="dropdown-item <?= $current==='inscriptions.php'?'active':'' ?>">
            <i class="fi fi-rr-file-add"></i> Inscriptions
            <?php if($insc_attente_nav>0): ?><span class="dd-badge"><?= $insc_attente_nav ?></span><?php endif; ?>
          </a>
          <a href="emploi_temps.php" class="dropdown-item <?= $current==='emploi_temps.php'?'active':'' ?>">
            <i class="fi fi-rr-calendar"></i> Emploi du temps
          </a>
          <a href="paiements.php" class="dropdown-item <?= $current==='paiements.php'?'active':'' ?>">
            <i class="fi fi-rr-coins"></i> Paiements
          </a>
        </div>
      </div>
      <div class="nav-dropdown">
        <button type="button" class="nav-link dropdown-toggle <?= in_array($current,['contacts.php','actualites.php','notifications.php'])?'active':'' ?>">
          <i class="fi fi-rr-bell"></i> Communication <i class="fi fi-rr-angle-down" style="font-size:.65rem"></i>
          <?php if($contacts_nonlus_nav>0): ?><span class="nav-dot"></span><?php endif; ?>
        </button>
        <div class="dropdown-menu">
          <a href="contacts.php" class="dropdown-item <?= $current==='contacts.php'?'active':'' ?>">
            <i class="fi fi-rr-envelope"></i> Messages
            <?php if($contacts_nonlus_nav>0): ?><span class="dd-badge"><?= $contacts_nonlus_nav ?></span><?php endif; ?>
          </a>
          <a href="actualites.php" class="dropdown-item <?= $current==='actualites.php'?'active':'' ?>">
            <i class="fi fi-rr-newspaper"></i> Actualités
          </a>
          <a href="notifications.php" class="dropdown-item <?= $current==='notifications.php'?'active':'' ?>">
            <i class="fi fi-rr-bell"></i> Notifications
          </a>
        </div>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="navbar-right">
      <?php if($contacts_nonlus_nav>0): ?>
      <a href="contacts.php" class="navbar-notif">
        <i class="fi fi-rr-bell"></i>
        <span class="notif-count"><?= $contacts_nonlus_nav ?></span>
      </a>
      <?php endif; ?>
      <div class="navbar-admin">
        <div class="admin-ava"><?= strtoupper(substr($_SESSION['admin'],0,1)) ?></div>
        <div class="admin-info-nav">
          <span class="admin-nm"><?= htmlspecialchars($_SESSION['admin']) ?></span>
          <span class="admin-rl">Administrateur</span>
        </div>
      </div>
      <a href="logout.php" class="navbar-logout">
        <i class="fi fi-rr-sign-out-alt"></i>
      </a>
    </div>

  </div>
</nav>