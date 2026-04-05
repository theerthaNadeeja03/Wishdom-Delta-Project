//add subject
function addSubject() {
  var subjectname = document.getElementById("subjectname").value;
  //alert(subjectname);
  var formData = new FormData();

  formData.append("subjectname", subjectname);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      var response = this.responseText;
      if(response === "required"){
        Swal.fire({
            title: 'Incomplete!',
            text: 'Subject name field is required',
            icon: 'info'
        }).then(() => window.location.href = 'index.php');
      }else{
        Swal.fire({
        title: "Success!",
        text: "Subject added successfully!",
        icon: "success",
        confirmButtonText: "OK",
      }).then(() => {
        window.location.href = "index.php";
      });
      }  
      
    }
  };
  request.open("POST", "backend/addsubject.php", true);
  request.send(formData);
}

function tableload() {
  loadtable();
}
function loadtable() {
  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      document.getElementById("tableBody").innerHTML = this.responseText;
    }
  };
  request.open("GET", "backend/subjecttable.php", true);
  request.send();
}
//delete subject
function deletesubject(id) {
  //alert(id);
  var formData = new FormData();
  formData.append("id", id);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      var response = this.responseText;
       //alert(response);
      if (response === "sucess") {
        Swal.fire({
          title: "Are you sure?",
          text: "You won't be able to revert this!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if(result.isConfirmed){
                Swal.fire({
                    title: "Deleted!",
                    text: "Subject deleted successfully.",
                    icon: "success" 
                });
            }
            setTimeout(() => {
                window.location.href = "index.php";
            }, 2000);
        });
      } else {
        alert("Delete Failed" + reponse);
      }
    }
  };

  request.open("POST", "backend/deletesubject.php", true);
  request.send(formData);
}
//edit subject
function editsubject(id) { 
  var subject = document.getElementById('subject' + id).value;
  //alert(id);
  var formData = new FormData();
  formData.append("id",id);
  formData.append("subject", subject); 
 

  var request = new XMLHttpRequest();
  request.onreadystatechange = function(){
    if(this.readyState == 4 && this.status == 200){
      var response = this.responseText;
      if(response === "required"){
        Swal.fire({
            title: 'Incomplete!',
            text: 'Subject name field is required',
            icon: 'info'
        }).then(() => window.location.href = 'index.php');
      }else{
        Swal.fire({
        title: "Success!",
        text: "Subject edited successfully!",
        icon: "success",
        confirmButtonText: "OK",
      }).then(() => {
        window.location.href = "index.php";
      });
      }
    }
  };
  request.open("POST","backend/editsubject.php",true);
  request.send(formData);
}
function tableload() {
  loadtable();
}
function loadtable() {
  var request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      document.getElementById("tableBody").innerHTML = this.responseText;
    }
  };
  request.open("GET", "backend/subjecttable.php", true);
  request.send();
}

