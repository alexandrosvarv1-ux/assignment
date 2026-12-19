<?php
/**
 * Έλεγχος εγκυρότητας των πεδίων στον server.
 * Τα μοτίβα δεν δέχονται εισαγωγικά, ώστε οι τιμές να μπαίνουν με ασφάλεια στην SQL.
 */
class Validator
{
    /** Όνομα χρήστη: 3 έως 30 λατινικά γράμματα, αριθμοί ή κάτω παύλα. */
    public function isUsername($username)
    {
        return strpos($username, "\n") === false
            && preg_match("/^[a-zA-Z0-9_]{3,30}$/", $username) === 1;
    }

    /** Έγκυρη διεύθυνση email. */
    public function isEmail($email)
    {
        return strlen($email) <= 100
            && filter_var($email, FILTER_VALIDATE_EMAIL)
            && preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email) === 1;
    }

    /** Κωδικός πρόσβασης: 8 έως 64 χαρακτήρες. */
    public function isPassword($password)
    {
        $length = strlen($password);
        return $length >= 8 && $length <= 64;
    }

    /** Ο κωδικός εγγραφής πρέπει να ταιριάζει με τον ρόλο. */
    public function isRoleCode($roleId, $code)
    {
        if (!filter_var($roleId, FILTER_VALIDATE_INT)) {
            return false;
        }
        return ($roleId == ROLE_MEMBER && $code === CODE_MEMBER)
            || ($roleId == ROLE_LIBRARIAN && $code === CODE_LIBRARIAN);
    }

    /** Επιστρέφει μήνυμα σφάλματος της εγγραφής ή κενό κείμενο. */
    public function registrationError($username, $email, $password, $roleId, $code)
    {
        if (!$this->isUsername($username)) {
            return "Το όνομα χρήστη χρειάζεται 3 έως 30 λατινικά γράμματα, αριθμούς ή κάτω παύλες.";
        }
        if (!$this->isEmail($email)) {
            return "Συμπλήρωσε ένα έγκυρο email.";
        }
        if (!$this->isPassword($password)) {
            return "Ο κωδικός πρόσβασης χρειάζεται 8 έως 64 χαρακτήρες.";
        }
        if (!$this->isRoleCode($roleId, $code)) {
            return "Ο κωδικός εγγραφής δεν ταιριάζει με τον ρόλο.";
        }
        return "";
    }
}
?>
