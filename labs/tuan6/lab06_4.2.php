<!DOCTYPE html>
<html lang="vi">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Lab6_4.2</title>
  <style>
    fieldset {
      width: 50%;
      margin: 20px auto;
      padding: 10px;
      border: 2px solid orange;
      border-radius: 10px;
      background: #f9f9f9;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    legend {
      font-size: 22px;
      color: #333;
      padding: 3px 6px;
      background-color: #f9f9f9;
      border-radius: 20px;
    }

    .info {
      width: 600px;
      color: #006;
      background: #6FC;
      margin: 0 auto;
      padding: 10px;
    }

    input[type="submit"] {
      background: red;
      color: white;
      margin: 10px;
      padding: 5px 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);

    }

    input[type="submit"]:hover {
      background: orange;
    }

    #frm1 input {
      width: auto;
    }
  </style>
</head>

<body>
  <fieldset>
    <legend style="margin:0 auto; font-weight: bold;">ĐĂNG KÍ THÔNG TIN</legend>
    <form action="lab06_4.2.php" method="post" enctype="multipart/form-data" id='frm1'>
      <table align="center">
        <tr>
          <td width="120">UserName</td>
          <td width="317"><input type="text" name="username" value="" />*</td>
        </tr>
        <tr>
          <td>Mật khẩu</td>
          <td><input type="password" name="password" id="password" />*</td>
        </tr>
        <tr>
          <td></td>
          <td><input type="checkbox" onclick="displayPass()">Hiện mật khẩu</td>
        </tr>
        <tr>
          <td>Email</td>
          <td><input type="text" name="email" value="" />*</td>
        </tr>
        <tr>
          <td>Ngày sinh "text"</td>
          <td><input type="text" placeholder="dd/mm/yyyy" name="date" value="" />*</td>
        </tr>
        <tr>
          <td>Ngày sinh "date"</td>
          <td><input type="date" name="date2" value="" />*</td>
        </tr>
        <tr>
          <td>Điện thoại</td>
          <td><input type="text" name="phone" value="" /></td>
        </tr>
        <tr>
          <td colspan="2" align="center"><input type="submit" value="Đăng kí" name="submit"></td>
        </tr>
      </table>
    </form>
  </fieldset>

  <script>
    // Hàm hiện mật khẩu bằng JS
    function displayPass() {
      var passwordField = document.getElementById('password');
      var checkbox = document.querySelector('input[type="checkbox"]');
      if (checkbox.checked) {
        passwordField.type = 'text'; // Hiển thị mật khẩu
      } else {
        passwordField.type = 'password'; // Ẩn mật khẩu
      }
    }
  </script>
  <hr> <div style='background: lightgrey'><pre><code style="color: #000000">&lt;script&gt;
  // Hàm hiện mật khẩu bằng JS
  function displayPass() {
    var passwordField = document.getElementById('password');
    var checkbox = document.querySelector('input[type="checkbox"]');
    if (checkbox.checked) {
      passwordField.type = 'text'; // Hiển thị mật khẩu
    } else {
      passwordField.type = 'password'; // Ẩn mật khẩu
    }
  }
&lt;/script&gt;
<span style="color: #0000BB">&lt;?php
</span><span style="color: #FF8000">// Xử lý để không hiện số 1 khi thỏa các điều kiện
// code here
</span><span style="color: #007700">if (</span><span style="color: #0000BB">$sm </span><span style="color: #007700">!= </span><span style="color: #DD0000">""</span><span style="color: #007700">) {
</span><span style="color: #0000BB">?&gt;
</span>  &lt;div class="info"&gt;
    <span style="color: #0000BB">&lt;?php
    </span><span style="color: #007700">if (</span><span style="color: #0000BB">checkUserName</span><span style="color: #007700">(</span><span style="color: #0000BB">$username</span><span style="color: #007700">) == </span><span style="color: #0000BB">false</span><span style="color: #007700">)
      echo </span><span style="color: #DD0000">"Username: Các ký tự được phép: a-z, A-Z, số 0-9, ký tự ., _ và - &lt;br&gt;"</span><span style="color: #007700">;
    elseif (</span><span style="color: #0000BB">checkPassword</span><span style="color: #007700">(</span><span style="color: #0000BB">$password</span><span style="color: #007700">) == </span><span style="color: #0000BB">true</span><span style="color: #007700">) {
      echo </span><span style="color: #0000BB">checkPassword</span><span style="color: #007700">(</span><span style="color: #0000BB">$password</span><span style="color: #007700">);
      </span><span style="color: #FF8000">// $passCheck = checkPassword($password);
      // echo $passCheck;
    </span><span style="color: #007700">} elseif (</span><span style="color: #0000BB">checkEmail</span><span style="color: #007700">(</span><span style="color: #0000BB">$email</span><span style="color: #007700">) == </span><span style="color: #0000BB">false</span><span style="color: #007700">)
      echo </span><span style="color: #DD0000">"Định dạng email sai!&lt;br&gt;"</span><span style="color: #007700">;
    elseif (</span><span style="color: #0000BB">checksdt</span><span style="color: #007700">(</span><span style="color: #0000BB">$phone</span><span style="color: #007700">) == </span><span style="color: #0000BB">false</span><span style="color: #007700">)
      echo </span><span style="color: #DD0000">"Số điện thoại chỉ chứa ký tự số!&lt;br&gt;"</span><span style="color: #007700">;
    elseif (</span><span style="color: #0000BB">checkNgaySinh</span><span style="color: #007700">(</span><span style="color: #0000BB">$date</span><span style="color: #007700">) == </span><span style="color: #0000BB">false</span><span style="color: #007700">)
      echo </span><span style="color: #DD0000">"Ngày sinh 'text' phải theo định dạng dd/mm/yyyy hoặc dd-mm-yyyy!&lt;br&gt;"</span><span style="color: #007700">;
    elseif (</span><span style="color: #0000BB">formatNgaySinh</span><span style="color: #007700">(</span><span style="color: #0000BB">$date2</span><span style="color: #007700">) == </span><span style="color: #0000BB">false</span><span style="color: #007700">)
      echo </span><span style="color: #DD0000">"Chưa chọn ngày sinh 'date'"</span><span style="color: #007700">;
    else {
      echo </span><span style="color: #DD0000">"✔️ Đăng kí thành công &lt;br /&gt;"</span><span style="color: #007700">;
    }
    </span><span style="color: #0000BB">?&gt;
</span>  &lt;/div&gt;
<span style="color: #0000BB">&lt;?php
</span><span style="color: #007700">}
</span><span style="color: #0000BB">?&gt;</span></code></pre></div></body>

</html>