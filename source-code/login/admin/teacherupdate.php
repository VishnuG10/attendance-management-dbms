<html>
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
        <h3>Status</h3>
    </div>
<div class="main" style="background-image: url('../1.jpg');background-repeat: no-repeat;"><br><br><br>
<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $tid=null;
    $tname=null;
    //$subcode=null;
    $tphno=null;
    $tpw=null;
    $query="";
    $con=mysqli_connect($server,$username,$password,$dbname);
    if(isset($_POST['login'])){
        $tid=$_POST['tid'];
        $tname=$_POST['tname'];
        $subcode=$_POST['subcode'];
        $tphno=$_POST['tphno'];
        $tpw=$_POST['tpw'];
        if($tname!=null){
            $query="update teachers set tname='$tname' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
               // echo $tname;
                //echo $subcode;
                echo 'Form Submitted';
            }
            else{
                echo 'Not Submitted';
            }
           
        }
        if($tid!=null){
            $query="update teachers set tid='$tid' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
               // echo $tid;
                //echo $subcode;
                echo 'Form Submitted';
            }
            else{
                echo 'Not Submitted';
            }
           
        }
        if($tphno!=null){
            $query="update teachers set tphno='$tphno' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
               // echo $tphno;
                //echo $subcode;
                echo 'Form Submitted';
            }
            else{
                echo 'Not Submitted';
            }
           
        }
        if($tpw!=null){
            $query="update teachers set tpw='$tpw' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                //echo $tpw;
                //echo $subcode;
                echo 'Form Submitted';
            }
            else{
                echo 'Not Submitted';
            }
           
        }
    }
?>
</div>  
</body>
</html>