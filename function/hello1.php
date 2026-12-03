<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

 <?php 
    include ("hello.php");
 ?>
<body>
    <form action="" method="POST">
        <input type="text" name="hi" placeholder="Enter your name">
        <button type="submit">OK</button>

        <p> kết quả: 
            <?php hienthi($xinchao); ?>
        </p>
    </form>
    
</body>
</html>