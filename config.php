<?php
session_start();

$host = 'localhost';
$db = 'project';
$username = 'root';
$password = '';


try{
    $connect = new PDO("mysql:host=$host; dbname=project", $username, $password);


}
catch(Exeption $e){
    echo "Something went wrong";
}


?>