<?php 
include 'admin/backend/db.php';


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Sign up</title>
</head>

<body>
    <!-- navbar-->
    <?php
    include("navbar.php")
    ?>


    
    <!--container1-->
    <div class="row" style="background-color: #CDE8EF; width: 100% ; height:auto;">
        <h3 style="color : #4E4A4A; text-align:center; padding-top:4px; padding-bottom:4px;"><b>REGISTER HERE</b></h3>
        <div class="col-lg-7 col-12">
            <div class=" container ms-4 mt-4 mb-4 " style="height:auto; width:100%; background-color: #7DC2D0; border-radius :10px; ">


                    <!--First name-->
                    <div class="row mb-3 align-items-center" style="padding-top:1rem;">
                        <label class="col-md-4 col-form-label">First name</label>
                        <div class="col-md-8">
                            <input type="text" id="first_name" class="form-control">
                        </div>
                    </div>

                    <!--Last name-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Last name</label>
                        <div class="col-md-8">
                            <input type="text" id="last_name" class="form-control">
                        </div>
                    </div>

                    <!--Email-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Email</label>
                        <div class="col-md-8">
                            <input type="text" id="email" class="form-control">
                        </div>
                    </div>

                    <!--User name-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">User name</label>
                        <div class="col-md-8">
                            <input type="text" id="username" class="form-control">
                        </div>
                    </div>

                    <!--password-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Password</label>
                        <div class="col-md-8">
                            <input type="text" id="password" class="form-control">
                        </div>
                    </div>

                    <!--Address-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Address</label>
                        <div class="col-md-8">
                            <input type="text" id="address" class="form-control">
                        </div>
                    </div>


                    <!--Telephone-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Telephone</label>
                        <div class="col-md-8">
                            <input type="text" id="telephone" class="form-control">
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Date of birth</label>
                        <div class="col-md-8">
                            <input type="date" id="dob" class="form-control">
                        </div>
                    </div>

                    <!--Gender-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Gender</label>
                        <div class="col-md-8">
                            <select id="gender" class="form-select" >
                                <option selected disabled>select</option>
                                <?php
                                $sql="SELECT * FROM gender";
                                $result=$conn->query($sql);
                                while($row=$result->fetch_assoc()){
                                    ?>
                                    <option value="<?php echo $row['id']?>"><?php echo $row['gender'] ?></option>

                                    <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!--class grade-->
                    <div class="row mb-3 align-items-center">
                        <label class="col-md-4 col-form-label">Class Grade</label>
                        <div class="col-md-8">
                            <select id="grade" class="form-select">
                                <option selected disabled>Select</option>
                                <?php 
                                $sql="SELECT * FROM grade";
                                $result=$conn->query($sql);
                                while($row=$result->fetch_assoc()){
                                    ?>
                                    <option value="<?php echo $row['id']?>"><?php echo $row['grade'] ?></option>
                                    <?php
                                } 
                                ?>
                                
                            </select>
                        </div>
                    </div>

                    <!--subjects-->
                    <div class="row mb-3 ">
                        <label class="col-md-4 col-form-label">Subject</label>
                        <div class="col-md-8  ">
                           <?php
                           $sql = "SELECT * FROM subject";
                           $result=$conn->query($sql);
                           while($row = $result->fetch_assoc()){
                            echo '<div class="form-check">';
                            echo '<input class="form-check-input" type="checkbox" name="subjects[]" value="'.$row['id'].'" id="subject'.$row['id'].'"> ';
                            echo '<label class="form-check-label" for="subject'.$row['id'].'">'.$row['subject'].'</label>';
                            echo '</div>';
                           }
                            
                           ?>

                        </div>

                    </div>


                    <!-- Register Button -->
                    <div class="text-end">
                        <button onclick="addStudent();" class="btn btn-custom text-white mb-3" style="background-color: #289DB9;" >
                            Register <i class="bi bi-person-plus"></i>
                        </button>
                    </div>

                        </div>
            
        </div>
        <!--col-md-6 pb-md-3 col-sm-12 pb-sm-3 col-lg-3-->
        <div class="col-5 ms-sm-0  ms-lg-2 col-lg-1 d-none d-lg-block "  href="#">
            <img src="images/Blue Waves Surfing Club Logo.png" style="height:auto; height:170px; padding-left:5rem; padding-top: 2rem;"><br>
            <img src="images/istockphoto-153068009-2048x2048.jpg"
                style="height:auto; height:550px; padding-left:4rem; padding-top: 8rem;">
        </div>


    </div>

    <!--footer-->
    <?php
    include("footer.php")
    ?>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/signup.js"></script>

</body>

</html>