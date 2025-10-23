<!DOCTYPE html>
<html>
<title>Students Attendence Management System (TEACHER)</title>
<head>
    <style>
        a { text-decoration: none; }
        table, th, td {
        border: 1px solid black;
        border-spacing: 0px;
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
            height: 300px;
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
    <div class="mainhead">
        <h1 style="color:black">STUDENTS ATTENDENCE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="subhead">
        <h3>Teacher Login</h3>
    </div>
    <div class="main">
        <a href="example.php">click</a>
<form action="" action="example.php" method="post">
    <br><br><br><br>
    <div class="container">
      <label for="subcode"><b>Subcode</b></label>
      <input type="text" id="subcode" placeholder="Enter Subject Code" name="subcode"><br>
  
        
      <label for="tpw"><b>Password</b></label>
      <input type="password" id="tpw" placeholder="Enter Password" name="tpw"><br>
        
      
        <label for="datetime"><b>Subcode</b></label>
      <input type="text" id="datetime" placeholder="yyyy-mm-dd HH:MM:SS" name="datetime"><br><br>
      <input type='submit' id='btn' value='submit' name='submit'>
      
    </div>
  
    
  </form>
  <table><tr>
        <th>USN</th>
        <th>Name</th>
        <th>Address</th>
        <th>Ph no.</th>
        <th>status(tick if absent)</th>
        <tr>submit</tr></tr>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $status=null;
            $query;$subcode_c;$tpw_c;
            $result1="";
            $state=0;
            $result2="";
            $subcode;
            $datetime;$check;
            $query2="";
            $con=mysqli_connect($server,$username,$password,$dbname);
            $sql="select usn,sname,saddress,sphno from students";
            $result=mysqli_query($con,$sql);
            $num=mysqli_num_rows($result);
            $array=[];
            $count=0;
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr>
                    <td>".$row['usn']."</td>
                    <td>".$row['sname']."</td>
                    <td>".$row['saddress']."</td>
                    <td>".$row['sphno']."</td>
                    <td>
                    <form action='' method='post'>
                    <input type='checkbox' name='status' value='absent'></form></td></tr>";
                    $count+=1;
                    //echo $count;
                    $usn=$row['usn'];
                    $row['value']=$num;
                    //echo $num."<br>";
                    //var_dump($row);
                    //if(isset($_POST['submit'])){
                      //  $subcode=$_POST['subcode'];
                        //$datetime=$_POST['datetime'];
                        //echo $subcode;
                        //echo $datetime;
                        //echo $usn;
                }
                    
                    
            }
                //echo "<form action=''' method='post'><input type='submit' id='btn' value=login' name='login'></form>";
                
            else{
                echo "Table empty";
            }
            if($num>0)
            {
                if(isset($_POST['submit'])){
                    $subcode=$_POST['subcode'];
                    $tpw=$_POST['tpw'];
                    $datetime=$_POST['datetime'];
                
                
                $query2="select subcode,tpw from teachers";
                $result2=mysqli_query($con,$query2);
                //$num=mysqli_num_rows($result2);
                while($row=mysqli_fetch_assoc($result2))
                {
                    $subcode_c=$row['subcode'];
                    $tpw_c=$row['tpw'];
                    
                    if($subcode==$subcode_c && $tpw==$tpw_c){
                        $state=1;
                        $sql="select usn,sname,saddress,sphno from students";
                    $result=mysqli_query($con,$sql);
                    while($row=mysqli_fetch_assoc($result))
                    {
                        //var_dump($row);
                        $usn=$row['usn'];
                        echo $usn."<br>";
                        $check=isset($_POST['absent']);
                        var_dump($check);
                        if(isset($_POST['status']) && $_POST['status']=='absent'){
                            echo "hello";
                            
                                echo "Chosen colour : ".$value.'<br/>';
                                
                              $query="insert into attendence values ('$usn','$datetime','$subcode','a')";
                                $result1=mysqli_query($con,$query) or die('error');
    
                               echo "hello";
                                
                            
                        }
                        else{
                           $query="insert into attendence values ('$usn','$datetime','$subcode','p')";
                            $result1=mysqli_query($con,$query) or die('error');
                            echo "HIII else";
                        }
                    }
                        break;
                    }
                }
            }
            }
            else{echo "enter correct password";}
            $con -> close();
        ?>
    </table>
</div>

</body>
</html>