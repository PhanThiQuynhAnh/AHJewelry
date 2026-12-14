
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type"
      content="text/html; charset=utf-8" />
<title>Lab 3_5</title>

<style>
    #banco {
        border: solid;
        padding: 15px;
        background: #E8E8E8;
        width: max-content;
    }

    #banco .cellBlack {
        width: 50px;
        height: 50px;
        background: black;
        color: white;
        float: left;
        text-align: center;
        line-height: 50px;
    }

    #banco .cellWhite {
        width: 50px;
        height: 50px;
        background: white;
        color: black;
        float: left;
        text-align: center;
        line-height: 50px;
    }

    .clear {
        clear: both;
    }
</style>
</head>

<body>
<?php
include("function.php");

// Gọi các hàm đã định nghĩa
echo BCC(6, "red", "lightblue", "lightyellow");

echo "<br /><br />";

echo BanCo();
?>
</body>
</html>