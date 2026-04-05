<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>edit profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/editprofile.css">
</head>

<body>
  <?php
  include("navbar.php")
  ?>
  <div class="profile-container">
    <h2 class="text-center fw-bold mb-5 mt-1">Edit Your Profile</h2>

    <div class="row">
      <!-- Left Section: Profile -->
      <div class="col-md-4 text-center">
        <img
          src="images/image.png" width="50" height="50"
          alt="Profile Picture"
          class="profile-pic">
        <h5 class="mt-2">Theertha Weerasinghe</h5>
        <button class="btn btn-custom btn-primary btn-sm mt-3">Add new Profile picture</button>
        <br />
        <button class="btn btn-outline-secondary btn-sm mt-2">Delete</button>
      </div>

      <!-- Right Section: Basic Info -->
      <div class="col-md-8 ps-5">
        <h5 class="fw-semibold mb-4">Basic Info</h5>

        <form>
          <div class="row mb-3">
            <div class="col">
              <label class="form-label">First name</label>
              <input type="text" class="form-control" value="Theertha" />
            </div>
            <div class="col">
              <label class="form-label">Last name</label>
              <input type="text" class="form-control" value="Weerasinghe" />
            </div>
          </div>

          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" value="theerthanaadeeja" />
            </div>
            <div class="col">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="theerthaj@gmail.com" />
            </div>
          </div>

          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" />
            </div>
            <div class="col">
              <label class="form-label">Address</label>
              <input type="text" class="form-control" value="150/2, colombo road, kottawa" />
            </div>
          </div>

          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Phone number</label>
              <input type="text" class="form-control" value="0771588296" />
            </div>
            <div class="col">
              <label class="form-label">Class</label>
              <input type="text" class="form-control" value="Maths" />
            </div>
          </div>

          <div class="row mb-4 me-3">
            <div class="col">
              <label class="form-label">Grade</label>
              <select class="form-select">
                <option selected>Grade 7</option>
                <option>Grade 8</option>
                <option>Grade 9</option>
                <option>Grade 10</option>
              </select>
            </div>
          </div>

          <div class="d-flex justify-content-end me-3 mb-2 mt-2">
            <button type="submit" class="btn btn-custom btn-primary me-3">Save</button>
            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>
  <!-- footer section -->
  <?php
  include("footer.php")
  ?>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
</body>

</html>