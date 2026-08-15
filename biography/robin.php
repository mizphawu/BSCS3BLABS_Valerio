<!DOCTYPE html>
<html lang="en">
    <head>
        <?php $titletext = "My Cats"; ?>
        <title>
            <?php echo $titletext; ?> 
        </title>
    </head>
    <body>
        <?php $headertext = "I have two cats <3"; ?>
        <header> 
            <h1>
                <?php echo $headertext; ?> 
            </h1>
        </header>

        <p>Welcome! This page will be all about introducing my cute cats. </p>

        <p>The first one is Robin, who I rescued when I saw him injured on the road. I fundraised around 44,000 pesos for this recovery and surgeries and now he is fat and happy living with me. </p>
        <img src="pictures/robin.jpeg" width="300" height="400" alt="A picture of a fat orange cat with one eye.">

        <p>The second one is Jack, who was given to me for free by someone who liked what I was doing for Robin. He's a Persian and he's not very smart.</p>

        <img src="pictures/Untitled.jpeg" width="300" height="400" alt="A picture of a white cat with his mouth open.">

        <br><br>
        <a href="index.php"> Home Page </a>
            <br><br>
        <a href="biography.php"> Facts about me </a>
    </body>
</html>