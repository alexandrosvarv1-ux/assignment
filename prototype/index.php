<?php
require_once "includes/init.php";
include "includes/header.php";
?>
<section class="hero">
  <div class="hero-text">
    <span class="badge">Δημοτική Βιβλιοθήκη &middot; Αθήνα</span>
    <h1>Δημοτική Βιβλιοθήκη Πλατείας</h1>
    <p class="hero-lead">Δανείσου βιβλία, διάβασε στο αναγνωστήριο και γνώρισε τη συλλογή της βιβλιοθήκης μας.</p>
    <?php if (current_role() === null) { ?>
      <div class="actions">
        <a class="button" href="register.php">Εγγραφή μέλους</a>
        <a class="button secondary" href="login.php">Σύνδεση</a>
      </div>
    <?php } else { ?>
      <div class="actions">
        <a class="button" href="dashboard.php">Μετάβαση στο Dashboard</a>
      </div>
    <?php } ?>
  </div>
  <figure class="hero-media">
    <img src="pictures/library.jpg" alt="Πολυθρόνες αναγνωστηρίου μπροστά από ράφια με βιβλία">
    <figcaption>Φωτογραφία: <a href="https://unsplash.com/photos/a-library-with-books-on-shelves-Ud5MFQQV1F8">Denise Jans</a></figcaption>
  </figure>
</section>

<section class="features-grid" aria-label="Υπηρεσίες βιβλιοθήκης">
  <article class="feature-card">
    <h2>Κατάλογος βιβλίων</h2>
    <p>Αναζήτησε τίτλους, συγγραφείς και κατηγορίες από τη συλλογή της βιβλιοθήκης.</p>
  </article>
  <article class="feature-card">
    <h2>Κρατήσεις online</h2>
    <p>Κράτησε διαθέσιμα αντίτυπα εύκολα μέσα από τον λογαριασμό μέλους σου.</p>
  </article>
  <article class="feature-card">
    <h2>Διαχείριση δανεισμών</h2>
    <p>Παρακολούθησε ενεργούς δανεισμούς και ημερομηνίες επιστροφής με ασφάλεια.</p>
  </article>
</section>

<section class="info-grid">
  <div class="panel">
    <h2>Ωράριο λειτουργίας</h2>
    <dl class="hours">
      <dt>Δευτέρα &ndash; Παρασκευή</dt><dd>09:00 &ndash; 17:00</dd>
      <dt>Σάββατο</dt><dd>10:00 &ndash; 14:00</dd>
      <dt>Κυριακή</dt><dd>Κλειστά</dd>
    </dl>
    <div class="contact-box">
      <h3>Επικοινωνία</h3>
      <p>Ενδεικτική διεύθυνση: Κέντρο Αθήνας</p>
      <p>Τηλέφωνο: 210 000 0000</p>
    </div>
  </div>
  <div class="panel">
    <h2>Πού βρισκόμαστε</h2>
    <p class="muted">Ενδεικτική θέση στο κέντρο της Αθήνας.</p>
    <div id="map"></div>
  </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/map.js"></script>
<?php include "includes/footer.php"; ?>
