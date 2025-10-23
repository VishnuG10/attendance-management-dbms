<!DOCTYPE html>
<html>
<title>Students Attendence Management System (TEACHER)</title>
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
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>   <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

    <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Select your choice</h3>
    </div>
    <div class="main" style="background-image: url('../1.jpg');background-repeat: no-repeat;">
    <br><br><br><br>
<!--<form action="teacherchoice.php" method="post">
    
    <div class="container">
      <a href="updateattendence.php">Update Attendence</a><br><br>
      <a href="markattendence.php">Mark Attendence</a><br><br>
      <a href="iaupdate.php">Update IA MArks</a><br><br>
      <a href="iamark1.php">Mark IA-1 MArks</a><br><br>
      <a href="iamark2.php">Mark IA-2 MArks</a><br><br>
      <a href="iamark3.php">Mark IA-3 MArks</a><br><br>-->
      <button class= "btn btn-primary" formtarget="_self" onclick="location.href='updateattendence.php'">Update Attendance</button><br><br>
        <button class="btn btn-primary" formtarget="_self" onclick="location.href='markattendence.php'">Mark Attendance</button><br><br>
        <button class= "btn btn-primary" formtarget="_self" onclick="location.href='iaupdate.php'">Update IA Marks</button><br><br>
        <button class= "btn btn-primary" formtarget="_self" onclick="location.href='iamark1.php'">Mark IA-1 Marks</button><br><br>
        <button class= "btn btn-primary" formtarget="_self" onclick="location.href='iamark2.php'">Mark IA-2 Marks</button><br><br>
        <button class= "btn btn-primary" formtarget="_self" onclick="location.href='iamark3.php'">Mark IA-3 Marks</button><br><br>
    </div>
  
    
  </form>
</div>

</body>