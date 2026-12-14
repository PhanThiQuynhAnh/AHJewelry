<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5.2_NC UPLOAD NHIỀU FILE</title>
</head>

<body>
    <form action="lab5.2_nc.php" method="post" enctype="multipart/form-data">
        Chọn nhiều hình ảnh 1 lúc: <input type="file" name="image[]" multiple><br>
        <!-- Chọn hình ảnh 2: <input type="file" name="image[]" multiple><br> -->
        <input type="submit" value="Tải lên">
    </form>
    <br>
    


</body>

</html>