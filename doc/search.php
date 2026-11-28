<?php
session_start();
/*
if(empty($_SESSION['uid']))
{
    header('Location: index.php');
    exit;
}

if (empty($_GET['usr']))
{
    header('Location: search.php?usr='.$_SESSION['uid']);
    exit;
}
*/
if (!isset($_SESSION['uid']))
{
    header('Location: index.php');
    exit;
}

if (!isset($_GET['usr']))
{
    header('Location: search.php?usr='.$_SESSION['uid']);
    exit;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Notes</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    </head>
<body>

<?php

// htmlspecialchars($_POST["name"])
if(isset($_SESSION['uid']))
{    
    showPage();
}

function showPage()
{
    require('inputs.php');
    showEntries();
}

function showEntries()
{        
    try
    {
        $plainTag = $_GET['tag'];
        $stag = '%'.$plainTag.'%';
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
        
        $sh = $dbh->prepare('select count(*) from '.$table.' where tags like :tg and owner=:owner and type not in (1, 4);');
        $sh->bindParam(':tg', $stag);
        $sh->bindParam(':owner', $uid);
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
        
        $urlPart = 'search.php?usr='.$_SESSION['uid'].'&tag='.$plainTag;
        $noParam = false;
        require('paginator.php');
        require('cleantags.php');
        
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
        
        // get count...
           
        $sh = $dbh->prepare('select * from '.$table.' where tags like :tg and owner=:owner and type not in (1, 4) order by nid desc limit '.$limit.' offset '.$offset.';');
        $sh->bindParam(':tg', $stag);
        $sh->bindParam(':owner', $uid);
        $sh->execute();
        
        //echo '<p>';        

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
                         
                if (empty($catid))
                {
                    $scat = '';
                }
                else
                {
                    $scat = $cats[$catid];
                }
                
                echo "\n";    
                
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
var pageName = "search";
var cat = "";
</script>
<script src="noteaction.js"></script>

</body>
</html>