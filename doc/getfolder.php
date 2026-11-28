<?php
session_start();

if(isset($_SESSION['uid']))
{
    $uid = $_SESSION['uid'];
}
else
{
    exit;
}
/*
if (empty($_SESSION['uid']))
{
    exit;
}
*/
$uid = $_SESSION['uid'];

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
    
    $sh = $dbh->prepare('select * from cats where owner = :owner');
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
            $id = $result[0];
            $name = $result[2];
            //echo '<span style="display:block; cursor: hand" ondblclick="console.log(\'heyya!\')">'.$name.'</span>';
            echo '<div class="folderItem" id="f'.$id.'">';
            echo '<span style="cursor: pointer" onclick="getPageByCat(\''.$id.'\')">'.$name.'</span>';
            echo ' &nbsp; &nbsp; ';
            echo '&nbsp; <span title="Rename" style="cursor: pointer" class="fa fa-pencil" onclick="renameFolder(\''.$id.'\')"></span> ';
            echo '&nbsp; <span title="Delete" style="cursor: pointer" class="fa fa-trash" onclick="deleteFolder(\''.$id.'\')"></span> ';
            echo '</div>';
        }
    
    } while(true);
}
catch(PDOException $e) 
{
    echo $e->getMessage();
}
$dbh = null;
?>
