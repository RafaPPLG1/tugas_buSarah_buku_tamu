<?php 
require 'function.php';
run("INSERT IGNORE INTO users VALUES ('usr01','admin',?, 'admin')",'s',[password_hash('admin123',PASSWORD_DEFAULT)]);
run("INSERT IGNORE INTO users VALUES ('usr02','operator',?, 'operator')",'s',[password_hash('operator123',PASSWORD_DEFAULT)]);
echo 'OK. admin/admin123 & operator/operator123. Hapus install.php!';
