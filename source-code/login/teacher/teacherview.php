<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HTML 5 Boilerplate</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
	<table><tr>
        <th>USN</th>
        <th>Name</th>
        <th>Address</th>
        <th>Ph no.</th></tr>
        <?php
            $server="localhost";
            $username="root";
            $password="";
            $dbname="login";
            $con=mysqli_connect($server,$username,$password,$dbname);
            $sql="select usn,sname,saddress,sphno from students";
            $result=mysqli_query($con,$sql);
            $num=mysqli_num_rows($result);
            if($num>0)
            {
                while($row=mysqli_fetch_assoc($result))
                {
                    echo "<tr><td>".$row['usn']."</td><td>".$row['sname']."</td><td>".$row['saddress']."</td><td>".$row['sphno']."</td></tr>";
                }
            }
            else{
                echo "Table empty";
            }
            $con -> close();
        ?>
    </table>
  </body>
</html>