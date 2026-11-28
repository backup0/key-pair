<?php
session_start();

/*
if (empty($_SESSION['uid']))
{
    exit;
}

if (empty($_POST['gname']))
{
    exit;
}
*/

if (!isset($_SESSION['uid']))
{
    exit;
}

if (!isset($_POST['gname']))
{
    exit;
}

$uid = $_SESSION['uid'];  
$gname = filter_var($_POST['gname'], FILTER_SANITIZE_SPECIAL_CHARS);

try
{
    /*
    $dbh = new PDO('sqlite:database.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    */
    require('dopener.php');
    // see if the group id exists ... If it doesn't then boohyah!
    // if it does ... just store and return 0, 1 ..
    // lemme see.
    // cid INTEGER PRIMARY KEY, owner INTEGER, gname TEXT, kount INTEGER)';
    $sh = $dbh->prepare('insert into cats(owner, gname) values(:owner, :name);');
    $sh->bindParam(':owner', $uid);
    $sh->bindParam(':name', $gname);
    $sh->execute();    
    
    $id = $dbh->lastInsertId();
    
    echo '<div class="folderItem" id="f'.$id.'">';
    echo '<span style="cursor: pointer" onclick="setFolder(\''.$id.'\')">'.$gname.'</span>';
    echo '</div>';
    
}
catch(PDOException $e) 
{
    echo $e->getMessage;
}
$dbh = null;
?>
