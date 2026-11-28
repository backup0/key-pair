<?php
session_start(); 
$currentTable = 'note0';
require('PasswordHash.php');

if(isset($_SESSION['uid']))
{
    header('Location: notes.php?usr='.$_SESSION['uid']);
    exit;
}

if (!isset($_GET['token']))
{
    echo 'Not doing this right';
    exit;
}

/*
if(!empty($_SESSION['uid']))
{
    header('Location: notes.php?usr='.$_SESSION['uid']);
    exit;
}

if (empty($_GET['token']))
{
    echo 'Not doing this right!';
    exit;
}
*/

$url = 'https://www.googleapis.com/oauth2/v3/tokeninfo?id_token='.$_GET['token'];
$sex = file_get_contents($url);

$diac = json_decode($sex, true);

// check aud ..
// get email
// geit uid.
$aud = $diac['aud'];
$email = $diac['email'];
$sub = $diac['sub'];

if ($aud !== '964570414910-kkradnbsuef7j8b3kdlqcpm4ur2p2e84.apps.googleusercontent.com')
{
    echo 4;
    exit;
}
else
{
    $rtn = 0;
    try 
    {      
        // l type 1 = Google
        /*
        # SQLite Database
        $dbh = new PDO('sqlite:database.db');
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  
        */
        require('dopener.php');
        //
        // first see if we already have the email registered
        $sh = $dbh->prepare('select * from user where ext=:ext and ltype = 1;');
        $sh->bindParam(':ext', $sub);
        $sh->execute();

        $result = $sh->fetch(PDO::FETCH_NUM);
        
        if (!empty($result)) // email already exists .. log the user in
        {
            //uid INTEGER PRIMARY KEY, email TEXT UNIQUE, ext TEXT, ltype INT, tbl TEXT, type INT)';
            $a = $_SESSION['uid'] = $result[0];
            $b = $_SESSION['uname'] = $result[1];
            $_SESSION['table'] = $result[4];
            $_SESSION['type'] = $result[5];
            $rtn = 0;
        }   
        else
        {
            $sh = $dbh->prepare('insert into user(uid, email, ext, ltype, tbl, type) values(:uid, :email, :ext, 1, :table, 1)');
            $retryCount = 0;    
            do
            {
                $uid = getId();            
                $retry = false;
                try
                {
                    $sh->bindParam(':uid', $uid);
                    $sh->bindParam(':email', $email);
                    $sh->bindParam(':ext', $sub);
                    $sh->bindParam(':table', $currentTable);                
                    $sh->execute();
                    
                    $_SESSION['uid'] = $uid;
                    $_SESSION['uname'] = $email;
                    $_SESSION['table'] = $currentTable;
                    $_SESSION['type'] = '1';
                }
                catch(PDOException $e) 
                {
                    if ($e->getCode() == 23000)
                    {
                        $retry = true;
                    }
                    else
                    {
                        // some other db problem
                    }
                }
                if ($retryCount++ > 25)
                {
                    echo 'Too many retries ... try again later';
                    break;
                }
            } while($retry);
            
            /*
            // ??
            $sh = $dbh->prepare('insert into user(email, ext, ltype, tbl, type) values(:email, :ext, 1, :table, 1)');
            $sh->bindParam(':email', $email);
            $sh->bindParam(':ext', $sub);
            $sh->bindParam(':table', $currentTable);                
            $sh->execute();
            
            $id = $dbh->lastInsertId();
            
            $_SESSION['uid'] = $id;
            $_SESSION['uname'] = $email;
            $_SESSION['table'] = $currentTable;
            $_SESSION['type'] = '1';
            */
        }
    }
    catch(PDOException $e) 
    {
        $rtn = 2;
    }
    $dbh = null;
    echo $rtn;
}
$dbh = null;

function getId()
{
    $shit = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $uid = '';
    for ($i = 0; $i < 10; $i++)
    {
        $uid = $uid.substr($shit, mt_rand(0, 61), 1);
    }
    return $uid;
}
?>