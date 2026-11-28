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

if (isset($_POST['nid']))
{
    $nid = substr($_POST['nid'], 1);
}
else
{
    exit;
}
/*
if(empty($_SESSION['uid']))
{
    // send blank .. this is ajax page.
    exit;
}
else
{
    $uid = $_SESSION['uid'];
}

$nid = $_POST['nid'];

if (empty($nid))
{
    exit;
}
else
{
    $nid = substr($nid, 1);
}
*/

require('cleantags.php');

try
{
    require('dopener.php');
    $table = $_SESSION['table'];
    
    // get title 
    $psGetEntry = $dbh->prepare('select strike, type, gid from '.$table.' where nid=:nid and owner=:owner;');
    $psGetEntry->bindParam(':nid', $nid);
    $psGetEntry->bindParam(':owner', $uid);
    $psGetEntry->execute();
    
    $result = $psGetEntry->fetch(PDO::FETCH_NUM);
    
    $strike = $result[0];
    $type = $result[1];
    $gid = $result[2];     
    
    $psUpdate = $dbh->prepare('update '.$table.' set title=:title, url=:url, note=:note, tagsdisp=:tagsdisp, tags=:tags where owner=:owner and nid=:nid');
    $psUpdate->bindParam(':owner', $uid);
    $psUpdate->bindParam(':nid', $nid);
    $psUpdate->bindParam(':title', $title);
    $psUpdate->bindParam(':url', $url);
    $psUpdate->bindParam(':note', $note);
    $psUpdate->bindParam(':tagsdisp', $dispTags);
    $psUpdate->bindParam(':tags', $sanTags);
    $psUpdate->execute();
        
    $catName = '';
    
    if (strlen($gid) > 0)
    {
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
    getXYZ($nid, $url, $title, $note, $dispTags, $sanTags, $type, $strike, $gid, $catName); //getXYZ($id_, $url_, $title_, $note_, $dispTags_, $sanTags_)    
}
catch(PDOException $e) 
{
}
$dbh = null;
    
?>