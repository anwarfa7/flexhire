<?php
session_start();
session_destroy();
header('Location: /flexhire/auth/login.php');
exit;
