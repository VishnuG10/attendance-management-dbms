<!DOCTYPE html>
<html>
<title>Students Attendence Management System (STUDENT)</title>
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <style>
        a { text-decoration: none; }
        h5 {color: cyan;}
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
        <h3>Update Attendance</h3>
    </div>
    <div class="main" style="background-image: url('../1.jpg');background-repeat: no-repeat;">
        <form action="" method="post">
            <br><br><br><br>
            <div class="container">

            <label for="subcode"><b>Subcode*</b></label>
              <input type="text" id="subcode" placeholder="Enter Subcode" name="subcode" required><br><br>

              <label for="usn"><b>USN*</b></label>
              <input type="text" id="usn" placeholder="Enter USN" name="usn" required><br><br>

              <label for="datetime"><b>Date Time*</b></label>
              <input type="text" id="datetime" placeholder="dd-mm-yyyy HH:MM:SS" name="datetime" required><br><br>
                
              <label for="status"><b>Status</b></label>
              <input type="text" id="status" placeholder="Enter 'a' or 'p' "  name="status"><br><br>
              
            
              <label for="tpw"><b>Password</b></label>
              <input type="password" id="tpw" placeholder="Enter Password" name="tpw"><br><br>
                <input type="submit" id="btn" value="Submit" name="login">
              
            </div>
          
            
          </form><br>
   




<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $tid=null;$state=0;
    $tname=null;
    //$subcode=null;
    $tphno=null;
    $tpw=null;
    $query="";
    $con=mysqli_connect($server,$username,$password,$dbname);
    if(isset($_POST['login'])){
        $subcode=$_POST['subcode'];
        $usn=$_POST['usn'];
        $datetime=$_POST['datetime'];
        $status=$_POST['status'];
        $tpw=$_POST['tpw'];
        $query2="select subcode,tpw from teachers";
        $result2=mysqli_query($con,$query2);
        while($row=mysqli_fetch_assoc($result2)){
            $subcode_c=$row['subcode'];
            $tpw_c=$row['tpw'];
            if($subcode==$subcode_c && $tpw==$tpw_c){
                $state=1;}}
        /*if($subcode!=null){
            $query="update iamarks set subcode='$tname' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                echo $tname;
                echo $subcode;
                echo 'form submitted';
            }
            else{
                echo 'not submitted';
            }
           
        }*/
        if($state==1){
        if($usn!=null && $datetime!=null && $subcode!=null)
        {
            if($status=='a'){
            $query="update attendence set status='a' where subcode='$subcode' and usn='$usn' and datetime='$datetime'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                //echo $status;
                //echo $subcode;
                echo '<h5>Form Submitted</h5>';
            }
            else{
                echo '<h5>Not Submitted</h5>';
            }
            }
        elseif($status=='p'){
            $query="update attendence set status='p' where subcode='$subcode' and usn='$usn' and datetime='$datetime'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                //echo $status;
                //echo $subcode;
                echo '<h5>Form Submitted</h5>';
            }
            else{
                echo '<h5>Not Submitted</h5>';
            }
        }
        }
    }
    
        else{echo "<h5>Not Submitted</h5>";}
        
        
        
    }
?>
 </div>
</body>
</html>