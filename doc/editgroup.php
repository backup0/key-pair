<?php
session_start();

/*
if (empty($_SESSION['uid']))
{
    exit;
}

if (empty($_POST['gname']) || empty($_POST['fid']))
{
    exit;
}
*/

if (!isset($_SESSION['uid']))
{
    exit;
}

if (!isset($_POST['gname']) || !isset($_POST['fid']))
{
    exit;
}

$uid = $_SESSION['uid'];   
$gname = $_POST['gname'];
$fid = $_POST['fid'];

try
{
    require('dopener.php');
    /*
    $dbh = new PDO('sqlite:database.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    */
    // see if the group id exists ... If it doesn't then boohyah!
    // if it does ... just store and return 0, 1 ..
    // lemme see.
    // cid INTEGER PRIMARY KEY, owner INTEGER, gname TEXT, kount INTEGER)';
    $sh = $dbh->prepare('update cats set gname = :name where owner = :owner and cid = :folderid;');
    $sh->bindParam(':owner', $uid);
    $sh->bindParam(':folderid', $fid);
    $sh->bindParam(':name', $gname);
    $sh->execute();    
    
    /*
    echo '<span style="cursor: pointer" ondblclick="setFolder(\''.$fid.'\')">'.filter_var($gname, FILTER_SANITIZE_SPECIAL_CHARS).'</span>';
    $param = '\''.$fid.'\', \''.$gname.'\'';
    echo ' <span style="cursor: pointer" class="fa fa-pencil" onclick="renameFolder('.$param.')"></span> ';
    echo ' <span style="cursor: pointer" class="fa fa-trash" onclick="deleteFolder('.$fid.')"></span> ';
    */
}
catch(PDOException $e) 
{
}
$dbh = null;
?>
