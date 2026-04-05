function addStudent() {
  //alert("success");
  var first_name = document.getElementById("first_name").value;
  var last_name = document.getElementById("last_name").value;
  var email = document.getElementById("email").value;
  var username = document.getElementById("username").value;
  var password = document.getElementById("password").value;
  var address = document.getElementById("address").value;
  var telephone = document.getElementById("telephone").value;
  var dob = document.getElementById("dob").value;
  var gender = document.getElementById("gender").value;
  var grade = document.getElementById("grade").value;

  var subjects = [];
  var checkboxes = document.querySelectorAll(
    "input[name = 'subjects[]']:checked"
  );
  checkboxes.forEach((cb) => {
    subjects.push(cb.value);
  });
  //alert(first_name);
  //alert(last_name);
  //alert(email);
  //alert(username);
  //alert(password);
  //alert(address);
  //alert(telephone);
  //alert(dob);
  //alert(gender);
  //alert(grade);
  var formData = new FormData();

  formData.append("first_name", first_name);
  formData.append("last_name", last_name);
  formData.append("email", email);
  formData.append("username", username);
  formData.append("password", password);
  formData.append("address", address);
  formData.append("telephone", telephone);
  formData.append("dob", dob);
  formData.append("gender", gender);
  formData.append("grade", grade);

  subjects.forEach((sub) => {
    formData.append("subjects[]", sub);
  });
  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      var response = this.responseText;
      if (response === "required") {
        Swal.fire({
            title: 'Incomplete!',
            text: 'All fields are required',
            icon: 'info'
        }).then(() => window.location.href = 'signup.php');
      }else{
        Swal.fire({
          title: "Success!",
          text: "new record added successfully!",
          icon: "success",
          confirmButtonText: "OK",
        }).then(() => {
          window.location.href = "signup.php";
        });
      }
      /*if(response == "invalid bday"){
        Swal.fire({
            title: "Error!",
            text: "Invalid Birthday",
            icon: "error"
        }).then(() => window.location.href = "signup.php");
      }
      if(response == "only numbers"){
        Swal.fire({
            title: "Error!",
            text: "Phone number must contain only numbers",
            icon: "error"
        }).then(() => window.location.href = "signup.php");
      }
      if(response == "invalid phone"){
        Swal.fire({
            title: "Error!",
            text: "Phone number must be exactly 10 digits",
            icon: "error"
        }).then(() => window.location.href = "signup.php");
      }*/

    }
  };
  request.open("POST", "backend/save_student.php", true);
  request.send(formData);
}
