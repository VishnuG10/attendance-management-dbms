<?php 
    $server="localhost";
    $username="root";
    $password="";
    $dbname="login";
    $con=mysqli_connect($server,$username,$password,$dbname);
    $subcode=$tpw="";
    $status=0;
    if(isset($_POST['login'])){
        $subcode=$_POST['subcode'];
        $tpw=$_POST['tpw'];
    }
    $sql="select subcode,tpw from teachers";
    $result=mysqli_query($con,$sql);
    $num=mysqli_num_rows($result);
    if($num>0){
        while($row=mysqli_fetch_assoc($result))
       { 
            $subcode_c=$row['subcode'];
            $tpw_c=$row['tpw'];
            if($subcode==$subcode_c && $tpw
            ==$tpw_c){
                $status=1;
                break;
            }
        }
        if($status==1){
            
            header("Location:teacheroptions.php");
            
            exit();
        }
        else{echo "<h3>Not Successful</h3>";}
    }
    else{
        echo "<h3>No value in table</h3>";
    }
?>