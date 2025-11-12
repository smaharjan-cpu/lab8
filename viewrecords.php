<?php 
    $title = "View Records";
    require_once './includes/header.php';
    require_once './db/conn.php';     	
?>
	<h1 class="text-center mt-4">Client Records</h1>

<div class="container mt-4">
  <?php
    // SQL SELECT query
    $sql = "SELECT * FROM client_info WHERE 1";

    // Execute query
    $result = mysqli_query($conn, $sql);

    // Display all records
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            echo '<table class="table table-bordered table-striped">';
            echo '<thead><tr><th>ID</th><th>Email</th><th>Address</th><th>City</th><th>Province</th><th>Postal Code</th></tr></thead><tbody>';
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["client_id"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["address"] . "</td>";
                echo "<td>" . $row["city"] . "</td>";
                echo "<td>" . $row["province"] . "</td>";
                echo "<td>" . $row["postalcode"] . "</td>";
                echo "</tr>";
            }
            echo '</tbody></table>';
        } else {
            echo "<p>No records found.</p>";
        }
    } else {
        echo "Error executing query: " . mysqli_error($conn);
    }
  ?>
</div>
<?php 
    require_once './includes/footer.php';
 ?>
