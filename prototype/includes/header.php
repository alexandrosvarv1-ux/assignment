<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Δημοτική Βιβλιοθήκη Πλατείας</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-content">
      <a class="brand" href="index.php">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
          </svg>
        </span>
        <span>Βιβλιοθήκη Πλατείας</span>
      </a>
      <nav aria-label="Κύριο μενού">
        <a href="index.php">Αρχική</a>
        <?php if (current_role() !== null) { ?>
          <a href="dashboard.php">Dashboard</a>
          <a class="nav-button" href="logout.php">Αποσύνδεση</a>
        <?php } else { ?>
          <a href="login.php">Σύνδεση</a>
          <a class="nav-button" href="register.php">Εγγραφή</a>
        <?php } ?>
      </nav>
    </div>
  </header>
  <main class="container">
