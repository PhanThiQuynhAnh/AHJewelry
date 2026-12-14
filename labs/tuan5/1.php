<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>4.1-Nhận dữ liệu thông qua URL</title>
</head>

<body>
    <pre>$arr = array();
$r = array(&quot;id&quot; =&gt; 1, &quot;name&quot; =&gt; &quot;Product1&quot;);
$arr[] = $r;
$r = array(&quot;id&quot; =&gt; 2, &quot;name&quot; =&gt; &quot;Product2&quot;);
$arr[] = $r;
$r = array(&quot;id&quot; =&gt; 3, &quot;name&quot; =&gt; &quot;Product3&quot;);
$arr[] = $r;
$r = array(&quot;id&quot; =&gt; 4, &quot;name&quot; =&gt; &quot;Product4&quot;);
$arr[] = $r;</pre><pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php
</span><span style="color: #FF8000">//Cách định dạng xuất 1
</span><span style="color: #007700">foreach(</span><span style="color: #0000BB">$arr </span><span style="color: #007700">as </span><span style="color: #0000BB">$r</span><span style="color: #007700">) {
    </span><span style="color: #0000BB">?&gt;
</span>    &lt;a href ="2.php?id=<span style="color: #0000BB">&lt;?php </span><span style="color: #007700">echo </span><span style="color: #0000BB">$r</span><span style="color: #007700">[</span><span style="color: #DD0000">"id"</span><span style="color: #007700">] </span><span style="color: #0000BB">?&gt;</span>"&gt;
    <span style="color: #0000BB">&lt;?php </span><span style="color: #007700">echo </span><span style="color: #0000BB">$r</span><span style="color: #007700">[</span><span style="color: #DD0000">"name"</span><span style="color: #007700">] </span><span style="color: #0000BB">?&gt;</span>&lt;/a&gt;    
    &lt;br /&gt;
    <span style="color: #0000BB">&lt;?php
</span><span style="color: #007700">}
</span><span style="color: #0000BB">?&gt;
</span></code></pre>        <a href="2.php?id=1">
            Product1</a>
        <br />
            <a href="2.php?id=2">
            Product2</a>
        <br />
            <a href="2.php?id=3">
            Product3</a>
        <br />
            <a href="2.php?id=4">
            Product4</a>
        <br />
        <hr>
    <pre><code style="color: #000000">
<span style="color: #0000BB">&lt;?php
 </span><span style="color: #007700">...
</span><span style="color: #FF8000">//Cách định dạng xuất 2
</span><span style="color: #007700">foreach (</span><span style="color: #0000BB">$arr </span><span style="color: #007700">as </span><span style="color: #0000BB">$item</span><span style="color: #007700">) {
    echo </span><span style="color: #DD0000">'&lt;a href="2.php?id=' </span><span style="color: #007700">. </span><span style="color: #0000BB">$item</span><span style="color: #007700">[</span><span style="color: #DD0000">'id'</span><span style="color: #007700">] . </span><span style="color: #DD0000">'"&gt;' </span><span style="color: #007700">. </span><span style="color: #0000BB">$item</span><span style="color: #007700">[</span><span style="color: #DD0000">'name'</span><span style="color: #007700">] . </span><span style="color: #DD0000">'&lt;/a&gt;&lt;br&gt;'</span><span style="color: #007700">;
}
</span><span style="color: #0000BB">?&gt;
</span></code></pre><a href="2.php?id=1">Product1</a><br><a href="2.php?id=2">Product2</a><br><a href="2.php?id=3">Product3</a><br><a href="2.php?id=4">Product4</a><br>