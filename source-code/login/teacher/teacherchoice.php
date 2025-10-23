<!DOCTYPE html>
<html>
<title>Students Attendence Management System (TEACHER)</title>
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
        .button {
            border: none;
            color: black;
            padding: 7px 35px;
            text-align: center;
            cursor: pointer;
            background-color: lightblue;
        }
    </style>
</head>
<body>
    <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Select your choice</h3>
    </div>
    <div class="main">
<form action="teacherchoice.php" method="post">
    <br><br><br><br>
    <div class="container">
      <!--<label for="update"></label>
      <input type="button" id="update" placeholder="Update" name="update"><br><br>
        
      <label for="view"></label>
      <input type="button" id="view" placeholder="View" name="view"><br><br>-->
      <a href="teacherupdate.php">update</a><br><br>
      <a href="teacherview.php">view</a>
    </div>
  
    
  </form>
</div>

</body>