<?php

// xampp
$serverName = "db";
$dBUsername = "appuser";
$dBPassword = "apppass";
$dBName = "appdb";
$con = mysqli_connect($serverName, $dBUsername, $dBPassword, $dBName);

// serveur
// $serverName = "ba2678014-001.eu.clouddb.ovh.net";
// $serverPort = "35756";
// $dBUsername = "simo";
// $dBPassword = "Simohamed2025";
// $dBName = "projet-infraction";
// $con = mysqli_connect($serverName, $dBUsername, $dBPassword, $dBName, $serverPort);

//------------------------------------------------------------------------------------

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}