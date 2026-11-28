<?php
session_start();

/*

if(empty($_SESSION['uid']))
{
    //header('Location: index.php');
    //exit;
    //echo "User ID is empty ..";
    if (!isset($_SESSION['uid']))
    {
        
        //header('Location: index.php');
        exit;
    }
}
*/
if (!isset($_SESSION['uid']))
{
    header('Location: index.php');
    exit;
}

if (!isset($_GET['usr']))
{
    header('Location: notes.php?usr='.$_SESSION['uid']);
    exit;
}
/*
if (empty($_GET['usr']))
{
    header('Location: notes.php?usr='.$_SESSION['uid']);
    exit;
}
*/


/*

Types of entries ..
normal : standard 
fadeout .. : tells you that it's lo nnger relevant .. but kiv
archived : its' archived; put in specuial dir, fadeout
deleted ... : maybe we can use it later ..
-----------
bookmarked : special section / fade out
-----------

FLAGS:
Normal 0 already using this...
Strike 1 strike thotugh tell us that ti is irrelevavant

Normal + Sticky 2 we show this on top of every page(?)
Strike + Sticky 3 if its' striked ..

Normal + Bookmarked 4 beacsue we want to bookmark it ..
Strike + Bookmarked 5 

Normal + Archived 6
Strike + Archived 7 Yes. If it's originallt strked thorugh .. Strike though applies to the note itself; it's about the note - bm is just category.

Normal + Trash 8
Strike + Trash 9

*/


?>

<!DOCTYPE html>
<html>
    <head>
        <title>{key:pair}</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    </head>
<body>

<?php

showPage();
$globCat;

function showPage()
{
    require('inputs.php');
    showEntries();
}

function showEntries()
{        
    try
    {
        /*
        $table = $_SESSION['table'];
        
        $dbh = new PDO('sqlite:database.db');
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  
        */
        require('dopener.php');
        
        $table = $_SESSION['table'];
        $uid = $_SESSION['uid'];
        //$dbh->prepare('delete from note')->execute();
        //die();
        
        // kaunt first ...
        $cat = '';
        if (isset($_GET['cat']))
        {   
            $cat = $_GET['cat'];
        }
        
        if (strlen($cat) > 0)
        {
            $sh = $dbh->prepare('select count(*) from '.$table.' where gid=:cat and owner=:owner and type not in (1, 3, 4);');
            $sh->bindParam(':owner', $uid);
            $sh->bindParam(':cat', $cat);
        }
        else
        {
            $sh = $dbh->prepare('select count(*) from '.$table.' where owner=:owner and type not in (1, 3, 4);');
            $sh->bindParam(':owner', $uid);
        }
        $sh->execute();
        
        $result = $sh->fetch(PDO::FETCH_NUM);
        if (empty($result))
        {
            return;
        }
        else
        {
            $kaunt = $result[0];
        }
        
        if (strlen($cat) >0)
        {
            $urlPart = 'notes.php?usr='.$uid.'&amp;cat='.$cat;
            $noParam = false;
        }
        else
        {
            $urlPart = 'notes.php?usr='.$uid;
            //$noParam = true;
            
            $noParam = false;
        }           
        
        $cats = array();         
        $sh = $dbh->prepare('select cid, gname from cats where owner=:owner;');
        $sh->bindParam(':owner', $uid);                
        $sh->execute();
        
        do
        {                
            $result = $sh->fetch(PDO::FETCH_NUM);
            if (empty($result))
            {
                break;
            }
            else
            {                    
                $cats[$result[0]] = $result[1];
            }
             
        } while(true);
        
       
        $vcat;
        if (strlen($cat) > 0)
        {
            $vcat = $cats[$cat];             
        }
        
        require('paginator.php');
        require('cleantags.php');
        
        $sh = $dbh->prepare('select * from '.$table.' where owner=:owner and type = 1;');
        $sh->bindParam(':owner', $uid);
        $sh->execute();
        
        $empty = true;
        
        echo '<div id="narea"><div id="sticky">';
        do
        {                
            $result = $sh->fetch(PDO::FETCH_NUM);
            if (empty($result))
            {
                break;
            }
            else
            {                  
                $empty = false;
                $id = $result[0];
                $catid = $result[2];
                $title = $result[3];
                $nurl = $result[4];
                $note = $result[5];
                $tags = $result[6];
                $tagsF = $result[7];
                $type = $result[9];
                $strike = $result[10];     
                    
                if (empty($catid))
                {
                    $scat = '';
                }
                else
                {
                    $scat = $cats[$catid];
                }
                getXYZ($id, $nurl, $title, $note, $tags, $tagsF, $type, $strike, $catid, $scat); 
            }
        
        } while(true);
        
        echo '</div>';                       
       
        if (strlen($cat) > 0)
        {
            $sh = $dbh->prepare('select * from '.$table.' where gid=:gid and owner=:owner and type not in (1, 3, 4) order by nid desc limit '.$limit.' offset '.      $offset.';');
            $sh->bindParam(':owner', $uid);
            $sh->bindParam(':gid', $cat);              
        }
        else
        {
            //$sh = $dbh->prepare('select cid, gname from cats where owner=:owner;');
            //$sh->bindParam(':owner', $uid);                
            //$sh->execute();                              
                            
            $sh = $dbh->prepare('select * from '.$table.' where owner=:owner and type not in (1, 3, 4) order by nid desc limit '.$limit.' offset '.$offset.';');
            $sh->bindParam(':owner', $uid);
        }            
        $sh->execute();

        echo '<div id="nc">';
        
        $i = 0;
        
        do
        {                
            $result = $sh->fetch(PDO::FETCH_NUM);
            if (empty($result))
            {
                break;
            }
            else
            {
                $i++;
                
                //0 nid INTEGER PRIMARY KEY, 
                //1 owner INTEGER, 
                //2 gid INTEGER, 
                //3 title TEXT, 
                //4 url TEXT DEFAULT \'\', 
                //5 note TEXT, 
                //6 tagsdisp TEXT, 
                //7 tags TEXT, 
                //8 img TEXT DEFAULT \'\', 
                //9 flag TINYINT
                $id = $result[0];
                $catid = $result[2];
                $title = $result[3];
                $nurl = $result[4];
                $note = $result[5];
                $tags = $result[6];
                $tagsF = $result[7];
                $type = $result[9];
                $strike = $result[10];
                               
                echo "\n";    
                
                //echo 'KKat id -> '.$catid;
                /*
                if ($catid == '')
                {
                    $scat = '';
                }
                else if (is_null($catid))
                {
                    echo 'katt id == null';
                }
                else */
                if (empty($catid))
                {
                    $scat = '';
                }
                else
                {
                    $scat = $cats[$catid];
                }
                getXYZ($id, $nurl, $title, $note, $tags, $tagsF, $type, $strike, $catid, $scat); //getXYZ($id_, $url_, $title_, $note_, $dispTags_, $sanTags_)
                
                echo "\n";
            }
        
        } while(true);
            
        echo '</div></div>';
    }
    catch(PDOException $e) 
    {
        echo $e->getMessage();
    }
    $dbh = null;
}
    
?>

<script>
var pageName = "notes";
<?php
$cat = '';
if (isset($_GET['cat']))
{   
    $cat = $_GET['cat'];
}
echo 'var cat = "'.$cat.'";';
?>
</script>
<script src="noteaction.js"></script>

</body>
</html>