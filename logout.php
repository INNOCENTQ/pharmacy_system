<?php
// 1. Tangiza session kugira ngo ubashe kuyifunga
session_start();

// 2. Siba amakuru yose yari abitswe muri Session (nk'izina, id, n'ibindi)
session_unset();

// 3. Senya session burundu kuri server
session_destroy();

// 4. Subiza umukoresha kuri paji ya Login cyangwa Index
header("Location: login.php?msg=logout successful!");
exit();
?>
