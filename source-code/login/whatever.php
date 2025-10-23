<!DOCTYPE html>
<html>
<title>Students Attendence Management System (STUDENT)</title>
<head>
<!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">-->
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
            background-image: url("https://www.google.com/url?sa=i&url=https%3A%2F%2Funsplash.com%2Fs%2Fphotos%2Feducation-background&psig=AOvVaw2dVRD72dOIT8xrp1FJyUMJ&ust=1643984213706000&source=images&cd=vfe&ved=0CAsQjRxqFwoTCMiF0c_c4_UCFQAAAAAdAAAAABAI");
            background-repeat: no-repeat;
        }
        .button{
            color=cyan;
        }
    </style>
</head>
<body background-image: url(https://www.google.com/url?sa=i&url=https%3A%2F%2Funsplash.com%2Fs%2Fphotos%2Feducation-background&psig=AOvVaw2dVRD72dOIT8xrp1FJyUMJ&ust=1643984213706000&source=images&cd=vfe&ved=0CAsQjRxqFwoTCMiF0c_c4_UCFQAAAAAdAAAAABAI)>
<!--<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>   <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>-->
    <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Enter Type of user</h3>
    </div>
    <div class="main" style="background-image: url('https://www.google.com/url?sa=i&url=https%3A%2F%2Funsplash.com%2Fs%2Fphotos%2Feducation-background&psig=AOvVaw2dVRD72dOIT8xrp1FJyUMJ&ust=1643984213706000&source=images&cd=vfe&ved=0CAsQjRxqFwoTCMiF0c_c4_UCFQAAAAAdAAAAABAI');">
    <br><br><br><br>
        <button class= "btn btn-secondary" formtarget="_self" onclick="location.href='/login/student/studentlogin.php'">Student</button><br><br>
        <button class="btn btn-secondary" formtarget="_self" onclick="location.href='/login/teacher/teacherlogin.php'">Teacher</button><br><br>
        <button class="btn btn-secondary" formtarget="_self" onclick="location.href='/login/admin/adminlogin.php'">Admin</button><br><br>
    </div>