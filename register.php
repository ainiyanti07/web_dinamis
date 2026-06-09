<?php
session_start();
session_destroy();
header('Location: /financeumkm/login.php');
exit;
