<?php
session_start();
session_destroy();
header("Location: ../student_login.html");
exit();
?>
