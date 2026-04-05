<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>admin dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/adminstyle.css" rel="stylesheet">
  <style>
    .table tbody tr .table-active {
      background-color: #29E81C !important;
    }

    .table thead tr th {
      background-color: #003399 !important;
      color: white !important;
    }

    .table tbody tr td {
      background-color: #57D9ED !important;

    }

    .btn {
      background-color: #289DB9 !important;
      border: none !important;
    }

    .edit {
      color: #003399;
    }

    .delete {
      color: #b70707ff;

    }

    .card-1 {
      width: 100%;
    }


    .form-container {
      background-color: white;
      border: 2px solid black;
      border-radius: 20px;
      padding: 30px 40px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);

    }

    .form-label {
      font-weight: 500;
    }

    .searchbar {
      cursor: pointer;
      background-color: #ffff;
      color: black;
      width: 100%;
      height: 40px;
      border: none;
      border-radius: 10px;

    }
  </style>
</head>

<body onload="tableload();" style="background-color: #CDE8EF;">
  <div class="container">
    <div class="container-fluid d-flex flex-row justify-content-center align-items-center"
      style="width:100%; height:10vh;">
      <img src="../assets/Blue Waves Surfing Club Logo.png" width="100" height="100" class="me-5 ">
      <h1>Admin Dashboard</h1>
    </div>
    <div class="row d-flex justify-content-center align-items-center">

      <div class="col-lg-3 mb-3 mb-lg-0 col-sm-6 col-12">
        <div class="card card-1">
          <h4>TODAY CLASSES</h4>
          <h3>5</h3>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 col-12">
        <div class="card card-1">
          <h4>STUDENTS</h4>
          <h3>755</h3>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 mt-3 col-12 mt-lg-0">
        <div class="card card-1">
          <h4>TODAY INCOME</h4>
          <h3>LKR 2M</h3>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 mt-3 col-12 mt-lg-0">
        <div class="card card-1">
          <h4>TOTAL PROFIT</h4>
          <h3>LKR 1.5M</h3>
        </div>
      </div>

      <div class="mt-3 ">
        <div class="row">
          <div class="col-xl-6 col-sm-12 pt-sm-4 pb-sm-4">
            <div>
              <canvas id="myChart"></canvas>
            </div>


          </div>
          <div class="col-xl-6 col-sm-12 pt-sm-4 pb-sm-4">
            <div>
              <canvas id="mybarChart"></canvas>
            </div>
          </div>
        </div>
      </div>


    </div>
    <hr>
    <div class="student_management" style="width: 100%;height:auto;">
      <h2>Student Management</h2>
      <div class="table-responsive">
        <table class="table table-hover table-bordered mt-3">
          <thead>
            <tr>
              <th>Register Date</th>
              <th>Student ID</th>
              <th>Grade</th>
              <th>Subject</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>2022/10/1</td>
              <td>01023</td>
              <td>10</td>
              <td>1</td>
              <td class="table-active">Pending</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2025/4/5</td>
              <td>12573</td>
              <td>8</td>
              <td>1</td>
              <td>Active</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2025/4/5</td>
              <td>12593</td>
              <td>7</td>
              <td>4</td>
              <td>Active</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2023/2/1</td>
              <td>12973</td>
              <td>11</td>
              <td>2</td>
              <td class="table-active">Pending</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2025/4/5</td>
              <td>12223</td>
              <td>6</td>
              <td>2</td>
              <td>Active</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2022/5/12</td>
              <td>15235</td>
              <td>8</td>
              <td>2</td>
              <td class="table-active">Pending</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2023/10/5</td>
              <td>12310</td>
              <td>10</td>
              <td>3</td>
              <td>Active</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2024/4/10</td>
              <td>56724</td>
              <td>9</td>
              <td>1</td>
              <td class="table-active">Pending</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>2025/7/9</td>
              <td>65443</td>
              <td>6</td>
              <td>3</td>
              <td>Active</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
    <hr>
    <div class="subject_management" style="width: 100%;height:auto;">
      <h2>Subject Management</h2>
      <div class="d-flex gap-3">
        <h3>Add Subject</h3>
        <button class="btn btn-primary" data-bs-target="#addSubjectModal" data-bs-toggle="modal">Add</button>
        <!--modal start-->
        <div class="modal" id="addSubjectModal" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h3 class="modal-title" style="color: #003399">Add New Subject</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form id="subjectForm">
                  <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" id="subjectname" class="form-control" placeholder="Enter subject name" required>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button onclick="addSubject();" type="button" class="btn btn-primary">Add subject</button>
              </div>
            </div>
          </div>
        </div>
        <!--modal end-->

      </div>
      <div class="table-responsive">
        <table  class="table table-hover mt-3 table-bordered">
          <thead>
            <tr>
              <th>Subject_ID</th>
              <th>Subject</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="tableBody">
          </tbody>
        </table>
      </div>

    </div>
    <hr>
   
    <!--Add class start-->
    <h2 class="mb-3">Add Class</h2>
    <div class="add_class mb-4 d-flex justify-content-center align-items-center">
      <div class="form-container" style="width: 80%;height:auto;">
        <form>
          <div class="mb-3">
            <label class="form-label">Subject</label>
            <select class="form-select">
              <option>Select subject</option>
              <option>English</option>
              <option>sinhala</option>
              <option>history</option>
              <option>science</option>
              <option>mathematics</option>
              <option>Japanes</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Grade</label>
            <select class="form-select">
              <option>Select Grade</option>
              <option>Grade 6</option>
              <option>Grade 7</option>
              <option>Grade 8</option>
              <option>Grade 9</option>
              <option>Grade 10</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Date</label>
            <select class="form-select">
              <option>Select Day</option>
              <option>Sunday</option>
              <option>Monday</option>
              <option>Tuesday</option>
              <option>Wednesday</option>
              <option>Thursday</option>
              <option>Friday</option>
              <option>Saturday</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Time</label>
            <select class="form-select">
              <option>Select Time</option>
              <option>8 - 10</option>
              <option>11 - 1</option>
              <option>2 - 4</option>
              <option>5 - 7</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Note</label>
            <textarea class="form-control" placeholder="Type Here..."></textarea>
          </div>

          <div class="text-end">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
    <!--Add class end-->
    <hr>
    <div class="edit_class" style="width: 100%;height:auto;">
      <h2>Edit Class</h2>
      <div class="searchbar_container " style="width: 50%;">
        <button class="searchbar mt-3 mb-3 shadow" type="search" placeholder="Search...">Search Here...</button>
      </div>
      <div class="table-responsive">
        <table class="table table-hover table-bordered mt-3">
          <thead>
            <tr>


            
              <th>Subject</th>
              <th>Grade</th>
              <th>Time</th>
              <th>Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Science</td>
              <td>7</td>
              <td>8.00AM - 10.00AM</td>
              <td>Sunday</td>
              <td class="table-active">Unavailable</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>Science</td>
              <td>7</td>
              <td>2.00PM - 4.00PM</td>
              <td>Monday</td>
              <td>Available</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>mathematics</td>
              <td>10</td>
              <td>8.00AM - 10.00AM</td>
              <td>Saturday</td>
              <td>Available</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
            <tr>
              <td>History</td>
              <td>9</td>
              <td>4.00PM - 6.00PM</td>
              <td>Sunday</td>
              <td class="table-active">Unavailable</td>
              <td>
                <button><i class="edit bi bi-pen-fill "></i></button>
                <button><i class="delete bi bi-trash-fill"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>


  </div>





  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/index.js"></script>
  <script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        datasets: [{
          label: 'Monthly Profit Percentage',
          data: [12, 19, 3, 5, 2, 3],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            position: 'right'
          }
        }
      }
    });
  </script>
  <script>
    const ctx1 = document.getElementById('mybarChart');

    new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        datasets: [{
            label: 'Income',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 1
          },
          {
            label: 'Expenses',
            data: [12, 19, 3, 5, 2, 3],
            borderWidth: 1
          }

        ]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            position: 'right'
          }
        }
      }
    });
  </script>




</body>

</html>