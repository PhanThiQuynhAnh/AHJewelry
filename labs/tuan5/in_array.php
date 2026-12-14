<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>in_array</title>
</head>

<body>
<pre>&lt;?php
	if(isset($_GET[&#039;ext&#039;]) &amp;&amp; $_GET[&#039;ext&#039;] !== NULL){
		$ext = trim($_GET[&#039;ext&#039;]);
		$arr = array(&quot;png&quot;, &quot;jpg&quot;, &quot;bmp&quot;, &quot;gif&quot;);
		
		if (in_array($ext, $arr))
		echo &quot;$ext: Đây là phần mở rộng của file hình&quot;;
	else
	echo &quot;Không phải phần mở rộng hình hoặc chưa nhập!&quot;;
	}
?&gt;</pre><hr>
<form action="" method="get">
	<label for="">Nhập phần mở rộng file (jpg, png, bmp, gif):</label><br>
	<input type="text" name="ext" id="" value="">
	<input type="submit" value="Kiểm tra">
</form>

</body>
</html>