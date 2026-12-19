<?php
/**
 * Κοινή βάση για τους ρόλους (RBAC).
 */
abstract class Role
{
    /** Όνομα του ρόλου. */
    abstract public function getName();

    /** Πίνακας "αρχείο σελίδας" => "τίτλος". */
    abstract public function getMenu();

    /** Ελέγχει αν ο ρόλος έχει πρόσβαση στη σελίδα. */
    public function canOpen($page)
    {
        $menu = $this->getMenu();
        return isset($menu[$page]);
    }
}
?>
