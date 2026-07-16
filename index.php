<?php
session_start();

// Autoload Core dan Config secara manual demi kesederhanaan
require_once 'app/config/Database.php';
require_once 'app/core/App.php';
require_once 'app/core/Controller.php';

$app = new App();