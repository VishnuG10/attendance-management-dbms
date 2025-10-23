<!DOCTYPE html>
<html>
<title>Students Attendence Management System</title>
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
        <h3>Update IA Marks</h3>
    </div>
    <div class="main" style="background-image: url('../1.jpg');background-repeat: no-repeat;">
        <form action="iaupdate.php" method="post">
            <br><br><br><br>
            <div class="container">

            <label for="subcode"><b>Subcode*</b></label>
              <input type="text" id="subcode" placeholder="Enter Password" name="subcode" required><br><br>

              <label for="usn"><b>USN*</b></label>
              <input type="text" id="usn" placeholder="Enter USN" name="usn"><br><br>

              <label for="tid"><b>IA 1</b></label>
              <input type="text" id="ia1" placeholder="Enter IA 1 marks" name="ia1"><br><br>
                
              <label for="tname"><b>IA 2</b></label>
              <input type="text" id="ia2" placeholder="Enter IA 2 Marks" name="ia2"><br><br>
              
              
              
              <label for="tphno"><b> IA 3</b></label>
              <input type="text" id="ia3" placeholder="Enter IA 3 marks" name="ia3"><br><br>
              
              <label for="tpw"><b>Password</b></label>
              <input type="text" id="tpw" placeholder="Enter Password" name="tpw"><br><br>
                <input type="submit" id="btn" value="Submit" name="login">
              
            </div>
          
            
          </form>
    




<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $tid=null;
    $tname=null;
    $tphno=null;
    $tpw=null;$row9=[];
    $query="";$status=0;
    $con=mysqli_connect($server,$username,$password,$dbname);
    if(isset($_POST['login'])){
        $subcode=$_POST['subcode'];
        $usn=$_POST['usn'];
        $ia1=$_POST['ia1'];
        $ia2=$_POST['ia2'];
        $ia3=$_POST['ia3'];
        $tpw=$_POST['tpw'];
        $query2="select subcode,tpw from teachers";
        $result2=mysqli_query($con,$query2);
        while($row=mysqli_fetch_assoc($result2)){
            $subcode_c=$row['subcode'];
            $tpw_c=$row['tpw'];
            if($subcode==$subcode_c && $tpw==$tpw_c){
        /*$query="select subcode,usn from iamarks where usn='$usn' and subcode='$subcode'";
        $run=mysqli_query($con,$query) or die(mysqli_error());
        $row=mysqli_fetch_assoc($run);
        if($row){*/$status=1;}
        }
            if($status==1){
                if($ia1!=null){
                    $query="update iamarks set ia1='$ia1' where subcode='$subcode' and usn='$usn'";
                    $run=mysqli_query($con,$query) or die(mysqli_error());
                    /*if($run){
                        //echo $ia1;
                        //echo $subcode;
                        echo '<h5>Form Submitted</h5>';
                    }
                    else{
                        echo '<h5>not submitted</h5>';
                    }*/
                    $abc="update iamarks set  avg=((ia1+ia2+ia3)/3) where subcode='$subcode'";
                    $resabc=mysqli_query($con,$abc) or die('error');

                
                }
                if($ia2!=null){
                    $query="update iamarks set ia2='$ia2' where subcode='$subcode' and usn='$usn'";
                    $run=mysqli_query($con,$query) or die(mysqli_error());
                    /*if($run){
                        //echo $ia2;
                        //echo $subcode;
                        echo '<h5>Form Submitted</h5>';
                    }
                    else{
                        echo '<h5>Not Submitted</h5>';}*/
                        $abc="update iamarks set  avg=((ia1+ia2+ia3)/3) where subcode='$subcode'";
                        $resabc=mysqli_query($con,$abc) or die('error');
                
                }
                if($ia3!=null){
                    $query="update iamarks set ia3='$ia3' where subcode='$subcode' and usn='$usn'";
                    $run=mysqli_query($con,$query) or die(mysqli_error());
                    /*if($run){
                        //echo $ia3;
                        //echo $subcode;
                        echo '<h5>Form Submitted</h5>';
                    }
                    else{
                        echo '<h5>Not Submitted</h5>';
                    }*/
                    $abc="update iamarks set  avg=((ia1+ia2+ia3)/3) where subcode='$subcode'";
                    $resabc=mysqli_query($con,$abc) or die('error');
                
                }
                $query8="select * from low_ia where usn='$usn'";
                $result8=mysqli_query($con,$query8);
                $num8=mysqli_num_rows($result8);
                $query9="select avg from iamarks where usn='$usn'";
                $result9=mysqli_query($con,$query9);
                $row9=mysqli_fetch_assoc($result9);
                echo $row9['avg'];
                echo $num8;
                while($row9){
                if($row9['avg']<10 && $num8==0){
                    echo $row9['avg'];
                    $query7="insert into low_ia values('$usn','$subcode')";
                    $result7=mysqli_query($con,$query7);
                }
                }
                echo "<br><h5>Form Submit</h5>";
                
            }
            else{
                echo "<br><h5>Not Submitted</h5>";
            }
    }
?>
</div>
</body>
</html>