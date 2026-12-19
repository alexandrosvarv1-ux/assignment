<?php
require_once "includes/init.php";

if (current_role() !== null) {
    redirect("dashboard.php");
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = post_value("email");
    $password = post_value("password");
    $validator = new Validator();

    if (!$validator->isEmail($email) || !$validator->isPassword($password)) {
        $error = "Συμπλήρωσε έγκυρο email και κωδικό πρόσβασης.";
    } else {
        $db = new Database();
        $user = new User($db);
        $account = $user->findByEmail($email);

        if ($account !== null && password_verify($password, $account["password_hash"])) {
            $_SESSION["user_id"] = $account["id"];
            $_SESSION["username"] = $account["username"];
            $_SESSION["role_id"] = $account["role_id"];
            redirect("dashboard.php");
        }
        $error = "Το email ή ο κωδικός πρόσβασης είναι λάθος.";
    }
}

include "includes/header.php";
?>
<section class="panel form-panel">
  <div class="form-header">
    <h1>Σύνδεση</h1>
    <p class="muted">Συνδέσου στον λογαριασμό σου για πρόσβαση στο dashboard.</p>
  </div>
  <?php if (isset($_GET["registered"])) { ?>
    <p class="message">Η εγγραφή ολοκληρώθηκε. Μπορείς να συνδεθείς.</p>
  <?php } ?>
  <form id="login-form" method="post" action="login.php" novalidate>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required placeholder="name@example.com" value="<?php echo escape($email); ?>">

    <label for="password">Κωδικός πρόσβασης</label>
    <input type="password" id="password" name="password" required placeholder="••••••••">

    <p id="form-error" class="message error" <?php if ($error === "") echo "hidden"; ?>><?php echo $error; ?></p>
    <button class="button button-full" type="submit">Σύνδεση</button>
  </form>
  <p class="form-link">Χρειάζεσαι λογαριασμό; <a href="register.php">Κάνε εγγραφή</a>.</p>
</section>
<script src="js/validate.js"></script>
<?php include "includes/footer.php"; ?>
