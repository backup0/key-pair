<?php
session_start();

if (!isset($_SESSION['uid']))
{
    header('Location: index.php');
    exit;
}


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
        <style>
            body
            {
                font-family: sans-serif;
                font-size: 12px;
            }
            .title
            {
                font-size: larger;
            }
            i
            {
                font-size: smaller;
            }
            
        </style>
    </head>
<body>

<?php

showPage();
$globCat;

function showPage()
{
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
                        
        $sh = $dbh->prepare('select * from '.$table.' where owner=:owner order by nid desc;');
        $sh->bindParam(':owner', $uid);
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
                
                if (empty($catid))
                {
                    $scat = '';
                }
                else
                {
                    $scat = $cats[$catid];
                }
               
                echo '<p class="title">';
                if (strlen($nurl) > 0)
                {
                    echo '<b><a target="_blank" href="'.$nurl.'">'.$title.'</a></b>';
                    
                }
                else
                {
                    echo '<b>'.$title.'</b>';
                } 
                
                if (strlen($scat) > 0)
                {
                    echo ' &nbsp; ['.$scat.']';
                }
                
                echo '<br>';
                if (strlen($note) > 0)
                {
                    echo $note;
                    echo '<br>';
                }                
                
                if (strlen($tagsF) > 0)
                {
                    echo '<i>'.$tagsF.'</i>';
                }
                
                echo '</p>';
                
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
</body>
</html>