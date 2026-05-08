<?php

setcookie(
    "username",
    "Anirudh",
    time()+3600
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Cookies Example</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            background:
            linear-gradient(
                135deg,
                #240046,
                #5a189a,
                #9d4edd
            );

            overflow:hidden;
        }

        body::before{

            content:"";

            position:absolute;

            width:200%;
            height:200%;

            background:
            radial-gradient(
                circle,
                #ffffff22 1px,
                transparent 1px
            );

            background-size:40px 40px;

            animation:moveBg 20s linear infinite;
        }

        @keyframes moveBg{

            0%{
                transform:translate(0,0);
            }

            100%{
                transform:translate(-200px,-200px);
            }

        }

        .container{

            position:relative;

            width:450px;

            padding:40px;

            border-radius:25px;

            background:
            rgba(255,255,255,0.1);

            backdrop-filter:blur(12px);

            border:1px solid
            rgba(255,255,255,0.2);

            text-align:center;

            color:white;

            box-shadow:
            0 0 20px rgba(0,0,0,0.4);

            z-index:1;
        }

        h1{

            color:#ffb703;

            font-size:2.2rem;

            text-shadow:
            0 0 10px #ffb703,
            0 0 20px #ff8800;
        }

        p{

            margin-top:20px;

            font-size:1.1rem;

            color:#e2e8f0;
        }

    </style>

</head>

<body>

    <div class="container">

        <h1>

            <?php

            if(isset($_COOKIE['username'])){

                echo "Cookie Value: "
                . $_COOKIE['username'];
            }

            else{

                echo " Cookie Not Set";
            }

            ?>

        </h1>

        <p>

            PHP Cookie Stored Successfully 

        </p>

    </div>

</body>

</html>