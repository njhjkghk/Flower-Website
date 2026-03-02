<?php
session_start();
session_unset();      // Tirtir dhammaan session variables
session_destroy();    // Jooji session-ka

header("Location: login.php"); // Ku celi login page
exit();