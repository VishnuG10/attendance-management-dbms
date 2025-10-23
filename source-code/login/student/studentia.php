<!DOCTYPE html>
<html lang="en">
<style>
        a { text-decoration: none; }
        table, th, td {
        border: 1px solid black;
        border-spacing: 0px;
        margin: 70px 660px;
        padding: 3px 12px;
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
            height: 10px;
            text-align: center;
            margin: 10px 30px;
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
  <head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HTML 5 Boilerplate</title>
    <link rel="stylesheet" href="style.css">
    
  </head>
  <body>
  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>   <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Select your choice</h3>
    </div>
    <div class="main"><br><br><br>
      <form action='' method='post'>
          <label for='usn'>USN</label>
          <input type='text' id='usn' name='usn' required>
          <input type='submit' id='submit' name='submit'>
    </form> 
	<table><tr>
        <th>USN</th>
        <th>Subcode</th>
        <th>IA1</th>
        <th>IA2</th>
        <th>IA3</th>
        <th>Average</th></tr>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $subcode;$usn="";
            $con=mysqli_connect($server,$username,$password,$dbname);
            //echo "hello";
            
            if(isset($_POST['submit'])){
                $usn=$_POST['usn'];
                //echo $usn;
            }
                $sql="select * from iamarks where usn='$usn'";
                $result=mysqli_query($con,$sql);
                $num=mysqli_num_rows($result);
            
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr><td>".$row['usn']."</td><td>".$row['subcode']."</td><td>".$row['ia1']."</td><td>".$row['ia2']."</td><td>".$row['ia3']."</td><td>".$row['avg']."</td></tr>";
                }
            }
            else{
                echo "<div class='main'><h5>Table empty</h5></div>";
            }
            $con -> close();
        ?>
       </div>
    </table>
  </body>
</html>