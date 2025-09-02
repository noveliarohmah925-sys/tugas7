<table border='1'>
    <th>No</th>
    <th>Nama</th>
<?php
for ($x = 0; $x <= 10; $x+=3) {
  echo "
    <tr>
        <th>".$x."</th>
        <th>Novelia".$x."</th>
    <tr>
";
}
?>
</table>