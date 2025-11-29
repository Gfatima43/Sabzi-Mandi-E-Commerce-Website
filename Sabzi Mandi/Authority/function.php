<?php
// Session is already started in db.php
require_once '../include/db.php';

function getAll($table)
{
   global $conn;
   $query = "SELECT * FROM $table";
   $result = mysqli_query($conn, $query);
   return $result;
}

function getByID($table, $id)
{
   global $conn;
   $query = "SELECT * FROM $table WHERE id = $id";
   $result = mysqli_query($conn, $query);
   return $result;
}

function getAllActive($table)
{
   global $conn;
   $query = "SELECT * FROM $table WHERE status='0'";
   $result = mysqli_query($conn, $query);
   return $result;
}
