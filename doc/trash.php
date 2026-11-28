<?php
session_start();
/*
if(empty($_SESSION['uid']))
{
    header('Location: index.php');
    exit;
}
*/
if (!isset($_SESSION['uid']))
{
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>{key:pair} Trash</title>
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
    require('inputs.php');
    showPage();
}

function showPage()
{          
    // htmlspecialchars()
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
        $sh = $dbh->prepare('select count(*) from '.$table.' where owner=:owner and type = 4;');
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
        
        $urlPart = 'trash.php?usr='.$_SESSION['uid'];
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
        
        //$sh = $dbh->prepare('select * from note where owner=:owner and flag not in (0) order by nid desc limit '.$limit.' offset '.$offset.';');            
        $sh = $dbh->prepare('select * from '.$table.' where owner=:owner and type = 4 order by nid desc limit '.$limit.' offset '.$offset.';');
        $sh->bindParam(':owner', $uid);
        $sh->execute();
        
        //echo '<p>';        

        echo '<div id="narea"><div id="sticky">';
        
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
var pageName = "trash";
var cat = "";
</script>
<script src="noteaction.js"></script>

</body>
</html>