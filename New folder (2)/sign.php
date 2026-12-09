<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>login</title>
</head>
<body>
  
<!--   login Modal-1 -->
<div class="modal fade" id="exampleModalLon" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLon">Login</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="post">
            <div class="form-group">
              <label for="username">Username:</label>
              <input type="text" class="form-control" id="username" placeholder="Enter your username" required>
            </div>
            <div class="form-group">
              <label for="Number">Number:</label>
              <input type="Number" class="form-control" id="Number" placeholder="Contact Number" required>
            </div>
            <div class="form-group">
              <label for="email">Email:</label>
              <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
            </div>
           <div class="form-group">
    <label for="gender">Select your Gender:</label>
    <input list="genders" id="gender" name="gender" autocomplete="off">

    <datalist id="genders">
      <option value="Male">
      <option value="Female">
      <option value="Other">
    </datalist>
</div>
            <div class="form-group">
              <label for="password">New Password:</label>
              <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group">
              <label for="confirmPassword">Confirm Password:</label>
              <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm your password" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
            <button type="submit" class="btn btn-secondary">Cancel</button>
          </form>
      <div class="modal-footer">

        <button type="button" class="btn btn-primary">Sign </button>
      </div>
      
    </div>
  </div>
</div>

</body>
</html>