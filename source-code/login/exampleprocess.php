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
                echo $tname;
                echo $subcode;
                echo 'form submitted';
            }
            else{
                echo 'not submitted';
            }
           
        }
        if($tid!=null){
            $query="update teachers set tid='$tid' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                echo $tid;
                echo $subcode;
                echo 'form submitted';
            }
            else{
                echo 'not submitted';
            }
           
        }
        if($tphno!=null){
            $query="update teachers set tphno='$tphno' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                echo $tphno;
                echo $subcode;
                echo 'form submitted';
            }
            else{
                echo 'not submitted';
            }
           
        }
        if($tpw!=null){
            $query="update teachers set tpw='$tpw' where subcode='$subcode'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                echo $tpw;
                echo $subcode;
                echo 'form submitted';
            }
            else{
                echo 'not submitted';
            }
           
        }
    }
?>