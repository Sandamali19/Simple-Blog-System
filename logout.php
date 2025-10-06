<?php
session_start();

// Session එකේ තියෙන සියලුම දත්ත මකනවා
session_unset();

// Session එක වහලා දැම්මා
session_destroy();

// නැවතත් මුල් පිටුවට යවනවා
header("Location: index.php");
exit();
?>