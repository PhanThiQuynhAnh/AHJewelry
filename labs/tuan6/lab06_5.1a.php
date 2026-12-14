✔️ Tải trang thành công. https://stu.edu.vn/ <br>tel:0842838505520<br>#<br>#<br>#<br>javascript:void(0);<br>/<br>/<br>https://stu.edu.vn/gioi-thieu-ve-stu.html<br>https://stu.edu.vn/gioi-thieu-ve-stu.html<br>https://stu.edu.vn/co-cau-to-chuc.html<br>https://stu.edu.vn/ba-cong-khai.html<br>https://stu.edu.vn/thong-tin-tuyen-sinh.html<br>https://stu.edu.vn/tuyen-sinh.html<br>http://tuyensinh.stu.edu.vn/<br>https://stu.edu.vn/tin-tuc.html<br>https://stu.edu.vn/phong-ban.html<br>https://stu.edu.vn/phong-ban/phong-dao-tao<br>https://stu.edu.vn/phong-ban/phong-ke-hoach-tai-chinh<br>https://stu.edu.vn/phong-ban/phong-hanh-chinh-nhan-su-phap-che<br>https://stu.edu.vn/phong-ban/phong-qlkh-sdh<br>https://stu.edu.vn/phong-ban/phong-cong-tac-sinh-vien<br>https://stu.edu.vn/phong-ban/phong-quan-ly-tai-san-btcsvc<br>https://stu.edu.vn/phong-ban/ban-thanh-tra<br>https://stu.edu.vn/phong-ban/ban-dam-bao-chat-luong-giao-duc<br>https://stu.edu.vn/khoa-trung-tam.html<br>https://stu.edu.vn/khoa/khoa-cong-nghe-thong-tin<br>https://stu.edu.vn/khoa/khoa-xay-dung<br>https://stu.edu.vn/khoa/khoa-cong-nghe-thuc-pham<br>https://stu.edu.vn/khoa/khoa-dien-dien-tu<br>https://stu.edu.vn/khoa/khoa-co-khi<br>
<hr>
<div style='background: lightgrey'>
    <pre>
        <code style="color: #000000">
            <span style="color: #0000BB">&lt;?php
    $url </span>
            <span style="color: #007700">= </span>
            <span style="color: #DD0000">'https://stu.edu.vn/'</span>
            <span style="color: #007700">; </span>
            <span style="color: #FF8000">// URL của trang web cần lấy links

    </span>
            <span style="color: #0000BB">$html </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">file_get_contents</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #007700">); </span>
            <span style="color: #FF8000">// Lấy nội dung trang web

    // Kiểm tra kết quả tải
    </span>
            <span style="color: #007700">if (</span>
            <span style="color: #0000BB">$html </span>
            <span style="color: #007700">=== </span>
            <span style="color: #0000BB">false</span>
            <span style="color: #007700">) {
        echo </span>
            <span style="color: #DD0000">"👉 Không tải được trang . </span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #DD0000"> &lt;br &gt;"</span>
            <span style="color: #007700">;
    } else {
        echo </span>
            <span style="color: #DD0000">"✔️ Tải trang thành công. </span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #DD0000"> &lt;br &gt;"</span>
            <span style="color: #007700">;
    }

    </span>
            <span style="color: #FF8000">// Tạo đối tượng DOMDocument
    </span>
            <span style="color: #0000BB">$doc </span>
            <span style="color: #007700">= new </span>
            <span style="color: #0000BB">DOMDocument</span>
            <span style="color: #007700">();
    </span>
            <span style="color: #0000BB">libxml_use_internal_errors</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">true</span>
            <span style="color: #007700">);  </span>
            <span style="color: #FF8000">// Để xử lý các lỗi HTML không hợp lệ
    </span>
            <span style="color: #0000BB">$doc</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">loadHTML</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$html</span>
            <span style="color: #007700">); </span>
            <span style="color: #FF8000">// Tải nội dung vào đối tượng DOM

    // Tìm tất cả các thẻ &lt;a &gt;
    </span>
            <span style="color: #0000BB">$links </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">$doc</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">getElementsByTagName</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'a'</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #0000BB">$count </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">0</span>
            <span style="color: #007700">; </span>
            <span style="color: #FF8000">// Khởi tạo biến đếm
    </span>
            <span style="color: #0000BB">$maxLinks </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">30</span>
            <span style="color: #007700">;  </span>
            <span style="color: #FF8000">// Giới hạn số lượng liên kết là 30

    // Duyệt qua các link và in ra
    </span>
            <span style="color: #007700">foreach (</span>
            <span style="color: #0000BB">$links </span>
            <span style="color: #007700">as </span>
            <span style="color: #0000BB">$link</span>
            <span style="color: #007700">) {
        if (</span>
            <span style="color: #0000BB">$link </span>
            <span style="color: #007700">instanceof </span>
            <span style="color: #0000BB">DOMElement</span>
            <span style="color: #007700">) { </span>
            <span style="color: #FF8000">//Kiểm tra kiểu của $link là DOMElement =&gt; Ko kiểm cũng chả sao!
            </span>
            <span style="color: #007700">echo </span>
            <span style="color: #0000BB">$link</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">getAttribute</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'href'</span>
            <span style="color: #007700">) . </span>
            <span style="color: #DD0000">" &lt;br &gt;"</span>
            <span style="color: #007700">;
        }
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
