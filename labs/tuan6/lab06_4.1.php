<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Lab6_1</title>
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
<style>
    fieldset {
        width: 50%;
        margin: 20px auto;
        padding: 10px;
        border: 2px solid lightskyblue;
        border-radius: 10px;
        background: transparent;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    legend {
        font-size: 22px;
		color: #333;
		padding: 3px 6px;
		background-color: WHITE;
		border-radius: 20px;
    }

    table {
        width: 100%;
    }

    td {
        padding: 5px;
        font-weight: bold;
        color: #333;
    }

    input[type="text"],
    input[type="password"],
    textarea {
        width: 95%;
        padding: 3px;
        border: 1px solid #ccc;
        border-radius: 5px;
        transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus,
    textarea:focus {
        border: 2px solid lightcoral;
        outline: none;
    }

    textarea {
        height: 50px;
        resize: none;
    }

    input[type="submit"] {
        background: cornflowerblue;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.3s;
		box-shadow: 0 0 10px rgba(0,0,0,0.4);

    }

    input[type="submit"]:hover {
        background: lightskyblue;
    }
	
	.info {
		width: 90%;
        margin: 5px auto;
        padding: 10px;
        /* border: 2px solid lightblue; */
        border-radius: 5px;
        background: lightblue;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
	}
</style>

</head>

<body>
	<fieldset>
		<legend style="margin:0 auto; font-weight: bolder;">THÔNG TIN ĐĂNG KÍ</legend>
		<form action="lab06_4.1.php" method="post" enctype="multipart/form-data">
			<table align="center">
				<tr>
					<td>Tên đăng nhập:</td>
					<td><input type="text" name="username" placeholder="ít nhất 6 ký tự"
							value=""></td>
				</tr>
				<tr>
					<td>Mật khẩu:</td>
					<td><input type="password" name="password1" placeholder="ít nhất 8 ký tự" /></td>
				</tr>
				<tr>
					<td>Nhập lại mật khẩu:</td>
					<td><input type="password" name="password2" placeholder="" /></td>
				</tr>
				<tr>
					<td>Họ Tên:</td>
					<td><input type="text" name="name" placeholder="chứa ít nhất 2 từ" value="" /></td>
				</tr>
				<tr>
					<td>Thông tin:</td>
					<td><textarea name="thong_tin"></textarea></td>
				</tr>
				<tr>
					<td colspan="2" align="center"><input type="submit" value="Đăng kí" name="submit"></td>
				</tr>
			</table>
		</form>
	</fieldset>

	<hr> <div style='background: lightgrey'><pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php
    </span><span style="color: #007700">if (</span><span style="color: #0000BB">$sm </span><span style="color: #007700">!= </span><span style="color: #DD0000">""</span><span style="color: #007700">) {
        </span><span style="color: #0000BB">$err </span><span style="color: #007700">= </span><span style="color: #DD0000">""</span><span style="color: #007700">;
        if (</span><span style="color: #0000BB">strlen</span><span style="color: #007700">(</span><span style="color: #0000BB">$username</span><span style="color: #007700">) &lt; </span><span style="color: #0000BB">6</span><span style="color: #007700">)         </span><span style="color: #0000BB">$err </span><span style="color: #007700">.= </span><span style="color: #DD0000">" Username ít nhất phải 6 ký tự!&lt;br&gt;"</span><span style="color: #007700">;
        if (</span><span style="color: #0000BB">$password1 </span><span style="color: #007700">!= </span><span style="color: #0000BB">$password2</span><span style="color: #007700">)     </span><span style="color: #0000BB">$err </span><span style="color: #007700">.= </span><span style="color: #DD0000">"Mật khẩu và mật khẩu nhập lại không khớp. &lt;br&gt;"</span><span style="color: #007700">;
        if (</span><span style="color: #0000BB">strlen</span><span style="color: #007700">(</span><span style="color: #0000BB">$password1</span><span style="color: #007700">) &lt; </span><span style="color: #0000BB">8</span><span style="color: #007700">)         </span><span style="color: #0000BB">$err </span><span style="color: #007700">.= </span><span style="color: #DD0000">"Mật khẩu phải ít nhất 8 ký tự.&lt;br&gt;"</span><span style="color: #007700">;
        if (</span><span style="color: #0000BB">str_word_count</span><span style="color: #007700">(</span><span style="color: #0000BB">$name</span><span style="color: #007700">) &lt; </span><span style="color: #0000BB">2</span><span style="color: #007700">)     </span><span style="color: #0000BB">$err </span><span style="color: #007700">.= </span><span style="color: #DD0000">"Họ tên phải chứa ít nhất 2 từ "</span><span style="color: #007700">;
        </span><span style="color: #FF8000">// 1. Loại bỏ các thẻ HTML trong thong_tin
        </span><span style="color: #0000BB">$thong_tin </span><span style="color: #007700">= </span><span style="color: #0000BB">strip_tags</span><span style="color: #007700">(</span><span style="color: #0000BB">$thong_tin</span><span style="color: #007700">);
        </span><span style="color: #FF8000">// 2. Thay thế các ký tự xuống dòng (\n) bằng &lt;br&gt;
        </span><span style="color: #0000BB">$thong_tin </span><span style="color: #007700">= </span><span style="color: #0000BB">nl2br</span><span style="color: #007700">(</span><span style="color: #0000BB">$thong_tin</span><span style="color: #007700">);
        </span><span style="color: #FF8000">// 3. Thêm dấu \ trước các ký tự nháy đơn ('), dùng addslashes
        </span><span style="color: #0000BB">$thong_tin_escaped </span><span style="color: #007700">= </span><span style="color: #0000BB">addslashes</span><span style="color: #007700">(</span><span style="color: #0000BB">$thong_tin</span><span style="color: #007700">);
        </span><span style="color: #FF8000">// 4. Loại bỏ các ký tự \ trước các ký tự đặc biệt
        </span><span style="color: #0000BB">$thong_tin_escaped </span><span style="color: #007700">= </span><span style="color: #0000BB">stripslashes</span><span style="color: #007700">(</span><span style="color: #0000BB">$thong_tin_escaped</span><span style="color: #007700">);
</span><span style="color: #0000BB">?&gt;
</span>    &lt;div class="info"&gt;
        <span style="color: #0000BB">&lt;?php
        </span><span style="color: #007700">if (</span><span style="color: #0000BB">$err </span><span style="color: #007700">!= </span><span style="color: #DD0000">""</span><span style="color: #007700">) echo </span><span style="color: #0000BB">$err</span><span style="color: #007700">;
        else {
            echo </span><span style="color: #DD0000">"Username: </span><span style="color: #0000BB">$username</span><span style="color: #DD0000"> &lt;br&gt;"</span><span style="color: #007700">;
            </span><span style="color: #0000BB">$password_md5 </span><span style="color: #007700">= </span><span style="color: #0000BB">md5</span><span style="color: #007700">(</span><span style="color: #0000BB">$password1</span><span style="color: #007700">);  </span><span style="color: #FF8000">// Mã hóa bằng MD5 (128bit) 32 ký tự
            </span><span style="color: #0000BB">$password_sha1 </span><span style="color: #007700">= </span><span style="color: #0000BB">sha1</span><span style="color: #007700">(</span><span style="color: #0000BB">$password_md5</span><span style="color: #007700">); </span><span style="color: #FF8000">// Mã hóa kết quả MD5 bằng SHA1 (160bit) 40 ký tự
            </span><span style="color: #0000BB">$password_sha256 </span><span style="color: #007700">= </span><span style="color: #0000BB">hash</span><span style="color: #007700">(</span><span style="color: #DD0000">'sha256'</span><span style="color: #007700">, </span><span style="color: #0000BB">$password1</span><span style="color: #007700">); </span><span style="color: #FF8000">//sha256 64 ký tự HEX
            </span><span style="color: #0000BB">$password_sha3_256 </span><span style="color: #007700">= </span><span style="color: #0000BB">hash</span><span style="color: #007700">(</span><span style="color: #DD0000">'sha3-256'</span><span style="color: #007700">, </span><span style="color: #0000BB">$password1</span><span style="color: #007700">);

            echo </span><span style="color: #DD0000">"Mật khẩu đã mã hóa MD5: " </span><span style="color: #007700">. </span><span style="color: #0000BB">$password_md5 </span><span style="color: #007700">. </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"Mật khẩu đã mã hóa SHA1: " </span><span style="color: #007700">. </span><span style="color: #0000BB">$password_sha1 </span><span style="color: #007700">. </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"&lt;hr&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"Mật khẩu đã mã hóa sha256: " </span><span style="color: #007700">. </span><span style="color: #0000BB">$password_sha256 </span><span style="color: #007700">. </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"Mật khẩu đã mã hóa sha3-256: " </span><span style="color: #007700">. </span><span style="color: #0000BB">$password_sha3_256 </span><span style="color: #007700">. </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"&lt;hr&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"Họ tên: " </span><span style="color: #007700">. </span><span style="color: #0000BB">ucwords</span><span style="color: #007700">(</span><span style="color: #0000BB">$name</span><span style="color: #007700">) . </span><span style="color: #DD0000">"&lt;br&gt;"</span><span style="color: #007700">;
            echo </span><span style="color: #DD0000">"Thông tin đã xử lý: </span><span style="color: #0000BB">$thong_tin_escaped</span><span style="color: #DD0000">"</span><span style="color: #007700">;
            </span><span style="color: #FF8000">// echo "Mã hóa MD5 file " .$file . ' :' . md5_file($file);
            // echo "&lt;hr&gt;";
            // echo "Mã hóa SHA1 file " .$file . ' :' . sha1_file($file);
            // echo "&lt;hr&gt;";
            // echo "Mã hóa văn bản với RIPEMD: " .hash('ripemd160',$password1) ;
            // echo "&lt;hr&gt;";
            // echo "Mã hóa nhị phân với RIPEMD: " .hash('ripemd160',$password1,TRUE) ;
            // echo "&lt;hr&gt;";

        </span><span style="color: #007700">}
        </span><span style="color: #0000BB">?&gt;
</span>    &lt;/div&gt;
    <span style="color: #0000BB">&lt;?php
    </span><span style="color: #007700">}
    </span><span style="color: #0000BB">?&gt;</span></code></pre></div>
</body>

</html>