<?php
session_start();                 // buka session yang sedang berjalan
session_destroy();               // hancurkan session
header("location: ./");          // kembali ke halaman login
?>