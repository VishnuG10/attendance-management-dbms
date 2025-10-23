<?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $subcode;
            $query2;$row2=[];$row3=[];
            $con=mysqli_connect($server,$username,$password,$dbname);
            $sql="select usn from students";
            $result=mysqli_query($con,$sql);
            $num=mysqli_num_rows($result);
            
            //echo "numRow";
            //var_dump($numrow);
            //echo $numrow."<br>";
            while($row=mysqli_fetch_assoc($result))
            {
                
                $sql1="select distinct(subcode) from attendence";
                $result1=mysqli_query($con,$sql1);
                while($row1=mysqli_fetch_assoc($result1))
                {
                    $query5="select * from attendence_perc where subcode='$row1[subcode]' and usn='$row[usn]'";
                    $result5=mysqli_query($con,$query5);
                    $numrow=mysqli_num_rows($result5);
                    $u=$row['usn'];
                    $s=$row1['subcode'];
                    //var_dump($u);echo "<br>";
                    //var_dump($s);echo "<br>";
                    $query2="select COUNT(DISTINCT datetime) from attendence where usn='$u' and subcode='$s' and status='p'";
                    //echo $query2;
                    $result2=mysqli_query($con,$query2);
                    $row2=mysqli_fetch_assoc($result2);
                    //var_dump($row2['COUNT(DISTINCT datetime)']);
                    $query3="select COUNT(DISTINCT datetime) from attendence where subcode='$s' "; 
                    $result3=mysqli_query($con,$query3);
                    $row3=mysqli_fetch_assoc($result3);
                    //var_dump($row3['COUNT(DISTINCT datetime)']);
                    if($numrow==0)
                    {
                        //echo "num row is 0";
                        if($row3['COUNT(DISTINCT datetime)']!=0)
                        {
                            $perc=($row2['COUNT(DISTINCT datetime)']/$row3['COUNT(DISTINCT datetime)'])*100;
                            $query4="insert into attendence_perc values ('$u','$s','$perc')";
                            //echo $query4;
                            $result4=mysqli_query($con,$query4);
                            
                            //var_dump($perc);
                            //echo "percentage<br>";
                        }
                        else
                        {
                            //echo "Inside the first else";
                            $perc=NULL;
                            $query4="insert into attendence_perc values ('$u','$s','$perc')";
                            $result4=mysqli_query($con,$query4);
                            //echo $perc."percentage<br>";
                        } 
                           
                    }    
                    else
                    {
                            //echo "num row not 0";
                            if($row2['COUNT(DISTINCT datetime)']!=0){
                                $perc=($row2['COUNT(DISTINCT datetime)']/$row3['COUNT(DISTINCT datetime)'])*100;
                                $query4="update attendence_perc set percentage='$perc' where usn='$u' and subcode='$s'";
                                $result4=mysqli_query($con,$query4);
                                $query8="select * from low_attendence where usn='$u'";
                                $result8=mysqli_query($con,$query8);
                                $num8=mysqli_num_rows($result8);
                                //echo $num8'<br>';
                                if($perc<75 && $num8==0){

                                    $query7="insert into low_attendence values('$u','$s')";
                                    $result7=mysqli_query($con,$query7);
                                }
                            }
                            else{
                                $perc=NULL;
                                $query4="update attendence_perc set percentage='$perc' where usn='$u' and subcode='$s'";
                                $result4=mysqli_query($con,$query4);
                            }    
                    }
                }
            }  
            
            echo "<h3>Submitted</h3><br>";           
?>