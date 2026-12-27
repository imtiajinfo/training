<?php
include "db_connect.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>php image gallery</title>
    <style>

        .flex-container {
            display: flex;
            flex-flow: row wrap;
            justify-content: space-around;
            align-items: center;
        }
        .flex-container > div {
            width: 300px;
            margin: 10px;
        }
        .flex-container > div img{
            width: 100%;
        }
        h4{
            margin: 6px 0;
            padding: 0;
        }
    </style>
</head>
<body>

<a href="create.php">Add Image</a>
<hr>
<div class="flex-container">
    <?php
    $sql = "SELECT * FROM gallery";
    $statement = $pdo->query($sql);
    // get all gallery image
    $galleries = $statement->fetchAll(PDO::FETCH_ASSOC);
    if ($galleries){
        foreach ($galleries as $gallery){?>

    <div>
        <img src="<?php echo $gallery['photo'];?>" alt="">
         <h4><?php echo $gallery['title'];?></h4>
        <a href="edit.php?id=<?php echo $gallery['id'];?>">Edit</a> |
        <a onclick="return confirm('Are you sure delete?')" href="delete.php?id=<?php echo $gallery['id'];?>">Delete</a>
    </div>
    <?php
        }
    }
    ?>
</div>

</body>
</html>