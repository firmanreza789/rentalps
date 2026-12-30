<?php
// proses logout, bersihan kabeh data session terus hapus session-na
require_once __DIR__ . '/config.php';

session_unset();
session_destroy();

header("Location: login.php?pesan=logout");
exit;
