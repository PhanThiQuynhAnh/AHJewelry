<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8" />
    <title>Quản lý loại sách</title>
    <style>
        /* Định dạng khung chứa nội dung */
        #container {
            width: 600px;
            margin: 0 auto;
            /* căn giữa trang */
        }

        /* Định dạng bảng */
        table {
            width: 100%;
            border-collapse: collapse;
            /* gộp viền */
        }

        /* Định dạng cho ô tiêu đề và ô dữ liệu */
        th,
        td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
            /* viền mỏng màu xám */
        }

        /* .pagination {
            margin-top: 15px;
            text-align: center;
        }

        .pagination a,
        .pagination strong {
            display: inline-block;
            margin: 0 3px;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background-color: #007BFF;
            transition: background-color 0.3s, transform 0.2s;
        }

        .pagination strong {
            background-color: #0056b3;
        }

        .pagination a:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .pagination a.prev,
        .pagination a.next {
            background-color: #28a745;
        }

        .pagination a.prev:hover,
        .pagination a.next:hover {
            background-color: #1e7e34;
        } */
        p, ol {
            color: blue;
        }
    </style>
</head>

<body>
    <div id="container">

        <!-- Form thêm loại sách mới -->
        <h3>Thêm Loại Sách Mới</h3>
        <form action="lab8_3.php" method="post">
            <table border="1px">
                <tr>
                    <td>Mã loại:</td>
                    <td><input type="text" name="cat_id" placeholder="varchar(5)" required /></td>
                </tr>
                <tr>
                    <td>Tên loại:</td>
                    <td><input type="text" name="cat_name" required /></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="sm_insert" value="Thêm" />
                    </td>
                </tr>
            </table>
        </form>
        <p>Các chức năng đã xử lý trên trang:
            <ol>
                <li>CRUD - Thêm, Hiển thị, Sửa, Xóa bảng category (loại sách)</li>
                <li>Phân trang</li>
                <li>Chặn xóa Mã loại trong blacklist</li>
                <li>Khóa cột Mã loại không cho edit</li>
            </ol>
        </p>
        
        <!-- Hiển thị danh sách loại sách -->
        <h3>Danh Sách Loại Sách</h3>
        <table border="1px">
            <tr>

                <th>STT</th>
                <th>Mã loại</th>
                <th>Tên loại</th>
                <th>Thao tác</th>
            </tr>
                            <tr>
                    <td>1</td>
                    <td>1</td>
                    <td>kinh te</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=1'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=1'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>2</td>
                    <td>13</td>
                    <td>abcwwww</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=13'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=13'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>3</td>
                    <td>cxv</td>
                    <td>xbxcbvcxb</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=cxv'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=cxv'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>4</td>
                    <td>gk</td>
                    <td>Giáo Khoa0311</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=gk'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=gk'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>5</td>
                    <td>int</td>
                    <td>SDT</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=int'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=int'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>6</td>
                    <td>khkt</td>
                    <td>Kỹ thuật</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=khkt'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=khkt'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>7</td>
                    <td>kt</td>
                    <td>Kinh Tế</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=kt'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=kt'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>8</td>
                    <td>Ls</td>
                    <td>Lịch sử 1</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=Ls'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=Ls'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>9</td>
                    <td>nn</td>
                    <td>Ngoại Ngữ</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=nn'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=nn'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>10</td>
                    <td>pl</td>
                    <td>Pháp luật</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=pl'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=pl'>Sửa</a>
                    </td>
                </tr>
                            <tr>
                    <td>11</td>
                    <td>td</td>
                    <td>Từ Điển</td>
                    <td>
                        <!-- Link xóa loại sách, có xác nhận trước khi xóa -->
                        <a href='lab8_3_del.php?cat_id=td'
                            onclick="return confirm('Bạn có chắc chắn muốn xóa loại sách này?');">Xóa</a>
                        |
                        <!-- Link sửa loại sách -->
                        <a href='lab8_3_update.php?cat_id=td'>Sửa</a>
                    </td>
                </tr>
                    </table>
        <!-- Thanh phân trang -->
                <div class="pagination">
            
                                                <strong>1</strong>
                                                                <a href="?page=2">&nbsp;2&nbsp;</a>
                            
                            <a href="?page=2" class="next">Sau »</a>
                    </div>
    </div>
</body>

</html>