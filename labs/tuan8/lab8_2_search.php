
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Lab8_2- PDO - Mysql - Search - parameter </title>
    <style>
        /* Định dạng khung chứa nội dung */
        #container {
            width: 800px;
            margin: 0 auto;
            /* căn giữa trang */
        }

        /* Định dạng bảng */
        table {
            width: auto;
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
        td img {
            display: block;
            margin: 0 auto;
            width: 40px;
        }
        #a_underline {
            text-decoration: none;
        }
        p, ol {
            color: blue;
        }	
    </style>
</head>

<body>
    <div id="container">
        <h1>TÌM KIẾM THÔNG TIN SÁCH</h1>
        <!-- Chuyển form sang GET để gởi string query -->
        <form action="" method="GET">
            <hr>
            <input type="text" name="SearchName" placeholder="từ, nhật, điển, thị...">
            <input type="submit" name="btntim" value="Tim">
        </form>
        <p>
            Các chức năng đã xử lý trên trang:
            <ol  class="mota_text">
                <li>Tìm theo tên sách;</li>
                <li>Phân trang</li>
                <li>Hiển thị hình 40px</li>
                <li>Mô tả hiển thị 20 từ đầu tiên</li>
            </ol>
        </p>
        
    </div>
</body>

</html>