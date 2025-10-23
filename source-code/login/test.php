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
        <h3>Mark IA</h3>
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
        
      
        <!--<label for="datetime"><b>Subcode</b></label>
      <input type="text" id="datetime" placeholder="yyyy-mm-dd HH:MM:SS" name="datetime"><br><br> -->
      
      
    
  
    
  
  <table><tr>
        <th>USN</th>
        <th>IA 1</th>
        <th>IA 2</th>
        <th>IA 3</th>
        </tr>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $status=null;
            $query;$subcode_c;$tpw_c;$tpw;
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
                    
                    <input type='text' name='ia1[]' value=''></td>
                    <td><input type='text' name='ia2[]' value=''></td>
                    <td><input type='text' name='ia3[]' value=''></td>
                   </tr>";
                    $count+=1;
                    
                    $usn=$row['usn'];
               
                }
                echo "<input type='submit' id='btn'value='submit' name='submit'></form>";
                    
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
                    $query2="select subcode,tpw from teachers";
                    $result2=mysqli_query($con,$query2);
                    
                    while($row=mysqli_fetch_assoc($result2)){
                    $subcode_c=$row['subcode'];
                    $tpw_c=$row['tpw'];
                    if($subcode==$subcode_c && $tpw==$tpw_c){
                        $state=1;
                        $sql="select usn from students";
                        $result=mysqli_query($con,$sql);
                        $count=1;
                        while($row=mysqli_fetch_assoc($result))
                        {
                            $usn=$row['usn'];
                            //echo $usn."<br>";
                            //$check=isset($_POST['absent']);
                            //var_dump($check);
                            $ia1=$_POST['ia1'];
                            $ia2=$_POST['ia2'];
                            $ia3=$_POST['ia3'];
                                

                                //var_dump($ia1);
                                if((!empty($ia1)))   {                               
                                    $query2="select usn,subcode from iamarks";
                                    $result2=mysqli_query($con,$query2) or die('error');
                                    //$num2=mysqli_num_rows($result2);
                                    //if($num2==0){
                                        $query3="insert into iamarks(usn,subcode,ia1) values ('$usn','$subcode','$ia1[$dummy]')";
                                        $result3=mysqli_query($con,$query3) or die('error');
                                        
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
                                    if((!empty($ia2)))   {                               
                                        $query2="select usn,subcode from iamarks";
                                        $result2=mysqli_query($con,$query2) or die('error');
                                        //$num2=mysqli_num_rows($result2);
                                        //if($num2==0){
                                            $query4="insert into iamarks(usn,subcode,ia2) values ('$usn','$subcode','$ia2[$dummy]')";
                                            $result4=mysqli_query($con,$query4) or die('error');
                                            
                                            //echo $usn."<br>";
                                            //echo $dummy."<br>";
                                            //echo $num2;
                                        }
                                if((!empty($ia3)))   {
                                    $query="select usn,subcode from iamarks";
                                    $result=mysqli_query($con,$query) or die('error');
                                            //$num2=mysqli_num_rows($result2);
                                            //if($num2==0){
                                    $query5="insert into iamarks(usn,subcode,ia3) values ('$usn','$subcode','$ia3[$dummy]')";
                                    $result5=mysqli_query($con,$query5) or die('error');
                                    
                                                //echo $usn."<br>";
                                                //echo $dummy."<br>";
                                                //echo $num2;
                                }
                                $dummy+=1;
                                //else{
                                  //      echo "Enter please";
                                    //}
                                    //$count+=1;

                                }
                                
                    }
                    
                    }  
                    echo "enter correct password";
                    
                }   
            }
                
            
            
            $con -> close();
        ?>
    </table>
</div>

</body>
</html>