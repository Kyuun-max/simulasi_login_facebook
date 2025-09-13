<?php
ob_start(); // aktifkan output buffering
session_start();
session_unset();
session_destroy();

header("Location: index.html");
exit();
ob_end_flush();
