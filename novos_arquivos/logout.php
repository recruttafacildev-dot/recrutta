<?php
session_start();
<<<<<<< HEAD
session_unset();
session_destroy();

// Redireciona para a página inicial
header("Location: index.php");
exit();
?>
=======
session_destroy();
header("Location: login.php");
exit();
>>>>>>> f77853690fc431b619f7b714316b226df6bc3306

