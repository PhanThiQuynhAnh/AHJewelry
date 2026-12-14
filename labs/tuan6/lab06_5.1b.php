✔️ Tải thành công trang https://dantri.com.vn/. <br>Emails:
<pre>array(6) {
  [0]=>
  string(22) "quangcao@dantri.com.vn"
  [1]=>
  string(18) "info@dantri.com.vn"
  [2]=>
  string(18) "info@dantri.com.vn"
  [3]=>
  string(22) "quangcao@dantri.com.vn"
  [4]=>
  string(22) "quangcao@dantri.com.vn"
  [5]=>
  string(18) "info@dantri.com.vn"
}
</pre>
Phones:
 <br>1: 17701088647<br>2: 17701088647<br>3: 17701088647<br>4: 16403569077591<br>5: 34503331890636<br>6: 0000001<br>7: 0000001<br>8: 0000001<br>9: 0000001<br>10: 0605058<br>11: 0605058<br>12: 2222221<br>13: 2222221<br>14: 22222299<br>15: 22222299<br>16: 38383880<br>17: 38383880<br>18: 2920300<br>19: 2920300<br>20: 2920300<br>
<hr>
<div style='background: lightgrey'>
    <pre>
        <code style="color: #000000">
            <span style="color: #0000BB">&lt;?php
    $url </span>
            <span style="color: #007700">= </span>
            <span style="color: #DD0000">'https://dantri.com.vn/'</span>
            <span style="color: #007700">;
    </span>
            <span style="color: #FF8000">// $url = 'http://vietnamnet.vn/';
    </span>
            <span style="color: #0000BB">$html </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">file_get_contents</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #FF8000">// Kiểm tra kết quả
    </span>
            <span style="color: #007700">if (</span>
            <span style="color: #0000BB">$html </span>
            <span style="color: #007700">=== </span>
            <span style="color: #0000BB">false</span>
            <span style="color: #007700">) {
        echo </span>
            <span style="color: #DD0000">"Không thể tải nội dung trang. </span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #DD0000"> &lt;br &gt;"</span>
            <span style="color: #007700">;
    } else {
        echo </span>
            <span style="color: #DD0000">"✔️ Tải thành công trang </span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #DD0000">. &lt;br &gt;"</span>
            <span style="color: #007700">;
    }

    </span>
            <span style="color: #0000BB">$email_pattern </span>
            <span style="color: #007700">= </span>
            <span style="color: #DD0000">'/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}/'</span>
            <span style="color: #007700">; </span>
            <span style="color: #FF8000">// Biểu thức chính quy cho email

    </span>
            <span style="color: #0000BB">$phone_pattern </span>
            <span style="color: #007700">= </span>
            <span style="color: #DD0000">'/(\+?[0-9]{1,4}[ -]?)?(\(?\d{3}\)?[ -]?)?\d{3}[ -]?\d{4}/'</span>
            <span style="color: #007700">; </span>
            <span style="color: #FF8000">// Biểu thức chính quy cho số điện thoại

    // Tìm email trong trang web
    </span>
            <span style="color: #0000BB">preg_match_all</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$email_pattern</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">$html</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">$emails</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #FF8000">// Tìm số điện thoại trong trang web
    </span>
            <span style="color: #0000BB">preg_match_all</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$phone_pattern</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">$html</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">$phones</span>
            <span style="color: #007700">);

    echo </span>
            <span style="color: #DD0000">"Emails:\n"</span>
            <span style="color: #007700">;
    echo </span>
            <span style="color: #DD0000">" &lt;pre &gt;"</span>
            <span style="color: #007700">;
    </span>
            <span style="color: #0000BB">var_dump</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$emails</span>
            <span style="color: #007700">[</span>
            <span style="color: #0000BB">0</span>
            <span style="color: #007700">]);
    echo </span>
            <span style="color: #DD0000">" &lt;/pre &gt;"</span>
            <span style="color: #007700">;

    </span>
            <span style="color: #FF8000">// Khởi tạo biến đếm
    </span>
            <span style="color: #0000BB">$count </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">0</span>
            <span style="color: #007700">;
    </span>
            <span style="color: #0000BB">$maxLinks </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">20</span>
            <span style="color: #007700">;  </span>
            <span style="color: #FF8000">// Giới hạn số lượng liên kết là 20

    </span>
            <span style="color: #007700">echo </span>
            <span style="color: #DD0000">"\nPhones:\n &lt;br &gt;"</span>
            <span style="color: #007700">;

    </span>
            <span style="color: #FF8000">// Duyệt qua các link và in ra
    </span>
            <span style="color: #007700">foreach (</span>
            <span style="color: #0000BB">$phones</span>
            <span style="color: #007700">[</span>
            <span style="color: #0000BB">0</span>
            <span style="color: #007700">] as </span>
            <span style="color: #0000BB">$phone</span>
            <span style="color: #007700">) {
        echo </span>
            <span style="color: #0000BB">$count </span>
            <span style="color: #007700">+ </span>
            <span style="color: #0000BB">1 </span>
            <span style="color: #007700">. </span>
            <span style="color: #DD0000">': ' </span>
            <span style="color: #007700">. </span>
            <span style="color: #0000BB">$phone </span>
            <span style="color: #007700">. </span>
            <span style="color: #DD0000">" &lt;br &gt;"</span>
            <span style="color: #007700">;
        </span>
            <span style="color: #0000BB">$count</span>
            <span style="color: #007700">++;
        if (</span>
            <span style="color: #0000BB">$count </span>
            <span style="color: #007700">&gt;= </span>
            <span style="color: #0000BB">$maxLinks</span>
            <span style="color: #007700">) {
            break;
        }
    }
</span>
            <span style="color: #0000BB">?&gt;</span>
        </code>
    </pre>
</div>
