<?php
/**
 * Διαχειρίζεται τη σύνδεση με τη βάση δεδομένων.
 */
class Database
{
    private $conn;

    /** Ανοίγει τη σύνδεση με τη βάση. */
    public function __construct()
    {
        try {
            $this->conn = new mysqli(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
        } catch (Exception $e) {
            die("Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.");
        }

        if ($this->conn->connect_error) {
            die("Δεν ήταν δυνατή η σύνδεση με τη βάση δεδομένων.");
        }
    }

    /**
     * Εκτελεί ένα ερώτημα SQL.
     * Οι τιμές του ερωτήματος πρέπει να έχουν ήδη ελεγχθεί με τον Validator.
     */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Κλείνει τη σύνδεση. */
    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
