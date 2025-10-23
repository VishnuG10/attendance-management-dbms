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
<!--<form  method="post">
    
    <div class="container">
      <label for="update"></label>
      <input type="button" id="update" placeholder="Update" name="update"><br><br>
        
      <label for="view"></label>
      <input type="button" id="view" placeholder="View" name="view"><br><br>
      <a href="adminteacherfieldupdate.php">Update</a><br><br>
      <a href="mine.html">Insert</a><br><br>
      <a href="adminteacherfielddelete.php">Delete</a>-->
      <button class= "btn btn-primary" formtarget="_self" onclick="location.href='adminteacherfieldupdate.php'">Update</button><br><br>
        <button class="btn btn-primary" formtarget="_self" onclick="location.href='mine.html'">Insert</button><br><br>
        <button class= "btn btn-primary" formtarget="_self" onclick="location.href='adminteacherfielddelete.php'">Delete</button><br><br>
    </div>
  
    
  </form>
</div>

</body>