<?php require_once './includes/header.php'; ?>
<h1>Testing</h1>
       <form method="post" action="receive.php" class="row g-3">
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" name="email" class="form-control" id="inputEmail4" required>
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label">Address</label>
    <input type="text" name="address" class="form-control" id="inputAddress" required>
  </div>
  <div class="col-md-6">
    <label for="inputCity" class="form-label">City</label>
    <input type="text" name="city" class="form-control" id="inputCity" required>
  </div>
  <div class="col-md-4">
    <label for="inputState" class="form-label">Province</label>
    <select id="inputState" name="province" class="form-select" required>
      <option value="" disabled selected>Choose...</option>
      <option>Alberta</option>
      <option>British Columbia</option>
      <option>Manitoba</option>
        <option>New Brunswick</option>
        <option>Newfoundland and Labrador</option>
        <option>Northwest Territories</option>
        <option>Nova Scotia</option>
        <option>Nunavut</option>
        <option>Ontario</option>
        <option>Prince Edward Island</option>
        <option>Quebec</option>
        <option>Saskatchewan</option>
        <option>Yukon</option>
    </select>
  </div>
  <div class="col-md-2">
    <label for="inputZip" class="form-label">Area Code</label>
    <input type="text" name="postal_code" class="form-control" id="inputZip"   required>
  </div>
  <div class="col-12">
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Submit</button>
  </div>
  <div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-8">
                    <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
        </div>
    </div>
</div>
</form>
<div class="container mt-4">
  <form method="post" action="delete.php">
    <div class="row justify-content-center">
      <div class="col-3">
        <input type="number" class="form-control bg-success-subtle border-success" 
               name="client_id" placeholder="Primary Key" required>
      </div>
      <div class="col-5">
        <button type="submit" class="btn btn-danger w-100">
          To delete a record, click this button
        </button>
      </div>
    </div>
  </form>
</div>
    


<?php require_once './includes/footer.php'; ?>