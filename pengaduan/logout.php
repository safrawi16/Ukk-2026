<?php
session_start();
session_destroy();
header('Location: pengaduan_publik.php');
exit;
