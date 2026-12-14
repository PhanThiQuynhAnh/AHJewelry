<!DOCTYPE html>
<html>

<head>
	<title>5.1 showArray</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="container mt-3">
	<h4>Nhập Key và Value vào Mảng</h4>
	<h6><em>Có sử dụng Bootstrap định dạng form và table</em></h6>
	<form method="post" action="" class="w-auto">
		<span class="input-group">
			<label class="input-group-text" for="key">Key:</label>
			<input class="form-control w-auto" type="text" id="key" size="5" name="key" required>
			<label class="input-group-text" for="value">Value:</label>
			<input class="form-control w-auto" type="text" id="value"  size="5" name="value" required>
			<span><input class="btn btn-primary mx-2" type="submit" name="submit" value="Thêm"></span><br>
		</span>
	</form>
	<!-- Tạo form riêng để Hủy không yêu cầu nhập liệu -->
	<form action="" method="post" class="mt-3 mb-3">
		<input class="btn btn-danger" type="submit" name="reset" value="Hủy"><br>
	</form>
	
	<table class='table table-striped table-bordered table-hover' border=1>
					<tr class='table-dark'>
						<th>Index</th>
						<th colspan='2'>Value</th>
					</tr></table></body>

</html>