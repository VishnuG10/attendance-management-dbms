<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $con=mysqli_connect($server,$username,$password,$dbname);
    if(isset($_POST['login'])){
        $uname=$_POST['uname'];
        $pword=$_POST['pword'];
        $query="insert into users(uname,pword) values('$uname','$pword')";
        $run=mysqli_query($con,$query) or die(mysqli_error());
        if($run){
            echo 'form submitted';
        }
        else{
            echo 'not submitted';
        }
    }

?>