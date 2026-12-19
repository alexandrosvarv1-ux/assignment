<?php
/** Μετατρέπει τους ειδικούς χαρακτήρες HTML πριν την εμφάνιση. */
function escape($text)
{
    return filter_var($text, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}

/** Επιστρέφει την τιμή ενός πεδίου φόρμας ως κείμενο. */
function post_value($name)
{
    if (isset($_POST[$name])) {
        return $_POST[$name];
    }
    return "";
}

/** Στέλνει τον browser σε άλλη σελίδα. */
function redirect($page)
{
    header("Location: " . $page);
    die();
}

/** Επιστρέφει το αντικείμενο ρόλου του συνδεδεμένου χρήστη ή null. */
function current_role()
{
    if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role_id"])) {
        return null;
    }

    switch ($_SESSION["role_id"]) {
        case ROLE_MEMBER:
            return new Member();
        case ROLE_LIBRARIAN:
            return new Librarian();
        default:
            return null;
    }
}

/** Χωρίς ενεργό session γίνεται ανακατεύθυνση στη σύνδεση. */
function require_login()
{
    $role = current_role();

    if ($role === null) {
        redirect("login.php");
    }
    return $role;
}

/** Εμφανίζει μια σελίδα του μενού μόνο στον σωστό ρόλο. */
function show_placeholder($page)
{
    $role = require_login();

    if ($role->canOpen($page)) {
        $menu = $role->getMenu();
        $title = $menu[$page];
        $text = "Η λειτουργία θα προστεθεί στο Β΄ μέρος της εργασίας.";
    } else {
        $title = "Forbidden Action";
        $text = "Ο ρόλος σου δεν έχει πρόσβαση σε αυτή τη σελίδα.";
    }

    include "includes/header.php";
    echo '<section class="panel status-panel">';
    if ($role->canOpen($page)) {
        echo '<span class="badge">Β΄ Μέρος</span>';
        echo "<h1>" . $title . "</h1>";
        echo "<p>" . $text . "</p>";
    } else {
        echo '<div class="message error status-box">';
        echo "<h1>" . $title . "</h1>";
        echo "<p>" . $text . "</p>";
        echo "</div>";
    }
    echo '<div class="actions"><a class="button secondary" href="dashboard.php">Επιστροφή στο dashboard</a></div>';
    echo "</section>";
    include "includes/footer.php";
}
?>
