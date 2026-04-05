<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/class.css">
    <title>classes</title>

</head>

<body>
    <!-- navBar -->
    <?php
    include("navbar.php")
    ?>
    <!--classes-->
    <div class="container" style="height:auto;">
        <div style=" background-color:#289DB9; width:10rem; height:35px; ">
            <h2 style="color: white;  text-align:center;" class="mt-5 fs-3  ">Classes</h2>
        </div>

        <div class="d-flex justify-content-center justify-content-md-end " style="padding-bottom: 1rem; padding-top: 1rem;">
            <div>
                <select id="grade" class="selectcolor me-0 me-md-5 ">
                    <option value="0">Grade</option>
                    <option value="grade6"> Grade 6</option>
                    <option value="grade7"> Grade 7</option>
                    <option value="grade8"> Grade 8</option>
                    <option value="grade9"> Grade 9</option>
                    <option value="grade10"> Grade 10</option>
                    <option value="grade11"> Grade 11</option>
                </select>
            </div>
            <div>
                <select id="subjects" class="selectcolor">
                    <option value="0">Subject</option>
                    <option value=" Mathematics"> Mathematics</option>
                    <option value="Sinhala"> Sinhala</option>
                    <option value="Science"> Science</option>
                    <option value="English"> English</option>
                    <option value="Tamil"> Tamil</option>
                    <option value=" Japanese"> Japanese</option>
                </select>
            </div>
        </div>
        <div>
            <div class="row">

                <div class="col-md-6 col-sm-12 col-lg-3 pb-md-3 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 6</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Information and Communication</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                View
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" style="background-color:aqua; text-align: center;"
                                             id="exampleModalLabel">
                                                Information and Communication</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><b>Conducted by</b>- prof.Nadeeja </p>
                                            <p><b>Grade6</b>- Wed,12 pm to 2 pm</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <div class="col-md-6 pb-md-3 col-sm-12 pb-sm-3 col-lg-3 ">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 7</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Tamil</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">View</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-lg-3 col-sm-12 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 8</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Japanese</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">View</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-lg-3 col-sm-12 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 9</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Sinhala</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">View</a>
                        </div>
                    </div>
                </div>

            </div>

            <!--row2-->
            <div class="row">

                <div class="col-md-6 col-sm-12 col-lg-3 pb-md-3 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 6</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Information and Communication</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">View</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-sm-12 pb-sm-3 col-lg-3 ">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 7</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Tamil</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">View</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-lg-3 col-sm-12 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 8</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Japanese</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">view</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-lg-3 col-sm-12 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 9</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Sinhala</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">view</a>
                        </div>
                    </div>
                </div>

            </div>

            <!--row 3-->
            <div class="row">

                <div class="col-md-6 col-sm-12 col-lg-3 pb-md-3 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 6</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Information and Communication</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center; ">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">view</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-sm-12 pb-sm-3 col-lg-3 ">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 7</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Tamil</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">view</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-lg-3 col-sm-12 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 8</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Japanese</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">view</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 pb-md-3 col-lg-3 col-sm-12 pb-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" style="background-color:#3F5965; text-align: center;">Grade 9</h5>
                            <p class="card-text" style="background-color:#289DB9; text-align: center;">Sinhala</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Wed,12 pm to 2 pm</p>
                            <p class="card-text" style="background-color:#B5EDFB; text-align: center;">Fri,12 pm to 2 pm</p>
                            <a href="#" class="btn btn-primary" style="background-color:rgb(18, 113, 157); text-align: center;">view</a>
                        </div>
                    </div>
                </div>

            </div>




        </div>
    </div>
    </div>



    <?php
    include("footer.php")
    ?>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

