<?php
session_start();
session_destroy();
header('Location: /order-management/login.php');
exit;
