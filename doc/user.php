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
        <title>{key:pair} User</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    </head>
<body>

<div class="jjhuy">
    <h1>{key:pair}  <span class="fa fa-user"></span></h1>
    <br>
    <p>
    <span class="fa fa-arrow-left"></span> <a href="notes.php">Main</a>
     &nbsp; &nbsp;
    <span class="fa fa-sign-out"></span> <a href="logout.php">Log out</a></p>   
    
</div>
</body>
</html>