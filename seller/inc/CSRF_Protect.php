<?php
class CSRF_Protect {

    public function insert_token() {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public function validate_token() {
        if (isset($_POST['csrf_token']) && isset($_SESSION['csrf_token'])) {
            if ($_POST['csrf_token'] === $_SESSION['csrf_token']) {
                return true;
            }
        }
        return false;
    }
}
