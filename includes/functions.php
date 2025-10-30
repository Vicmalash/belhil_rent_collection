<?php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function flash_message() {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="alert alert-info">'.$_SESSION['flash'].'</div>';
        unset($_SESSION['flash']);
    }
}
?>