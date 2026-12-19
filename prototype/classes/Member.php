<?php
/**
 * Ο ρόλος του μέλους.
 */
class Member extends Role
{
    /** Όνομα του ρόλου. */
    public function getName()
    {
        return "Μέλος";
    }

    /** Το μενού του μέλους. */
    public function getMenu()
    {
        return [
            "catalog.php" => "Κατάλογος βιβλίων",
            "my_reservations.php" => "Οι κρατήσεις μου",
            "my_loans.php" => "Οι δανεισμοί μου"
        ];
    }
}
?>
