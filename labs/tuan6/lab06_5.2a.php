✔️ Tải thành công trang: https://stu-nghia.info/<br>
<h2>Tiêu đề tin trang Thầy Nghĩa:</h2>
<p>
    <a href='https://stu-nghia.info/hoc-tap/danh-sach-dang-ky-de-tai-ltweb-2022.html' target='_blank'>Danh sách đăng ký đề tài LTWEB T10/2025</a>
</p>
<p>
    <a href='https://stu-nghia.info/tai-nguyen/tl-thuc-hanh-nm-lt-web.html' target='_blank'>TL Thực hành NM Lập trình Web (2024)</a>
</p>
<p>
    <a href='https://stu-nghia.info/hoc-tap/danh-sach-dang-ky-de-tai-nmwud-2024.html' target='_blank'>Danh sách đăng ký đề tài NMW&UD 2025</a>
</p>
<p>
    <a href='https://stu-nghia.info/video-huong-dan/kenh-ho-tro-hoc-lap-trinh-web.html' target='_blank'>Kênh hỗ trợ học Lập trình Web</a>
</p>
<p>
    <a href='https://stu-nghia.info/tai-nguyen/tl-thuc-hanh-nm-web-ud.html' target='_blank'>TL Thực hành NM Web & UD (2020)</a>
</p>
<p>
    <a href='https://stu-nghia.info/video-huong-dan/dinh-dang-co-dieu-kien-conditional-formatting.html' target='_blank'>Định dạng có điều kiện | Conditional Formatting</a>
</p>
<p>
    <a href='https://stu-nghia.info/video-huong-dan/cac-cach-tao-listbox-trong-excel-tu-co-ban-den-nang-cao.html' target='_blank'>Các cách tạo Listbox trong Excel từ cơ bản đến nâng cao</a>
</p>
<p>
    <a href='https://stu-nghia.info/video-huong-dan/thanh-thao-pivot-table-excel.html' target='_blank'>Thành thạo Pivot table excel trong 17 phút</a>
</p>
<p>
    <a href='https://stu-nghia.info/tai-nguyen/tai-lieu-tin-hoc-dai-cuong-2021-html.html' target='_blank'>Tài liệu Tin học đại cương 2021</a>
</p>
<p>
    <a href='https://stu-nghia.info/video-huong-dan/huong-dan-su-dung-visual-studio-code-hieu-qua.html' target='_blank'>Hướng dẫn sử dụng Visual Studio Code hiệu quả</a>
</p>
<p>
    <a href='https://stu-nghia.info/video-huong-dan/ky-thuat-phan-mem.html' target='_blank'>Kỹ thuật phần mềm</a>
</p>
<hr>
<div style='background: lightgrey'>
    <pre>
        <code style="color: #000000">
            <span style="color: #0000BB">&lt;?php
    header</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">"Content-Type: text/html; charset=UTF-8"</span>
            <span style="color: #007700">);
    </span>
            <span style="color: #0000BB">$url </span>
            <span style="color: #007700">= </span>
            <span style="color: #DD0000">'https://stu-nghia.info/'</span>
            <span style="color: #007700">;

    </span>
            <span style="color: #FF8000">// Sử dụng cURL để tải trang
    </span>
            <span style="color: #0000BB">$ch </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">curl_init</span>
            <span style="color: #007700">();
    </span>
            <span style="color: #0000BB">curl_setopt</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$ch</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">CURLOPT_URL</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #007700">);
    </span>
            <span style="color: #0000BB">curl_setopt</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$ch</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">CURLOPT_RETURNTRANSFER</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">true</span>
            <span style="color: #007700">);
    </span>
            <span style="color: #0000BB">curl_setopt</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$ch</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">CURLOPT_USERAGENT</span>
            <span style="color: #007700">, </span>
            <span style="color: #DD0000">"Mozilla/5.0 (Windows NT 10.0; Win64; x64)"</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #0000BB">$html </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">curl_exec</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$ch</span>
            <span style="color: #007700">);
    </span>
            <span style="color: #0000BB">curl_close</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$ch</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #FF8000">// Kiểm tra nếu lấy nội dung thành công
    </span>
            <span style="color: #007700">if (!</span>
            <span style="color: #0000BB">$html</span>
            <span style="color: #007700">) {
        die(</span>
            <span style="color: #DD0000">"Không thể tải trang &lt;em &gt;</span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #DD0000">&lt;/em &gt;"</span>
            <span style="color: #007700">);
    } else {
        echo </span>
            <span style="color: #DD0000">"✔️ Tải thành công trang: </span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #DD0000">&lt;br &gt;"</span>
            <span style="color: #007700">;
    }

    </span>
            <span style="color: #FF8000">// Tạo đối tượng DOMDocument để phân tích HTML
    </span>
            <span style="color: #0000BB">$doc </span>
            <span style="color: #007700">= new </span>
            <span style="color: #0000BB">DOMDocument</span>
            <span style="color: #007700">();
    </span>
            <span style="color: #0000BB">libxml_use_internal_errors</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">true</span>
            <span style="color: #007700">);
    </span>
            <span style="color: #0000BB">$doc</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">loadHTML</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$html</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #FF8000">// Tìm các tiêu đề tin tức
    </span>
            <span style="color: #0000BB">$xpath </span>
            <span style="color: #007700">= new </span>
            <span style="color: #0000BB">DOMXPath</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$doc</span>
            <span style="color: #007700">);

    </span>
            <span style="color: #FF8000">// XPath chính: lấy &lt;a &gt; bên trong &lt;h2 class="uk-h5 uk-margin-small" &gt;
    </span>
            <span style="color: #0000BB">$nodes </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">$xpath</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">query</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'//h2[@class="uk-h5 uk-margin-small"]/a'</span>
            <span style="color: #007700">);

    echo </span>
            <span style="color: #DD0000">" &lt;h2 &gt;Tiêu đề tin trang Thầy Nghĩa:&lt;/h2 &gt;"</span>
            <span style="color: #007700">;
    if (</span>
            <span style="color: #0000BB">$nodes</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">length </span>
            <span style="color: #007700">&gt; </span>
            <span style="color: #0000BB">0</span>
            <span style="color: #007700">) {
        foreach (</span>
            <span style="color: #0000BB">$nodes </span>
            <span style="color: #007700">as </span>
            <span style="color: #0000BB">$node</span>
            <span style="color: #007700">) {
            </span>
            <span style="color: #0000BB">$title </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">trim</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$node</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">nodeValue</span>
            <span style="color: #007700">);
            </span>
            <span style="color: #FF8000">/** @var DOMelement $node  */   // Khai báo kiểu cho biến $node
            </span>
            <span style="color: #0000BB">$link </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">$node</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">getAttribute</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'href'</span>
            <span style="color: #007700">);
            echo </span>
            <span style="color: #DD0000">" &lt;p &gt;&lt;a href='</span>
            <span style="color: #0000BB">$link</span>
            <span style="color: #DD0000">' target='_blank' &gt;</span>
            <span style="color: #0000BB">$title</span>
            <span style="color: #DD0000">&lt;/a &gt;&lt;/p &gt;"</span>
            <span style="color: #007700">;
        }
    } else {
        echo </span>
            <span style="color: #DD0000">" &lt;p &gt;Không tìm thấy tiêu đề nào. Kiểm tra lại XPath hoặc cấu trúc HTML.&lt;/p &gt;"</span>
            <span style="color: #007700">;
    }
</span>
            <span style="color: #0000BB">?&gt;</span>
        </code>
    </pre>
</div>
