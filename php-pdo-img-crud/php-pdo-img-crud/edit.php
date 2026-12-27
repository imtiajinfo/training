<?php
include "db_connect.php";
$imgError = $titleError='';
if (isset($_POST['update']) && $_POST['id']){
    $id             = $_POST['id'];
    $title          = trim($_POST['title']);
    $old_image      = trim($_POST['old_image']);

    $fileName       = $_FILES['photo']['name'];
    $fileTmpDir     = $_FILES['photo']['tmp_name'];
    $fileSize       = $_FILES['photo']['size'];
    if (empty($title)){
        $titleError = "Title field is required";
    }

    if ($fileName){
        $ext = strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
        $allowItem =array('jpg','jpeg','png');
        $uniqueImgName = uniqid().rand(1000,99999).'.'.$ext;
        $upload_Image = 'uploads/'.$uniqueImgName;
        if(in_array($ext,$allowItem)){
            if($fileSize < 1048576){
                unlink($old_image);
                move_uploaded_file($fileTmpDir,$upload_Image);
            }else{
                $imgError = "Image size less then 1mb required";
            }
        }else{
            $imgError = "Only jpg,jpeg & png allow";
        }
    }else{
        $upload_Image = $old_image;
    }

    if (empty($imgError) || empty($titleError)){
        // Prepare an insert statement
        $sql = "UPDATE gallery SET title=:title, photo=:photo WHERE id=:id";

        if($stmt = $pdo->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bindParam(':title', $param_title);
            $stmt->bindParam(':photo', $param_photo);
            $stmt->bindParam(':id', $param_id);

            // Set parameters
            $param_title = $title;
            $param_photo = $upload_Image;
            $param_id    = $id;
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Records updated successfully. Redirect to landing page
                header("location: index.php");
                exit();
            } else{
                echo "Something went wrong. Please try again later.";
            }
        }
        // Close statement
        unset($stmt);
    }
}
/*get exists data*/
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    /*select item for delete image*/
    $sql = "SELECT * FROM gallery WHERE id=:id";
    $selectStmt = $pdo->prepare($sql);
    $selectStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $selectStmt->execute();
    $row = $selectStmt->fetch(PDO::FETCH_ASSOC);
    extract($row);
}
?>

<form action="" method="post" enctype="multipart/form-data">
    <p>
        Select Image
        <input type="file" name="photo" ><br>
        <span style="color: red"> <?php echo $imgError??"";?> </span>
    </p>
    <p>
        <input type="text" name="title" placeholder="Enter image title" value="<?php echo $row['title'];?>"> <br>
        <span style="color: red"> <?php echo $titleError??"";?> </span>
    </p>
    <input type="hidden" name="old_image" value="<?php echo $row['photo'];?>">
    <input type="hidden" name="id" value="<?php echo $row['id'];?>">
    <p>
        <button type="submit" name="update">Upload</button>
    </p>
</form>
