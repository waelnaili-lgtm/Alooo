<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
start_session();

session_unset();
session_destroy();

header('Location: /wael/beatzZ/index.php');
exit;

