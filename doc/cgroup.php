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
    /*
    $dbh = new PDO('sqlite:database.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $table = $_SESSION['table'];
    */
    // see if the group id exists ... If it doesn't then boohyah!
    // if it does ... just store and return 0, 1 ..
    // lemme see.    
    if (!isset($_POST['gid']))
    {
        // Remove group ..
        $sh = $dbh->prepare('update '.$table.' set gid = null where nid = :nid and owner = :owner');
        $sh->bindParam(':owner', $uid);
        $sh->bindParam(':nid', $nid);
        $sh->execute();
    }
    else
    {        
        $gid = $_POST['gid'];
        $sh = $dbh->prepare('select * from cats where owner=:owner and cid=:gid;');
        $sh->bindParam(':owner', $uid);
        $sh->bindParam(':gid', $gid);
        $sh->execute();
        
        $result = $sh->fetch(PDO::FETCH_NUM);
            
        if (!empty($result))
        {
            // store it.
            $sh = $dbh->prepare('update '.$table.' set gid = :gid where nid = :nid and owner = :owner');
            $sh->bindParam(':owner', $uid);
            $sh->bindParam(':gid', $gid);
            $sh->bindParam(':nid', $nid);
            $sh->execute();
        }
        
        $sh = $dbh->prepare('select gname from cats where owner=:owner and cid=:gid;');
        $sh->bindParam(':owner', $uid);
        $sh->bindParam(':gid', $gid);
        $sh->execute();

        $result = $sh->fetch(PDO::FETCH_NUM);
            
        if (!empty($result))
        {
            echo $result[0];
        }
    }        
}
catch(PDOException $e) 
{
}
$dbh = null;
?>
