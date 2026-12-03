<?php
require_once __DIR__ . '/../../includes/auth.php';

cerrar_sesion();
header('Location: ' . BASE_URL . '/views/auth/login.php?msg=salio');
exit;