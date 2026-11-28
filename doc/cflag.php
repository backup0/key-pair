<?php
session_start();
/*
if (empty($_SESSION['uid']))
{
    exit;
}

if (empty($_POST['ops']))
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

if (!isset($_POST['ops']))
{
    exit;
}

if (!isset($_POST['nid']))
{
    exit;
}

$uid = $_SESSION['uid']; 
$ops = $_POST['ops'];    
$nid = substr($_POST['nid'], 1);
$orig = $_POST['nid'];


try
{
    require('dopener.php');
    $table = $_SESSION['table'];
    /*
    $dbh = new PDO('sqlite:database.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    */
}
catch(PDOException $e) 
{
    echo $e->getMessage();
}

/*
0 normal
1 sticky
2 bookmarked
3 archive
4 trash
*/

switch ($ops)
{
    case 'strike':
        strike();
        break;
    case 'sticky':
        otherStuff('1');
        break;
    case 'bookmark':
        otherStuff('2');
        break;
    case 'archive':
        otherStuff('3');
        break;
    case 'trash':
        otherStuff('4');
        break;
    default:
        break;
}

$dbh = null;


function strike()
{
    try
    {
        $table = $_SESSION['table'];
        
        $sh = $GLOBALS['dbh']->prepare('select strike from '.$table.' where owner=:owner and nid=:nid;');
        $sh->bindParam(':owner', $GLOBALS['uid']);
        $sh->bindParam(':nid', $GLOBALS['nid']);
        $sh->execute();
        
        $result = $sh->fetch(PDO::FETCH_NUM);
        
        if (!empty($result))
        {
            $makeStrike = $GLOBALS['dbh']->prepare('update '.$table.' set strike = :strike where owner=:owner and nid=:nid;');
            $strike;
            if ($result[0] == 0)
            {
                // it's originally nto striked - so let's strike it.            
                $strike = 1;
            }
            else
            {
                $strike = 0;
            }
            $makeStrike->bindParam(':owner', $GLOBALS['uid']);
            $makeStrike->bindParam(':nid', $GLOBALS['nid']);
            $makeStrike->bindParam(':strike', $strike);
            $makeStrike->execute();
            echo $strike;
        }
     }
     catch(PDOException $e) 
     {
        echo $e->getMessage();
     }
}

function otherStuff($os)
{
    try
    {
        $table = $_SESSION['table'];
        
        $sh = $GLOBALS['dbh']->prepare('select type from '.$table.' where owner=:owner and nid=:nid;');
        $sh->bindParam(':owner', $GLOBALS['uid']);
        $sh->bindParam(':nid', $GLOBALS['nid']);
        $sh->execute();
        
        $result = $sh->fetch(PDO::FETCH_NUM);
        
        if (!empty($result))
        {           
            $updateType = $GLOBALS['dbh']->prepare('update '.$table.' set type = :type where owner=:owner and nid=:nid;');
            $origType = $result[0];
            
            if ($origType === $os)
            {
                $os = 0;
            }
            
            $updateType->bindParam(':owner', $GLOBALS['uid']);
            $updateType->bindParam(':nid', $GLOBALS['nid']);
            $updateType->bindParam(':type', $os);
            $updateType->execute();
        }
     }
     catch(PDOException $e) 
     {
        echo $e->getMessage();
     }
}   

?>
