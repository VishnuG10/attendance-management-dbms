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
        <h3>Teacher Credentials Update</h3>
    </div>
    <div class="main" style="background-image: url('../1.jpg');background-repeat: no-repeat;">
        <form action="teacherupdate.php" method="post">
            <br><br><br><br>
            <div class="container">

            <label for="subcode"><b>Subcode(Mandatory)</b></label>
              <input type="text" id="subcode" placeholder="Enter Password" name="subcode" required><br><br>
              <label for="tid"><b>Teacher ID</b></label>
              <input type="text" id="tid" placeholder="Enter Admin ID" name="tid"><br><br>
                
              <label for="tname"><b>Teacher Name</b></label>
              <input type="text" id="tname" placeholder="Enter Password" name="tname"><br><br>
              
              
              
              <label for="tphno"><b>Phone Number</b></label>
              <input type="text" id="tphno" placeholder="Enter Phone number" name="tphno"><br><br>
              
              <label for="tpw"><b>Password</b></label>
              <input type="text" id="tpw" placeholder="Set Password" name="tpw"><br><br>
                <input type="submit" id="btn" value="Update" name="login">
              
            </div>
          
            
          </form>
    </div>
</body>
</html>