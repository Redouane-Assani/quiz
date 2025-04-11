<?php

require("../partials/verifyAdmin.php");
require("../libraries/databaseFunctions.php");





if (isset($_GET["user"])) {
    $userToDelete = $_GET["user"];
    deleteUser($userToDelete);
}

header("Location: ../admin.php");
