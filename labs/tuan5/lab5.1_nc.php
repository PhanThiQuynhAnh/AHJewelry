<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Lab5.1_nc</title>
</head>

<body>

    Array
(
)

    <hr>
    <!-- Link 1 đến Link 4 -->
    <a href="lab5.1_nc.php?x=1&y=2&z=3">Link 1</a><br>
    <a href="lab5.1_nc.php?x[]=1&x[]=2&y=3">Link 2</a><br>
    <a href="lab5.1_nc.php?mod=product&ac=detail&id=1">Link 3</a><br>
    <a href="lab5.1_nc.php?mod=product&ac=list&name=a&page=2">Link 4</a><br>
    <hr>

    <pre><code style="color: #000000">
&lt;fieldset&gt;
&lt;legend&gt;Form 1&lt;/legend&gt;
&lt;form action="lab5.1_nc.php" method="post"&gt;
    Nhập x: &lt;input type="text" name="x" value="<span style="color: #0000BB">&lt;?php </span><span style="color: #007700">echo isset(</span><span style="color: #0000BB">$_POST</span><span style="color: #007700">[</span><span style="color: #DD0000">'x'</span><span style="color: #007700">]) ? </span><span style="color: #0000BB">$_POST</span><span style="color: #007700">[</span><span style="color: #DD0000">'x'</span><span style="color: #007700">] : </span><span style="color: #DD0000">'1'</span><span style="color: #007700">; </span><span style="color: #0000BB">?&gt;</span>"&gt;&lt;br&gt;
    Nhập y: &lt;input type="text" name="y" value="<span style="color: #0000BB">&lt;?php </span><span style="color: #007700">echo isset(</span><span style="color: #0000BB">$_POST</span><span style="color: #007700">[</span><span style="color: #DD0000">'y'</span><span style="color: #007700">]) ? </span><span style="color: #0000BB">$_POST</span><span style="color: #007700">[</span><span style="color: #DD0000">'y'</span><span style="color: #007700">] : </span><span style="color: #DD0000">'2'</span><span style="color: #007700">; </span><span style="color: #0000BB">?&gt;</span>"&gt;&lt;br&gt;
    Nhập z: &lt;input type="text" name="z" value="<span style="color: #0000BB">&lt;?php </span><span style="color: #007700">echo isset(</span><span style="color: #0000BB">$_POST</span><span style="color: #007700">[</span><span style="color: #DD0000">'z'</span><span style="color: #007700">]) ? </span><span style="color: #0000BB">htmlspecialchars</span><span style="color: #007700">(</span><span style="color: #0000BB">$_POST</span><span style="color: #007700">[</span><span style="color: #DD0000">'z'</span><span style="color: #007700">]) : </span><span style="color: #DD0000">'3'</span><span style="color: #007700">; </span><span style="color: #0000BB">?&gt;</span>"&gt;&lt;br&gt;
    &lt;input type="submit" value="Submit"&gt;
    &lt;!-- Sử dụng htmlspecialchars() để hạn chế tấn công XSS từ người dùng.
        Ví dụ:  1. nhập mã &lt;b style="color: red;"&gt;1&lt;/b&gt; vào textbox
                2. nhập &lt;script&gt;alert("XSS")&lt;/script&gt;  vào textbox --&gt;
&lt;/form&gt;
&lt;/fieldset&gt;
</code></pre>    <!-- Form 2 -->
    <fieldset>
        <legend>Form 2</legend>
        <form action="lab5.1_nc.php" method="post">
            Nhập x1: <input type="text" name="x[]" value="1"><br>
            Nhập x2: <input type="text" name="x[]" value="2"><br>
            Nhập y: <input type="text" name="y" value="3"><br>
            <input type="submit" value="Submit">
        </form>
    </fieldset>

    <!-- Form 3 -->
    <fieldset>
        <legend>Form 3</legend>
        <form action="lab5.1_nc.php" method="post">
            Nhập tên: <input type="text" name="ten" value=""><br>
            Giới tính:
            <input type="radio" name="gt" value="1" >Nam
            <input type="radio" name="gt" value="0" >Nữ<br>
            Sở thích:
            <input type="checkbox" name="st[]" value="tt" >Thể thao
            <input type="checkbox" name="st[]" value="dl" >Du lịch
            <input type="checkbox" name="st[]" value="game" >Game<br>
            <input type="submit" name="submit" value="Submit">
        </form>
    </fieldset>
    

</body>

</html>