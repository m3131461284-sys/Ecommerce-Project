<?php

session_start();

/* DESTROY SESSION */
session_destroy();

/* REDIRECT TO LOGIN PAGE */

header("Location: 70150549_login.php");

?>