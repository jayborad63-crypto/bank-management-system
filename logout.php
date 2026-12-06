<?php
session_start();
session_destroy();
header("Location: phph.php");
$_SESSION['user_id'] = $id;
