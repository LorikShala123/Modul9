<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="get">
        <label>Username:</label>
        <input type="text" name="username">
        <br>
        <label>Password:</label> <br>
        <input type="password" id="" name="password" placeholder="password"><br><br>
        <button type="submit">MERR TE DHENA ME GET</button>
    </form>


    <?php
    if(isset($_GET['username']) && isset($_GET['password'])){ 
        $perdoruesi = $_GET['username'];
        $pass=$_GET['password'];
        echo "<h3>Metoda Get</h3>";
        echo $perdoruesi;
        echo "<br>";
        echo $pass;
    }

    else{
        echo "<h3>Ju lutem plotesoni formen </h3>";
    }


    ?>



</body>
</html>