<!DOCTYPE html>
<html lang="en">
<style>
        a { text-decoration: none; }
        table{display: inline-block;
        float:left;
        margin: 70px 80px;}
        .t1 table, th, td {
        border: 1px solid black;
        border-spacing: 0px;
        padding: 3px 40px;
        
    }
        .t2 table, th, td {
        border: 1px solid black;
        border-spacing: 0px;
        padding: 3px 40px;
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
  <head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Attendance</title>
    <link rel="stylesheet" href="style.css">
    
  </head>
  <body>
  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>   <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Attendance</h3>
    </div>
    <div class="main"><br><br><br>
      <form action='' method='post'>
          <label for='subcode'>Subcode</label>
          <input type='text' id='subcode' name='subcode' required>
          <input type='submit' id='submit' name='submit'>
    </form>
    
	<table class="t1"><tr>
        <th>USN</th>
        <th>Subcode</th>
        <th>Date-time</th>
        <th>Status</th></tr>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $subcode="";
            $con=mysqli_connect($server,$username,$password,$dbname);
            //echo "hello";
            
            if(isset($_POST['submit'])){
                $subcode=$_POST['subcode'];
                //echo $subcode;
            }
                $sql="select * from attendence where subcode='$subcode'";
                $result=mysqli_query($con,$sql);
                $num=mysqli_num_rows($result);
            
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr><td>".$row['usn']."</td><td>".$row['subcode']."</td><td>".$row['datetime']."</td><td>".$row['status']."</td></tr>";
                }
            }
            else{
                echo "Table empty";
            }
            $con -> close();
        ?>
    </table>

    <table class="t2">
        <tr><th>USN</th>
        <th>Percentage</th>
        <th>Status</th></tr>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $subcode="";
            $con=mysqli_connect($server,$username,$password,$dbname);
            //echo "hello";
            
            if(isset($_POST['submit'])){
                $subcode=$_POST['subcode'];
                //echo $subcode;
            }
                $sql="select *,(case when a.percentage<75 then 'Low' else '' end) as Status from attendence_perc a where subcode='$subcode'";
                $result=mysqli_query($con,$sql);
                $num=mysqli_num_rows($result);
            
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr><td>".$row['usn']."</td><td>".$row['percentage']."</td><td>".$row['Status']."</td></tr>";
                }
            }
            else{
                echo "Table empty";
            }
            $con -> close();
        ?>
        </div>
    </table>
  </body>
</html>