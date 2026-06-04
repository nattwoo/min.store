<?php
session_start();
session_unset(); // Limpia todas las variables de sesión activas
session_destroy(); // Destruye la sesión por completo

header("Location: index.php");
exit();
?>