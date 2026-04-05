<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/aboutus.css">
    <title>About us</title>
    <style>
        .large-textarea {
            height: 240px !important;
            resize: none;
            background: rgba(0, 0, 0, 0.1) !important;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            
        }
    </style>
</head>

<body>
    <?php
    include('navbar.php');
    ?>
    <div class="aboutus" style="background-color: #CDE8EF;width:100%;height:auto;">
        <div class="container ">
            <div class="pt-3 pb-3 d-flex flex-column justify-content-center align-items-center">
                <h1 style="color: #38534C ;">About us</h1>
                <h5 class=" text-center">Wisdom is Srilanka's leading multidisciplinary institute, with more than 130 staff and 2800 students from 10 different countries. Founded in 1996 in the heart of Srilanka, Wisdom was the first institute in Srilanka to welcome students of any religion and the first to welcome women on equal terms with men.</h5>
            </div>
            <hr>
            <div class="pt-5 ">
                <div class="row">
                    <div class="col-lg-5 col-sm-12 d-flex justify-content-center ">
                        <img src="images/lecturer.jpg" style="border-radius: 50%; width:200px; height: 200px; object-fit:cover;">
                    </div>
                    <div class="col-lg-7 col-sm-12 pb-3 pt-3 mt-sm-5 ">
                        <div class="text-sm-center text-lg-end">
                            <h4>Prof.Nadeeja Weerasinghe</h4>
                            <h6>Founder, Senior Lecturer</h6>
                        </div>
                        <div class="pt-3 text-sm-center text-lg-end">
                            <p>Prof. Nadeeja Weerasinghe is a highly dedicated lecturer with over 10 years of experience in teaching and research in the field of Computer Science and founder of Wisdom institute. She holds a PhD in Artificial Intelligence from the University of Moratuwa, and an MSc in Data Science from the University of Colombo. His areas of expertise include machine learning, software engineering, and data analytics.</p>
                        </div>
                        <div class="icon text-center">
                            <a href="#"><i class="bi bi-facebook me-3" style="color: black;"></i></a>
                            <a href="#"><i class="bi bi-twitter me-3" style="color: black;"></i></a>
                            <a href="#"><i class="bi bi-instagram" style="color: black;"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="history ps-0 pe-0 ps-lg-5 pe-lg-5">
        <h1 class=" mb-5">Our History</h1>
        <h5 style="line-height:2rem;">Founded in 1996,Wisdom institute began with a vision to provide quality education that bridges the gap between knowledge and practical experience. Over the years, the institute has grown into a trusted center for learning, offering a wide range of academic and professional programs.

            With a commitment to innovation, excellence, and student success,Wisdom institute continues to shape future leaders by combining modern teaching methods with a strong foundation of values and integrity.
        </h5>
        <h6 class="mt-3">We are Here....</h6>

    </div>
    <div class="container d-flex flex-column justify-content-center  feedback" style="width: 100%; height:100vh;">
        <h1>Add Feedback</h1>
        <p>Fill in the bellow form</p>
        <form>
            <div class="mb-4">
                <textarea class="form-control large-textarea" placeholder="Add your Feedback..."></textarea>
            </div>

            <button type="submit" class="btn btn-custom" style="background-color: #289DB9;">
                Submit
            </button>
        </form>


    </div>
    <?php 
    include('footer.php');
    ?>
















    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>