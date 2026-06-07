<?php
$koneksi = mysqli_connect("localhost","root","","find-your-beauty");
// cek koneksi
if (!$koneksi){
  die("Error koneksi: " . mysqli_connect_errno());
}
?>
