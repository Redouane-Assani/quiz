<?php
session_start();
if($_SESSION["authenticated"] != "admin"){
header('Location: /quiz214/index.php');
}
