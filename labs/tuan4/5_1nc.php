<!DOCTYPE html>
<html>

<head>
	<title>5.1 showArray</title>
</head>

<body>
	<hr><table border=1 width='30%' cellspacing=0>
				<tr><th>Index</th> <th>Value</th></tr><tr align=center><td>0</td><td>779</td></tr><tr align=center><td>1</td><td>118</td></tr><tr align=center><td>2</td><td>925</td></tr><tr align=center><td>3</td><td>963</td></tr><tr align=center><td>4</td><td>806</td></tr><tr align=center><td>5</td><td>568</td></tr><tr align=center><td>6</td><td>596</td></tr><tr align=center><td>7</td><td>477</td></tr><tr align=center><td>8</td><td>954</td></tr><tr align=center><td>9</td><td>687</td></tr></table><pre>Array
(
    [0] => 779
    [1] => 118
    [2] => 925
    [3] => 963
    [4] => 806
    [5] => 568
    [6] => 596
    [7] => 477
    [8] => 954
    [9] => 687
)
</pre><pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php
</span><span style="color: #007700">function </span><span style="color: #0000BB">showArray</span><span style="color: #007700">(</span><span style="color: #0000BB">$arr</span><span style="color: #007700">)
    {
        echo </span><span style="color: #DD0000">"&lt;table border=1 cellspacing=0&gt;
                &lt;tr&gt;&lt;th&gt;Index&lt;/th&gt; &lt;th&gt;Value&lt;/th&gt;&lt;/tr&gt;"</span><span style="color: #007700">;
        foreach (</span><span style="color: #0000BB">$arr </span><span style="color: #007700">as </span><span style="color: #0000BB">$key </span><span style="color: #007700">=&gt; </span><span style="color: #0000BB">$value</span><span style="color: #007700">) {
            echo </span><span style="color: #DD0000">"&lt;tr align=center&gt;&lt;td&gt;" </span><span style="color: #007700">. </span><span style="color: #0000BB">$key </span><span style="color: #007700">. </span><span style="color: #DD0000">"&lt;/td&gt;&lt;td&gt;" </span><span style="color: #007700">. </span><span style="color: #0000BB">$value </span><span style="color: #007700">. </span><span style="color: #DD0000">"&lt;/td&gt;&lt;/tr&gt;"</span><span style="color: #007700">;
        }
        echo </span><span style="color: #DD0000">"&lt;/table&gt;"</span><span style="color: #007700">;
    }
</span><span style="color: #0000BB">?&gt;</span></code></pre></body>

</html>