<?php
include "db_connect.php";
$imgError = $titleError='';
if (isset($_POST['upload'])){
    $title = trim($_POST['title']);
    $fileName       = $_FILES['photo']['name'];
    $fileTmpName    = $_FILES['photo']['tmp_name'];
    $fileSize       = $_FILES['photo']['size'];
    $ext = strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
    $allowItem =array('jpg','jpeg','png');
    $uniqueImgName = uniqid().rand(1000,99999).'.'.$ext;
    $upload_Image = 'uploads/'.$uniqueImgName;
    if (empty($title)){
        $titleError = "Title field is required";
    }
    if (empty($fileName)){
        $imgError ="Please Select Image First";
    }elseif($fileSize>1048576){
        $imgError = "Image size less then 1mb required";
    }else{
        if(!in_array($ext,$allowItem)){
            $imgError = "Only jpg,jpeg & png allow";
        }
    }
    if (empty($imgError) && empty($titleError)){

        $sql = "INSERT INTO gallery(title,photo) VALUES (:title,:img)";
        if($stmt = $pdo->prepare($sql)){
            $stmt->bindParam(':title',$title);
            $stmt->bindParam(':img',$upload_Image);
            if ($stmt->execute()){
                if ($fileName !=null){
                    move_uploaded_file($fileTmpName,$upload_Image);
                }
                header("location:index.php");
            }
        }


    }

}

?>
<form action="" method="post" enctype="multipart/form-data">
    <p>
        Select Image
        <input type="file" name="photo" ><br>
        <span style="color: red"> <?php echo $imgError??"";?> </span>
    </p>
    <p>
        <input type="text" name="title" placeholder="Enter image title"> <br>
        <span style="color: red"> <?php echo $titleError??"";?> </span>
    </p>
    <p>
        <button type="submit" name="upload">Upload</button>
    </p>
</form>
