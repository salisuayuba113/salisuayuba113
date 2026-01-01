  <?php 
  $hostname = 'localhost';
    $dbusrname = 'root';
    $dbpassword = '';
    $dbname = 'reg';
    $conn = mysqli_connect($hostname,$dbusrname, $dbpassword, $dbname);
    if (!$conn) {
        die('Connection Failed'. mysqli_error());
    }
  
  ?>
