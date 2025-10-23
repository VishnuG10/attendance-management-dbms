<!DOCTYPE html>
<html>
<title>Students Attendence Management System (STUDENT)</title>
<head>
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
            height: 300px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Teacher Insert</h3>
    </div>
    <div class="main">
        <form action="exampleprocess.php" method="post">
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
                <input type="submit" id="btn" value="login" name="login">
              
            </div>
          
            
          </form>
    </div>
</body>
</html>