<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4.3 - Đăng ký thành viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
</head>
<body class="container mt-3">
    <h2>Đăng ký thành viên</h2>
    <form class="form-control w-100" style="background-color: #f9f9f9;" action="" method="post" enctype="multipart/form-data" class="form-control">
        <label for="username">Tên đăng nhập (*):</label>
        <input class="form-control" type="text" id="username" name="username" required>

        <label for="password">Mật khẩu (*):</label>
        <input class="form-control" type="password" id="password" name="password" required>

        <label for="confirm_password">Nhập lại mật khẩu (*):</label>
        <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
		<br>
        <label for="gender">Giới tính (*):</label>
        <input type="radio" id="male" name="gender" value="Nam" required>
        <label for="male">Nam</label>
        <input type="radio" id="female" name="gender" value="Nữ" required>
        <label for="female">Nữ</label><br>
        <label for="hobbies">Sở thích:</label>
        <textarea class="form-control" id="hobbies" name="hobbies"></textarea>

        <label for="image">Hình ảnh (tùy chọn):</label>
        <input class="form-control w-auto" type="file" id="image" name="image" accept="image/*">

        <label for="province">Tỉnh (*):</label>
        <select class="form-control w-auto" id="province" name="province" required>
            <option value="">Chọn tỉnh</option>
            <option value="Hà Nội">Hà Nội</option>
            <option value="Hồ Chí Minh">Hồ Chí Minh</option>
            <option value="Đà Nẵng">Đà Nẵng</option>
            <option value="Khánh Hòa">Khánh Hòa</option>
            <!-- Thêm các tỉnh khác nếu cần -->
        </select><br>

        <input type="submit" value="Đăng ký" class="btn btn-primary">
        <input type="reset" value="Reset" class="btn btn-danger">
    </form><br>

    </body>
</html>