<?php
require_once __DIR__ . '/includes/functions.php';
session_destroy();
redirect_to('/feflas_system_final/login.php');
