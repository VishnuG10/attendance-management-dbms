<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $status=0;
    $con=mysqli_connect($server,$username,$password,$dbname);
    $adminid=$adminpw="";
    if(isset($_POST['login'])){
        $adminid=$_POST['adminid'];
        $adminpw=$_POST['adminpw'];
    }
    $sql="select adminid,adminpw from admin";
    $result=mysqli_query($con,$sql);
    $num=mysqli_num_rows($result);
    if($num>0){
        while($row=mysqli_fetch_assoc($result))
       { 
            $adminid_c=$row['adminid'];
            $adminpw_c=$row['adminpw'];
            if($adminid==$adminid_c && $adminpw
            ==$adminpw_c){
                $status=1;
                break;
            }
        }
        echo "<h1>Not Successful<h1>";
        if($status==1){
            header("Location:adminportal.php");
            exit();
        }
    }
    else{
        echo " no value in table";
    }
?>