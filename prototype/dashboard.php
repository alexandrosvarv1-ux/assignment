<?php
require_once "includes/init.php";
$role = require_login();
include "includes/header.php";
?>
<section class="panel dashboard-panel">
  <div class="dashboard-header">
    <div>
      <h1>Dashboard</h1>
      <p class="muted">Καλώς ήρθες, <strong><?php echo escape($_SESSION["username"]); ?></strong>.</p>
    </div>
    <span class="badge role-badge"><?php echo $role->getName(); ?></span>
  </div>
  <h2>Διαθέσιμες επιλογές</h2>
  <div class="dashboard-grid">
    <?php foreach ($role->getMenu() as $page => $title) { ?>
      <a class="menu-card" href="<?php echo $page; ?>">
        <span class="menu-card-title"><?php echo $title; ?></span>
        <span class="menu-card-arrow" aria-hidden="true">&rarr;</span>
      </a>
    <?php } ?>
  </div>
</section>
<?php include "includes/footer.php"; ?>
