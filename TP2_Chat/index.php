<?php

session_start();

if (isset($_SESSION["user_id"])) {

    header("Location: chat.php");

} else {

    header("Location: connexion.php");

}

exit;