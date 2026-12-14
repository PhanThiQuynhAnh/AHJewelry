<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4.2 - Search</title>
    <script>
        // Hàm kiểm tra và chọn checkbox "Tất cả" nếu không có loại nào được chọn
        function checkAll() {
            const checkboxes = document.getElementsByName('loai[]');
            const selectAllCheckbox = document.querySelector('input[value="tatca"]');
            
            // Kiểm tra nếu không có checkbox nào được chọn
            let anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
            
            // Nếu không có checkbox nào được chọn, tự động chọn "Tất cả"
            if (!anyChecked) {
                selectAllCheckbox.checked = true;
                alert('Tất cả được chọn nếu ko chọn cái nào!');
            }
        }
    </script>
</head>
<body>

    <fieldset>
    <legend>Form_4.2</legend>
    <form action="lab5_4_2.php" method="get">
    Nhập tên sản phầm cần tìm :<input type="text" name="ten" required><br>
    Cách tìm:<input type="radio" name="ct" value="Gan_dung">Gần đúng
		  <input type="radio" name="ct" value="Chinh_xac">Chính xác<br>
    Loại sản phẩm:<br>
        <input type="checkbox" name="loai[]" value="loai1">Loại 1<br>
		<input type="checkbox" name="loai[]" value="loai2">Loại 2<br>
		<input type="checkbox" name="loai[]" value="loai3">Loại 3<br>
        <input type="checkbox" name="loai[]" value="tatca">Tất cả<br>
    <input type="submit" onclick="checkAll();">
</fieldset>
<u>Chưa</u> chọn loại. <hr>Array
(
)
<hr><pre><code style="color: #000000">
<span style="color: #0000BB">&lt;?php
</span><span style="color: #007700">if(isset(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'ten'</span><span style="color: #007700">])){
    echo </span><span style="color: #DD0000">"Tên sản phẩm vừa nhập: " </span><span style="color: #007700">. </span><span style="color: #0000BB">htmlspecialchars</span><span style="color: #007700">(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'ten'</span><span style="color: #007700">]);
    echo </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
}
if(isset(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'ct'</span><span style="color: #007700">])){
    echo </span><span style="color: #DD0000">"Cách tìm: " </span><span style="color: #007700">. </span><span style="color: #0000BB">htmlspecialchars</span><span style="color: #007700">(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'ct'</span><span style="color: #007700">]);
    echo </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
}
if(isset(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'loai'</span><span style="color: #007700">])){
    echo </span><span style="color: #DD0000">"Loại sản phẩm: "</span><span style="color: #007700">;
    if(</span><span style="color: #0000BB">is_array</span><span style="color: #007700">(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'loai'</span><span style="color: #007700">])){
        echo </span><span style="color: #0000BB">implode</span><span style="color: #007700">(</span><span style="color: #DD0000">", "</span><span style="color: #007700">,</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">[</span><span style="color: #DD0000">'loai'</span><span style="color: #007700">]); 
        </span><span style="color: #FF8000">//implode: Nối các giá trị trong mảng loai[] thành một chuỗi, ngăn cách nhau bằng dấu phẩy.
    </span><span style="color: #007700">}
} else {
    echo </span><span style="color: #DD0000">"Chưa chọn loại. "</span><span style="color: #007700">;
}
echo </span><span style="color: #DD0000">"&lt;hr&gt;"</span><span style="color: #007700">;
    </span><span style="color: #0000BB">print_r</span><span style="color: #007700">(</span><span style="color: #0000BB">$_GET</span><span style="color: #007700">);
</span><span style="color: #0000BB">?&gt;
</span></code></pre>
</body>
</html>