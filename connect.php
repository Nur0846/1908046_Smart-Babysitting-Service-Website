<?php
$Fullname=$_POST['Fullname'];
$Gurdianname=$_POST['Gurdianname'];
$Address=$_POST['Address'];
$Bloodgroup=$_POST['Bloodgroup'];
$phoneNumber=$_POST['phoneNumber'];
$Username=$_POST['Username'];
$Password=$_POST['Password'];
$Gender=$_POST['Gender'];

$conn = new mysqli('localhost','root','','store');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}
else
{$stmt=$conn->prepare("INSERT INTO Registration(Fullname,Gurdianname,Address,Bloodgroup,phoneNumber,Username,Password,Gender) values(?,?,?,?,?,?,?,?)");
$stmt-> bind_param('ssssisss',$Fullname,$Gurdianname,$Address,$Bloodgroup,$phoneNumber,$Username,$Password,$Gender);
$stmt->execute();
echo "Regestration Successful." ;
$stmt-> close();
$conn-> close();
}
?>