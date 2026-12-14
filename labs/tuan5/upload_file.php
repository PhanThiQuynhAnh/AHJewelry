<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>UPLOAD FILE</title>
    </head>
    <body>
        <form action="upload_file.php" method="post" enctype="multipart/form-data">
            Chọn hình ảnh: <input type="file" name="image">
            <br>
            <input type="submit" value="Tải lên">
        </form>
        <br>
        <pre>
            <code style="color: #000000">
                <span style="color: #0000BB">&lt;?php
    </span>
                <span style="color: #007700">if (</span>
                <span style="color: #0000BB">$_SERVER</span>
                <span style="color: #007700">[</span>
                <span style="color: #DD0000">'REQUEST_METHOD'</span>
                <span style="color: #007700">] == </span>
                <span style="color: #DD0000">'POST'</span>
                <span style="color: #007700">) {
        </span>
                <span style="color: #FF8000">// Kiểm tra nếu có file được tải lên
        </span>
                <span style="color: #007700">if (</span>
                <span style="color: #0000BB">$_FILES</span>
                <span style="color: #007700">[</span>
                <span style="color: #DD0000">'image'</span>
                <span style="color: #007700">][</span>
                <span style="color: #DD0000">'error'</span>
                <span style="color: #007700">] == </span>
                <span style="color: #0000BB">0</span>
                <span style="color: #007700">) {
            </span>
                <span style="color: #FF8000">// Lấy tên file
            </span>
                <span style="color: #0000BB">$fileName </span>
                <span style="color: #007700">= </span>
                <span style="color: #0000BB">$_FILES</span>
                <span style="color: #007700">[</span>
                <span style="color: #DD0000">'image'</span>
                <span style="color: #007700">][</span>
                <span style="color: #DD0000">'name'</span>
                <span style="color: #007700">];

            </span>
                <span style="color: #FF8000">// Lấy loại MIME của file
            </span>
                <span style="color: #0000BB">$fileType </span>
                <span style="color: #007700">= </span>
                <span style="color: #0000BB">$_FILES</span>
                <span style="color: #007700">[</span>
                <span style="color: #DD0000">'image'</span>
                <span style="color: #007700">][</span>
                <span style="color: #DD0000">'type'</span>
                <span style="color: #007700">];

            </span>
                <span style="color: #FF8000">// Lấy đường dẫn tạm thời của file
            </span>
                <span style="color: #0000BB">$tempPath </span>
                <span style="color: #007700">= </span>
                <span style="color: #0000BB">$_FILES</span>
                <span style="color: #007700">[</span>
                <span style="color: #DD0000">'image'</span>
                <span style="color: #007700">][</span>
                <span style="color: #DD0000">'tmp_name'</span>
                <span style="color: #007700">];

            </span>
                <span style="color: #FF8000">// Lấy kích thước của file
            </span>
                <span style="color: #0000BB">$fileSize </span>
                <span style="color: #007700">= </span>
                <span style="color: #0000BB">$_FILES</span>
                <span style="color: #007700">[</span>
                <span style="color: #DD0000">'image'</span>
                <span style="color: #007700">][</span>
                <span style="color: #DD0000">'size'</span>
                <span style="color: #007700">];

            </span>
                <span style="color: #FF8000">// Kiểm tra xem loại file có phải là hình ảnh không
            </span>
                <span style="color: #007700">if (</span>
                <span style="color: #0000BB">in_array</span>
                <span style="color: #007700">(</span>
                <span style="color: #0000BB">$fileType</span>
                <span style="color: #007700">, [</span>
                <span style="color: #DD0000">'image/jpeg'</span>
                <span style="color: #007700">, </span>
                <span style="color: #DD0000">'image/png'</span>
                <span style="color: #007700">, </span>
                <span style="color: #DD0000">'image/gif'</span>
                <span style="color: #007700">])) {
                </span>
                <span style="color: #FF8000">// Di chuyển file từ thư mục tạm thời vào thư mục đích
                </span>
                <span style="color: #007700">if (</span>
                <span style="color: #0000BB">move_uploaded_file</span>
                <span style="color: #007700">(</span>
                <span style="color: #0000BB">$tempPath</span>
                <span style="color: #007700">, </span>
                <span style="color: #DD0000">"uploads/" </span>
                <span style="color: #007700">. </span>
                <span style="color: #0000BB">$fileName</span>
                <span style="color: #007700">)) {
                    echo </span>
                <span style="color: #DD0000">"File đã được tải lên thành công!"</span>
                <span style="color: #007700">;
                } else {
                    echo </span>
                <span style="color: #DD0000">"Lỗi khi di chuyển file!"</span>
                <span style="color: #007700">;
                }
            } else {
                echo </span>
                <span style="color: #DD0000">"Không phải file hình ảnh hợp lệ!"</span>
                <span style="color: #007700">;
            }
        } else {
            echo </span>
                <span style="color: #DD0000">"Có lỗi xảy ra khi tải file!"</span>
                <span style="color: #007700">;
        }
    }
</span>
                <span style="color: #0000BB">?&gt;</span>
            </code>
        </pre>
    </body>
</html>
