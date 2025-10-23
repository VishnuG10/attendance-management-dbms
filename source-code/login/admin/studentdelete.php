<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $query="";
    $con=mysqli_connect($server,$username,$password,$dbname);
    if(isset($_POST['login'])){
        $usn=$_POST['usn'];
        if($usn!=null){
            $query="DELETE FROM students WHERE usn ='$usn'";
            $run=mysqli_query($con,$query) or die(mysqli_error());
            if($run){
                echo $usn;
                echo 'form submitted';
            }
            else{
                echo 'not submitted';
            }
           
        }
        
    }
    else{
        echo "no record found";
    }
?>