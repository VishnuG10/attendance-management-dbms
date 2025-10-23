<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $status=0;
    $con=mysqli_connect($server,$username,$password,$dbname);
    $usn=$spw="";
    if(isset($_POST['login'])){
        $usn=$_POST['usn'];
        $spw=$_POST['spw'];
    }
    $sql="select usn,spw from students";
    $result=mysqli_query($con,$sql);
    $num=mysqli_num_rows($result);
    if($num>0){
        while($row=mysqli_fetch_assoc($result))
       { 
            $usn_c=$row['usn'];
            $spw_c=$row['spw'];
            if($usn==$usn_c && $spw
            ==$spw_c){
                $status=1;
                break;
            }
        }
        echo "<h3>Not Successful</h3>";
        if($status==1){
            header("Location:studentportal.php");
            exit();
        }
    }
    else{
        echo "<h3>no value in table</h3>";
    }
?>