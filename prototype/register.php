<?php
require_once "includes/init.php";

if (current_role() !== null) {
    redirect("dashboard.php");
}

$error = "";
$username = "";
$email = "";
$roleId = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = post_value("username");
    $email = post_value("email");
    $password = post_value("password");
    $roleId = post_value("role_id");
    $code = post_value("code");

    $validator = new Validator();
    $error = $validator->registrationError($username, $email, $password, $roleId, $code);

    if ($error === "") {
        if ($roleId == ROLE_MEMBER) {
            $roleId = ROLE_MEMBER;
        } else {
            $roleId = ROLE_LIBRARIAN;
        }

        $db = new Database();
        $user = new User($db);

        if ($user->findByEmail($email) !== null) {
            $error = "Υπάρχει ήδη λογαριασμός με αυτό το email.";
        } elseif ($user->register($username, $email, $password, $roleId)) {
            redirect("login.php?registered=1");
        } else {
            $error = "Η εγγραφή δεν ολοκληρώθηκε. Δοκίμασε ξανά.";
        }
    }
}

include "includes/header.php";
?>
<section class="panel form-panel">
  <div class="form-header">
    <h1>Εγγραφή</h1>
    <p class="muted">Δημιούργησε λογαριασμό μέλους ή βιβλιοθηκονόμου.</p>
  </div>
  <form id="register-form" method="post" action="register.php" novalidate>
    <label for="username">Όνομα χρήστη</label>
    <input type="text" id="username" name="username" required placeholder="π.χ. maria_k" value="<?php echo escape($username); ?>">
    <small>3 έως 30 λατινικά γράμματα, αριθμοί ή κάτω παύλες.</small>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required placeholder="name@example.com" value="<?php echo escape($email); ?>">

    <label for="password">Κωδικός πρόσβασης</label>
    <input type="password" id="password" name="password" required placeholder="••••••••">
    <small>8 έως 64 χαρακτήρες.</small>

    <label for="role_id">Ρόλος</label>
    <select id="role_id" name="role_id" required>
      <option value="">Επίλεξε ρόλο</option>
      <option value="<?php echo ROLE_MEMBER; ?>" <?php if ($roleId == ROLE_MEMBER) echo "selected"; ?>>Μέλος</option>
      <option value="<?php echo ROLE_LIBRARIAN; ?>" <?php if ($roleId == ROLE_LIBRARIAN) echo "selected"; ?>>Βιβλιοθηκονόμος</option>
    </select>

    <label for="code">Ειδικός κωδικός εγγραφής</label>
    <input type="text" id="code" name="code" required placeholder="Κωδικός από τη βιβλιοθήκη">

    <p id="form-error" class="message error" <?php if ($error === "") echo "hidden"; ?>><?php echo $error; ?></p>
    <button class="button button-full" type="submit">Δημιουργία λογαριασμού</button>
  </form>
  <p class="form-link">Έχεις ήδη λογαριασμό; <a href="login.php">Συνδέσου</a>.</p>
</section>
<script src="js/validate.js"></script>
<?php include "includes/footer.php"; ?>
