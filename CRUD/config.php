<?php
$connection = mysqli_connect('localhost', 'root', '', 'crud');

if($connection){
    echo("Connection successful");
}
else{
    echo("Connection failed: " . mysqli_connect_error());
}

?>