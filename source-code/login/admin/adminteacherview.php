<!DOCTYPE html>
<html>
<title>Students Attendence Management System (TEACHER)</title>
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        a { text-decoration: none; }
        table, th, td {
        border: 1px solid black;
        border-spacing: 0px;
    }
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
            margin: 70px 630px;
            justify-content: center;
            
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
        <h3>Teacher Login</h3>
    </div>
    <div class="main">
	<table><tr>
        <th>Teacher-ID</th>
        <th>Teacher Name</th>
        <th>Subject code</th>
        <th>Ph no.</th>
        <th>Password</th>
    </tr>
    </div>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $con=mysqli_connect($server,$username,$password,$dbname);
            $sql="select * from teachers";
            $result=mysqli_query($con,$sql);
            $num=mysqli_num_rows($result);
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr><td>".$row['tid']."</td><td>".$row['tname']."</td><td>".$row['subcode']."</td><td>".$row['tphno']."</td><td>".$row['tpw']."</td></tr>";
                }
            }
            else{
                echo "Table empty";
            }
            $con -> close();
        ?>
    </table>
          
  </body>
</html>