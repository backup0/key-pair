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
    
    if (!isset($_POST['fid']))
    {
        $sh = $dbh->prepare('insert into cats(owner, gname) values(:owner, :name);');
        $sh->bindParam(':owner', $uid);
        $sh->bindParam(':name', $gname);
        $sh->execute();    
        
        $id = $dbh->lastInsertId();
        
        echo '<div class="folderItem" id="f'.$id.'">';
        /*
        getPageByCat('12')
        */
        echo '<span style="cursor: pointer" onclick=" getPageByCat(\''.$id.'\')">'.$gname.'</span>';
        echo ' &nbsp; &nbsp; ';
        echo ' <span style="cursor: pointer" class="fa fa-pencil" onclick="renameFolder('.$id.')"></span> ';
        echo ' &nbsp; <span style="cursor: pointer" class="fa fa-trash" onclick="deleteFolder('.$id.')"></span> ';
        echo '</div>';
    }
    else
    {
        $fid = $_POST['fid'];
        $sh = $dbh->prepare('update cats set gname = :name where owner = :owner and cid = :fid;');
        $sh->bindParam(':owner', $uid);
        $sh->bindParam(':fid', $fid);
        $sh->bindParam(':name', $gname);
        $sh->execute();    
    }
}
catch(PDOException $e) 
{
    echo $e->getMessage;
}
$dbh = null;
?>
