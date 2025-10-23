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
        border-spacing: 0px;
        margin: 75px 420px;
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
        <h3>Mark IA</h3>
    </div>
    <div class="main">
    <form action="" action="example.php" method="post">
    <br><br><br>
    <div class="container">
      <label for="subcode"><b>Subcode</b></label>
      <input type="text" id="subcode" placeholder="Enter Subject Code" name="subcode"><br><br>
  
        
      <label for="tpw"><b>Password</b></label>
      <input type="password" id="tpw" placeholder="Enter Password" name="tpw"><br><br>
        
      
        <!--<label for="datetime"><b>Subcode</b></label>
      <input type="text" id="datetime" placeholder="yyyy-mm-dd HH:MM:SS" name="datetime"><br><br> -->
      
      
    
  
    
  
  <table><tr>
        <th>USN</th>

        <th>IA 2</th>
    
        </tr>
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
            $ia1=[];
            $ia2=[];
            $ia3=[];
            $datetime;$check;
            $query2="";
            $con=mysqli_connect($server,$username,$password,$dbname);
            $sql="select usn from students";
            $result=mysqli_query($con,$sql);
            $num=mysqli_num_rows($result);
            $array=[];
            $count=1;
            $dummy1=0;
            $dummy2=0;
            $dummy3=0;
            $dummy=0;
            //$selectres;
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr>
                    <td>".$row['usn']."</td>
                   
                    <td>
                    <form action='' method='post'>
                    <input type='text' name='ia2[]' value=''></td>
                   </tr>";
                    $count+=1;
                    
                    $usn=$row['usn'];
               
                }
                echo "<input type='submit' id='btn'value='submit' name='submit'></form><br><br>";
                    
            }
                
            else{
                echo "Table empty";
            }
            if($num>0)
            {
                if(isset($_POST['submit'])){
                    $subcode=$_POST['subcode'];
                    $tpw=$_POST['tpw'];
                    //$datetime=$_POST['datetime'];
                    $check="select subcode,tpw from teachers";
                    $resultcheck=mysqli_query($con,$check);
                    while($rowcheck=mysqli_fetch_assoc($resultcheck)){
                    $subcode_c=$rowcheck['subcode'];
                    $tpw_c=$rowcheck['tpw'];
                        if($subcode==$subcode_c && $tpw==$tpw_c){
                            $state=1;
                        }
                    }
                    if($state==1){
                        $sql="select usn from students";
                        $result=mysqli_query($con,$sql);
                        $count=1;
                        while($row=mysqli_fetch_assoc($result))
                        {
                            $usn=$row['usn'];
                            //echo $usn."<br>";
                            //$check=isset($_POST['absent']);
                            //var_dump($check);
                            $ia2=$_POST['ia2'];
                           // $ia2=$_POST['ia2'];
                                //$ia3=$_POST['ia3'];
                                

                                //var_dump($ia1);
                                if((!empty($ia2)))   {                               
                                    $query2="select usn,subcode from iamarks";
                                    $result2=mysqli_query($con,$query2) or die('error');
                                    //$num2=mysqli_num_rows($result2);
                                    //if($num2==0){
                                        $query3="update iamarks set  ia2='$ia2[$dummy]' where usn='$usn' and subcode='$subcode' " ;
                
                                        $result3=mysqli_query($con,$query3) or die('error');
                                        $abc="update iamarks set  avg=((ia1+ia2+ia3)/3)";
                                        $resabc=mysqli_query($con,$abc) or die('error');
                                        $dummy+=1;
                                        //echo $usn."<br>";
                                        //echo $dummy."<br>";
                                        //echo $num2;
                                    }
                                    /*elseif($result[$]){
                                        if(!empty($ia1) )  {
                                            $query1="UPDATE iamarks SET ia1='$ia1[$dummy1]' where usn='$usn' and subcode='$subcode' ";
                                            $result1=mysqli_query($con,$query1) or die('error');
                                            $dummy1+=1;                                   
                                        }
                                        elseif(!empty($ia2) )  {
                                            $query1="UPDATE iamarks SET ia2='$ia2[$dummy1]' where usn='$usn' and subcode='$subcode' ";
                                            $result1=mysqli_query($con,$query1) or die('error');
                                            $dummy1+=1;
                                        }
                                        elseif(!empty($ia3) )  {
                                            $query1="UPDATE iamarks SET ia3='$ia3[$dummy1]' where usn='$usn' and subcode='$subcode' ";
                                            $result1=mysqli_query($con,$query1) or die('error');
                                            $dummy1+=1;
                                        }
                                        else
                                        echo "Else";
                                    }*/
                                else{
                                        echo "Enter please";
                                    }
                                    $count+=1;

                                }
                                
                            
                            $query8="select * from low_ia where usn='$usn'";
                            $result8=mysqli_query($con,$query8);
                            $num8=mysqli_num_rows($result8);
                            $query9="select avg from iamarks where usn='$usn'";
                            $result9=mysqli_query($con,$query9);
                            $row9=mysqli_fetch_assoc($result9);
                            //echo $row9['avg'];
                            //echo $num8;
                            //while($row9!=null){
                            if($row9['avg']<10 && $num8==0){
                                echo $row9['avg'];
                                $query7="insert into low_ia values('$usn','$subcode')";
                                $result7=mysqli_query($con,$query7);
                            }//}
                            echo "Form Submitted";
                    } 
                    else{    
                        echo "enter correct password";
                    }
                }
            }
            
            $con -> close();
        ?>
    </table>
</div>

</body>
</html>