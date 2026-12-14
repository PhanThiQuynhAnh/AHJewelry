<!DOCTYPE html>
<html>

<head>
	<title>5.2 IN mảng 2 chiều</title>
</head>

<body>
	<hr><table border = 1 cellspacing=0 cellpadding=3>
					<tr>
						<th>STT</th>
						<th>Mã Sản Phẩm</th>
						<th>Tên Sản Phẩm</th>
					</tr>	<tr>
						<td>1</td>
						<td>sp1</td>
						<td>Sản phẩm 1 </td>	
					</tr>	<tr>
						<td>2</td>
						<td>sp2</td>
						<td>Sản phẩm 2 </td>	
					</tr>	<tr>
						<td>3</td>
						<td>sp3</td>
						<td>Sản phẩm 3 </td>	
					</tr></table><pre>Array
(
    [0] => Array
        (
            [id] => sp1
            [name] => Sản phẩm 1 
        )

    [1] => Array
        (
            [id] => sp2
            [name] => Sản phẩm 2 
        )

    [2] => Array
        (
            [id] => sp3
            [name] => Sản phẩm 3 
        )

)
</pre><pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php
</span><span style="color: #007700">function </span><span style="color: #0000BB">showArray</span><span style="color: #007700">(</span><span style="color: #0000BB">$array</span><span style="color: #007700">)
{

    echo </span><span style="color: #DD0000">"&lt;table border = 1 cellspacing=0 cellpadding=3&gt;
                &lt;tr&gt;
                    &lt;th&gt;STT&lt;/th&gt;
                    &lt;th&gt;Mã Sản Phẩm&lt;/th&gt;
                    &lt;th&gt;Tên Sản Phẩm&lt;/th&gt;
                &lt;/tr&gt;"</span><span style="color: #007700">;

    for (</span><span style="color: #0000BB">$i </span><span style="color: #007700">= </span><span style="color: #0000BB">0</span><span style="color: #007700">; </span><span style="color: #0000BB">$i </span><span style="color: #007700">&lt; </span><span style="color: #0000BB">count</span><span style="color: #007700">(</span><span style="color: #0000BB">$array</span><span style="color: #007700">); </span><span style="color: #0000BB">$i</span><span style="color: #007700">++) {
        echo </span><span style="color: #DD0000">"&lt;tr&gt;
                    &lt;td&gt;" </span><span style="color: #007700">. (</span><span style="color: #0000BB">$i </span><span style="color: #007700">+ </span><span style="color: #0000BB">1</span><span style="color: #007700">) . </span><span style="color: #DD0000">"&lt;/td&gt;
                    &lt;td&gt;" </span><span style="color: #007700">. </span><span style="color: #0000BB">$array</span><span style="color: #007700">[</span><span style="color: #0000BB">$i</span><span style="color: #007700">][</span><span style="color: #DD0000">'id'</span><span style="color: #007700">] . </span><span style="color: #DD0000">"&lt;/td&gt;
                    &lt;td&gt;" </span><span style="color: #007700">. </span><span style="color: #0000BB">$array</span><span style="color: #007700">[</span><span style="color: #0000BB">$i</span><span style="color: #007700">][</span><span style="color: #DD0000">'name'</span><span style="color: #007700">] . </span><span style="color: #DD0000">"&lt;/td&gt;    
                &lt;/tr&gt;"</span><span style="color: #007700">;
    }
    echo </span><span style="color: #DD0000">"&lt;/table&gt;"</span><span style="color: #007700">;
}
</span><span style="color: #0000BB">?&gt;</span></code></pre></body>

</html>