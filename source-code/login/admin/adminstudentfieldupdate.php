<!DOCTYPE html>
<html>
<title>Students Attendence Management System (STUDENT)</title>
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        a { text-decoration: none; }
        .mainhead {
            float: left;
            width: 100%;
            height: 110px;
            text-align: center;
            background-color: cyan;
        }
        .subhead{
            float: left;
            width: 100%;
            height: 50px;
            text-align: center;
            background-color: lightblue;
        }
        .main{
            float: left;
            width: 100%;
            height: 1000px;
            text-align: center;
        }
    </style>
</head>
<body>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>   <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Student Credentials Update</h3>
    </div>
    <div class="main" style="background-image: url('../1.jpg');background-repeat: no-repeat;">
        <form action="studentupdate.php" method="post">
            <br><br><br><br>
            <div class="container">

            <label for="usn"><b>USN(Mandatory)</b></label>
              <input type="text" id="usn" placeholder="Enter USN" name="usn" required><br><br>
              <label for="sname"><b>Name </b></label>
              <input type="text" id="sname" placeholder="Enter Student name" name="sname"><br><br>
                
              <label for="saddress"><b>Address</b></label>
              <input type="text" id="saddress" placeholder="Enter address" name="saddress"><br><br>
              
              <label for="sphno"><b>Phone number</b></label>
              <input type="text" id="sphno" placeholder="Update Phone number" name="sphno"><br><br>
              
              <label for="spw"><b>Password</b></label>
              <input type="text" id="spw" placeholder="Update Password" name="spw"><br><br>
              
              
                <input type="submit" id="btn" value="Update" name="login">
              
            </div>
          
            
          </form>
    </div>
</body>
</html>