<?php
/**
 * Ο ρόλος του βιβλιοθηκονόμου.
 */
class Librarian extends Role
{
    /** Όνομα του ρόλου. */
    public function getName()
    {
        return "Βιβλιοθηκονόμος";
    }

    /** Το μενού του βιβλιοθηκονόμου. */
    public function getMenu()
    {
        return [
            "manage_books.php" => "Διαχείριση βιβλίων",
            "manage_reservations.php" => "Διαχείριση κρατήσεων",
            "manage_loans.php" => "Διαχείριση δανεισμών"
        ];
    }
}
?>
