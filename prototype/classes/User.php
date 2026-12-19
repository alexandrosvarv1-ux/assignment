<?php
/**
 * Λειτουργίες των χρηστών στη βάση δεδομένων.
 */
class User
{
    private $db;

    /** Δέχεται τη σύνδεση με τη βάση. */
    public function __construct($db)
    {
        $this->db = $db;
    }

    /** Επιστρέφει τον χρήστη με αυτό το email ή null. */
    public function findByEmail($email)
    {
        $result = $this->db->query("SELECT id, username, password_hash, role_id FROM users WHERE email='$email'");

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    /** Αποθηκεύει νέο χρήστη. Ο κωδικός αποθηκεύεται μόνο ως hash. */
    public function register($username, $email, $password, $roleId)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password_hash, role_id)
                VALUES ('$username', '$email', '$passwordHash', $roleId)";

        try {
            return $this->db->query($sql) === TRUE;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>
