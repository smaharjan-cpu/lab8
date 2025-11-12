<?php
  $title = "Delete Record";
  require_once './includes/header.php';
  require_once './db/conn.php';

  // Check if the form was submitted
  if($_SERVER["REQUEST_METHOD"] == "POST") {
      // Get the client_id entered by the user
      $client_id = $_POST['client_id'];

      // Build the SQL DELETE query
      $sql = "DELETE FROM client_info WHERE client_id = '$client_id'";

      // Execute and check result
      if (mysqli_query($conn, $sql)) {
          if (mysqli_affected_rows($conn) > 0) {
              echo "<div class='alert alert-success text-center mt-4'>
                      Record with ID $client_id deleted successfully!
                    </div>";
          } else {
              echo "<div class='alert alert-warning text-center mt-4'>
                      No record found with ID $client_id.
                    </div>";
          }
      } else {
          echo "<div class='alert alert-danger text-center mt-4'>
                  Error deleting record: " . mysqli_error($conn) . "
                </div>";
      }
  }
  
  require_once './includes/footer.php';
?>
