<?php    
session_start();
    
if(!isset($_SESSION['uid']))
{
    exit;
}
else
{
    $uid = $_SESSION['uid'];
}
    
/*
if(empty($_SESSION['uid']))
{
    exit; // well this is ajax page, it's ok to send back blank.
}
else
{
    $uid = $_SESSION['uid'];
}
*/      
require('cleantags.php');   

try
{
    require('dopener.php');
    $table = $_SESSION['table'];
    //$table = $_SESSION['table'];
    /*
    $dbh = new PDO('sqlite:database.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    */
    /*
    Check the note first    
    */
    $safe = 1;
    
    $catName = '';
    
    if ($gidEmpty)
    {
        $she = $dbh->prepare('insert into '.$table.'(owner, gid, title, url, note, tagsdisp, tags, type, strike, safe) values(:owner, NULL, :title, :url, :note, :tagsdisp, :tags, 0, 0, :safe)');
        $she->bindParam(':owner', $uid);
        $she->bindParam(':title', $title);
        $she->bindParam(':url', $url);
        $she->bindParam(':note', $note);
        $she->bindParam(':tagsdisp', $dispTags);
        $she->bindParam(':tags', $sanTags);
        $she->bindParam(':safe', $safe);
        $she->execute();
    }
    else
    {
        $shx = $dbh->prepare('insert into '.$table.'(owner, gid, title, url, note, tagsdisp, tags, type, strike, safe) values(:owner, :gid, :title, :url, :note, :tagsdisp, :tags, 0, 0, :safe)');
        $shx->bindParam(':owner', $uid);
        $shx->bindParam(':gid', $gid);
        $shx->bindParam(':title', $title);
        $shx->bindParam(':url', $url);
        $shx->bindParam(':note', $note);
        $shx->bindParam(':tagsdisp', $dispTags);
        $shx->bindParam(':tags', $sanTags);
        $shx->bindParam(':safe', $safe);
        $shx->execute();
        
        $sh = $dbh->prepare('select gname from cats where owner=:owner and cid=:gid;');
        $sh->bindParam(':owner', $uid);   
        $sh->bindParam(':gid', $gid);
        $sh->execute();  
        
        $result = $sh->fetch(PDO::FETCH_NUM);
        if (!empty($result))
        {            
            $catName = $result[0];
        }        
    }
    
    $lid = $dbh->lastInsertId();    
    getXYZ($lid, $url, $title, $note, $dispTags, $sanTags, 0, 0, $gid, $catName); //getXYZ($id_, $url_, $title_, $note_, $dispTags_, $sanTags_)
}
catch(PDOException $e) 
{
    echo $e->getMessage();
}
$dbh = null;
?>