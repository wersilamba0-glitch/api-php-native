<?php
//password
$password = "223611143";

//mengenskripsi password
@$hash = password_hash($password, PASSWORD_DEFAULT);

echo "$hash";
?>