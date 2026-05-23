<?php

session_start();

session_destroy();

header('Location: /orientaldream/loginOrientalDream/login/login.php');

exit;