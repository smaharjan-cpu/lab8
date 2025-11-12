<?php 
    $title = "Received";
    require_once './includes/header.php';
    require_once './db/conn.php';
?>
	<?php 
    If($_SERVER["REQUEST_METHOD"] == "POST"){
	 $email = mysqli_real_escape_string($conn, $_POST['email']);
      $address = mysqli_real_escape_string($conn, $_POST['address']);
      $city = mysqli_real_escape_string($conn, $_POST['city']);
      $province = mysqli_real_escape_string($conn, $_POST['province']);
      $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);

      $sql = "INSERT INTO client_info (email, address, city, province, postalcode)
              VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

      if (mysqli_query($conn, $sql)) {
          echo "Record added successfully!";
      } else {
          echo "Error: " . mysqli_error($conn);
      }
  }

    ?>
<?php 
    require_once './includes/footer.php';
 ?>
