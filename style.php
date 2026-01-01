<?php
header("Content-Type: text/css; charset=UTF-8");

$theme = $_COOKIE["theme"] ?? "light";
$bg = ($theme === "dark") ? "#111" : "#fff";
$fg = ($theme === "dark") ? "#eee" : "#111";
$card = ($theme === "dark") ? "#1b1b1b" : "#f3f3f3";
?>
body {
  background: <?php echo $bg; ?>;
  color: <?php echo $fg; ?>;
  font-family: Arial, sans-serif;
  padding: 30px;
}
a { color: inherit; }
form, ul, p, h2 {
  max-width: 520px;
}
form {
  background: <?php echo $card; ?>;
  padding: 16px;
  border-radius: 10px;
}
input, select, button {
  padding: 10px;
  width: 100%;
  box-sizing: border-box;
}
button {
  cursor: pointer;
}
