<?php
/*
ini_set('session.gc_maxlifetime', 3600);??
https://www.000webhost.com/forum/web-programming/10668-php-sessions.html ??
*/
session_start();
/*
if(!empty($_SESSION['uid']))
{
    header('Location: notes.php?user'.$_SESSION['uid']);
    exit;
}*/

if (isset($_SESSION['uid']))
{
    header('Location: notes.php?user'.$_SESSION['uid']);
    exit;
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>{key:pair}</title>
        <meta charset="UTF-8">
        <meta name="google-signin-scope" content="profile email">
        <meta name="google-signin-client_id" content="964570414910-kkradnbsuef7j8b3kdlqcpm4ur2p2e84.apps.googleusercontent.com">
        <script src="https://apis.google.com/js/platform.js" async="" defer type="text/javascript"></script>
        <link rel="stylesheet" href="style.css">
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script> -->
    </head>
<body>

<div class="jjhuy">
    <h1>{key:pair}</h1>
    <br>
    <h3>Signin / Signup with Google ...</h3>
    <br><div onclick="funko()" id="dt" class="g-signin2" data-onsuccess="onSignIn"></div>
</div>
<script>

function rew()
{
    var t = document.getElementsByClassName("abcRioButtonContents");

    if (t.length > 0)
    {
        var cn = t[0].childNodes;
        if (cn.length == 2)
        {
            cn[0].textContent = cn[1].textContent = "Sign In";
        }
    }
}
//undefined
//t.le/
//undefined
//t.length
//1
//var cn = t[0].childNodes;
//undefined
//cn.length/
//2
//cn[0].textContent = "Go";
//"Go"
//cn[1].textContent = "go";

</script>
<script>       
        var tippy = false;

        function funko()
        {
            console.log("@ fanko...");
            tippy = true;
        }
        
        function onSignIn(googleUser) 
        {
            rew();
            if (tippy)
            {
                //console.log("Do Zomething ...");
                //var id_token = googleUser.getAuthResponse().id_token;
                aut(googleUser.getAuthResponse().id_token);
            }
            else
            {
                console.log("Do notheng ...");
            }
          /*
          var profile = googleUser.getBasicProfile();
          console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
          console.log('Name: ' + profile.getName());
          console.log('Image URL: ' + profile.getImageUrl());
          console.log('Email: ' + profile.getEmail());
          var id_token = googleUser.getAuthResponse().id_token;
          console.log(id_token);
          aut(id_token);
          */
        }
        
        function aut(id_token)
        {
            var xhttp = new XMLHttpRequest();    
            xhttp.onreadystatechange = function() 
            {
                if (xhttp.readyState == 4 && xhttp.status == 200) 
                {
                    var ct = xhttp.responseText;
                    console.log(ct);                    
                    
                    if (ct == "0")
                    {
                        location.href = "notes.php";
                    }
                    else if (ct == "1")
                    {
                        console.log("ID Exists ..");
                    }
                    else
                    {
                    }
                }
            }
            
            var reqURL = "gsi.php?token=" + id_token;
            xhttp.open("GET", reqURL, true);
            xhttp.send();
        }

    </script>

</body>
</html>