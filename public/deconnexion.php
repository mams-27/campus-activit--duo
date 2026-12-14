<?php
session_start();
session_unset();
session_destroy();

header("Location: activites.php", true, 302);
exit();