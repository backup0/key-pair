<?php
session_start();
/*
if (empty($_SESSION['uid']))
{
    exit;
}

if (empty($_POST['nid']))
{
    exit;
}
*/
if (!isset($_SESSION['uid']))
{
    exit;
}

if (!isset($_POST['nid']))
{
    exit;
}

$uid = $_SESSION['uid']; 
$nid = substr($_POST['nid'], 1);

try
{
    require('dopener.php');
    $table = $_SESSION['table'];
    $sh = $dbh->prepare('delete from '.$table.' where nid = :nid and owner = :owner');
    $sh->bindParam(':owner', $uid);
    $sh->bindParam(':nid', $nid);
    $sh->execute();
}
catch(PDOException $e) 
{
}
$dbh = null;
?>
