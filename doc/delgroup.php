<?php
session_start();
/*
if (empty($_SESSION['uid']))
{
    exit;
}

if (empty($_POST['fid']))
{
    exit;
}
*/

if (!isset($_SESSION['uid']))
{
    exit;
}

if (!isset($_POST['fid']))
{
    exit;
}

$uid = $_SESSION['uid'];    
$fid = $_POST['fid'];

try
{
    require('dopener.php');
    $table = $_SESSION['table'];
    /*
    $table = $_SESSION['table'];
    $dbh = new PDO('sqlite:database.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    */
    $dbh->beginTransaction(); 
    // see if the group id exists ... If it doesn't then boohyah!
    // if it does ... just store and return 0, 1 ..
    // lemme see.
    // cid INTEGER PRIMARY KEY, owner INTEGER, gname TEXT, kount INTEGER)';
    $sh = $dbh->prepare('update '.$table.' set gid = null where owner = :owner and gid = :folderid;');
    $sh->bindParam(':owner', $uid);
    $sh->bindParam(':folderid', $fid);
    $sh->execute();    
    
    $sh = $dbh->prepare('delete from cats where cid = :folderid and owner = :owner;');
    $sh->bindParam(':owner', $uid);
    $sh->bindParam(':folderid', $fid);
    $sh->execute();   
    
    $dbh->commit(); 
}
catch(PDOException $e) 
{
    $dbh->rollback();
}
$dbh = null;
?>
