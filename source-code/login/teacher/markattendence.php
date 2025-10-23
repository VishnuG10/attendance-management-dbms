<!DOCTYPE html>
<html>
<title>Students Attendence Management System (TEACHER)</title>
<head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <style>
        a { text-decoration: none; }
        table, th, td {
        border: 1px solid black;
        border-spacing: 0px;
        margin:70px 350px;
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
        <h3>Mark Attendance</h3>
    </div>
    <div class="main">
    <form action="" action="example.php" method="post">
    <br><br><br><br>
    <div class="container">
      <label for="subcode"><b>Subcode</b></label>
      <input type="text" id="subcode" placeholder="Enter Subject Code" name="subcode"><br><br>
  
        
    <label for="tpw"><b>Password</b></label>
    <input type="password" id="tpw" placeholder="Enter Password" name="tpw"><br><br>
        
      
        <label for="datetime"><b>Date Time</b></label>
      <input type="date" id="datetime" placeholder="yyyy-mm-dd HH:MM:SS" name="datetime"><br><br>
      
      
    
  
    
  
  <table><tr>
        <th>USN</th>
        <th>Name</th>
        <th>Address</th>
        <th>Ph no.</th>
        <th>status(tick if absent)</th>
        </tr>
        <?php
        ob_start();
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $status=null;
            $query;$subcode_c;$tpw_c;
            $result1="";
            $state=0;
            $result2="";
            $subcode="";$tpw="";
            $array=[];
            $datetime;$check;
            $query2="";
            $con=mysqli_connect($server,$username,$password,$dbname);
            $sql="select usn,sname,saddress,sphno from students";
            $result=mysqli_query($con,$sql);
            $num=mysqli_num_rows($result);
            $array=[];
            $count=1;
            $dummy=0;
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
                    <input type='checkbox' name='absent[]' value='$count'></td></tr>";
                    $count+=1;
                    //echo $count;
                    $usn=$row['usn'];
                    //$row['value']=$num;
                    //echo $num."<br>";
                    //var_dump($row);
                    //if(isset($_POST['submit'])){
                      //  $subcode=$_POST['subcode'];
                        //$datetime=$_POST['datetime'];
                        //echo $subcode;
                        //echo $datetime;
                        //echo $usn;
                }
                echo "<input type='submit' id='btn'value='Submit' name='submit'></form><br><br>";
                
                    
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
                    $datetime=$_POST['datetime'];}
                    $check="select subcode,tpw from teachers";
                    $resultcheck=mysqli_query($con,$check);
                    while($rowcheck=mysqli_fetch_assoc($resultcheck)){
                    $subcode_c=$rowcheck['subcode'];
                    $tpw_c=$rowcheck['tpw'];
                    if($subcode==$subcode_c && $tpw==$tpw_c){
                        $state=1;}}
                    if($state==1){
                                /* $query2="select subcode,tpw from teachers";
                                    $result2=mysqli_query($con,$query2);
                                    //$row=mysqli_fetch_assoc($result2);
                                    while($row=mysqli_fetch_assoc($result2))
                                    {
                                        
                                        $subcode_c=$row['subcode'];
                                        $tpw_c=$row['tpw'];
                                        //echo $subcode_c,$tpw_c;
                                        //echo "actual ",$subcode,$tpw;

                                        if((strcmp($subcode,$subcode_c) && strcmp($tpw,$tpw_c))==0)
                                        {
                            $status=1;
                            echo $subcode;*/
                            $array=$_POST['absent'];
                            //var_dump($array);
                            //echo "success";
                            
                        if($datetime>'2021-08-01 10:10:10' && $datetime<'2022-02-01 10:10:10'){
                            $sql="select usn,sname,saddress,sphno from students";
                            $result=mysqli_query($con,$sql);
                            $count=1;
                            while($row=mysqli_fetch_assoc($result))
                            {
                                $usn=$row['usn'];
                                //var_dump($array);
                                if(!empty($array) && $array[$dummy]==$count) {
                                    //$usn=$row['usn'];
                                    
                                        //echo "hello";
                                        //echo "Chosen colour : ".$value.'<br/>';
                                        $query="insert into attendence values('$usn','$datetime','$subcode','a')";
                                        $result1=mysqli_query($con,$query) or die('error');
                                        //echo "hello";
                                        $dummy+=1;
                                        header("Location:percentage.php"); 
                                    
                                   // }
                                }
                                else{
                                    //echo "insert into attendence values ('$usn','$datetime','$subcode','p')";
                                    $query="insert into attendence values ('$usn','$datetime','$subcode','p')";
                                    $result1=mysqli_query($con,$query) or die('error');
                                    //echo "HIII else";
                                    header("Location:percentage.php"); 
                                }
                                $count+=1;
                                //echo "Hello";
                                 
                                header("Location:percentage.php");  
                                
                            }
                             
                        }
                    
                
                    else{echo "<h5>Enter proper date time</h5>";}
                        
                    }
                    else{ echo "<h5>Enter correct password</h5>";}
                    
                    //if($status==0){echo "<br><br>enter correct password";}

                
            }
            //if($status==0){echo "<br><br>enter correct password";}
            ob_end_flush();
            $con -> close();
        ?>
    </table>
</div>

</body>
</html>