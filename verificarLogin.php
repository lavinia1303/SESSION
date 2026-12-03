<?php

session_start();

if(!iseet($_SESSION["id"])){
    header("Location: login.php");
    exit;
}