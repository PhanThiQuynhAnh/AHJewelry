Hình ảnh hợp lệ: logo-3png-1752569761698.png
<br>Hình ảnh không hợp lệ: dti-logo.1-0-1.bcb3ae7a10b2d69d8762.svg
<br>Hình ảnh không hợp lệ: noivu-xahoi-logo.1-0-1.a4f3595fd7126fe8f384.svg
<br>Hình ảnh hợp lệ: videodt3601-1787928329058.png
<br>Hình ảnh hợp lệ: viettel23-1796711377188.jpg
<br>Hình ảnh hợp lệ: hinhbaohanh-edited-1796718421031.jpg
<br>Hình ảnh hợp lệ: vietjet-2-cropped-1796712853528.jpg
<br>Hình ảnh hợp lệ: bitcoincrash-cropped-1796717789197.jpg
<br>Hình ảnh hợp lệ: 2-edited-cropped-1796696257894.jpg
<br>Hình ảnh hợp lệ: parabol-myha1-1796712337931.jpg
<br>Hình ảnh hợp lệ: ed0ada52-4a6b-4cbc-8d37-fe68f22e7dda-cropped-1758326951205.jpg
<br>Hình ảnh hợp lệ: u17vn1-cropped-1796655106074.jpg
<br>Hình ảnh không hợp lệ: svg+xml;charset=utf-8,%3Csvg xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg' viewBox%3D'0 0 234 156'%3E%3Crect x='0' y='0' width='100%' height='100%' style='fill:rgb(241, 245, 249)' %2F%3E%3C%2Fsvg%3E
<br>Hình ảnh không hợp lệ: svg+xml;charset=utf-8,%3Csvg xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg' viewBox%3D'0 0 112 22'%3E%3Crect x='0' y='0' width='100%' height='100%' style='fill:rgb(241, 245, 249)' %2F%3E%3C%2Fsvg%3E
<br>Hình ảnh không hợp lệ: svg+xml;charset=utf-8,%3Csvg xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg' viewBox%3D'0 0 168 235'%3E%3Crect x='0' y='0' width='100%' height='100%' style='fill:rgb(241, 245, 249)' %2F%3E%3C%2Fsvg%3E
<br>Hình ảnh không hợp lệ: svg+xml;charset=utf-8,%3Csvg xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg' viewBox%3D'0 0 168 235'%3E%3Crect x='0' y='0' width='100%' height='100%' style='fill:rgb(241, 245, 249)' %2F%3E%3C%2Fsvg%3E
<br>Hình ảnh hợp lệ: ong-nguyen-dinh-dinha-nui1-1796712881120.jpg
<br>Hình ảnh hợp lệ: videodownload17967173092061796720898244-cropped-1796720949789.jpg
<br>Hình ảnh không hợp lệ: svg+xml;charset=utf-8,%3Csvg xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg' viewBox%3D'0 0 120 80'%3E%3Crect x='0' y='0' width='100%' height='100%' style='fill:rgb(241, 245, 249)' %2F%3E%3C%2Fsvg%3E
<br>Hình ảnh không hợp lệ: svg+xml;charset=utf-8,%3Csvg xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg' viewBox%3D'0 0 120 80'%3E%3Crect x='0' y='0' width='100%' height='100%' style='fill:rgb(241, 245, 249)' %2F%3E%3C%2Fsvg%3E
<br>
<hr>
<div style='background: lightgrey'>
    <pre>
        <code style="color: #000000">
            <span style="color: #0000BB">&lt;?php
</span>
            <span style="color: #FF8000">// Lấy toàn bộ nội dung HTML từ trang báo điện tử Dân trí
</span>
            <span style="color: #0000BB">$url </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">file_get_contents</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'https://dantri.com.vn/'</span>
            <span style="color: #007700">);

</span>
            <span style="color: #FF8000">// Khởi tạo đối tượng DOM để phân tích HTML
</span>
            <span style="color: #0000BB">$doc </span>
            <span style="color: #007700">= new </span>
            <span style="color: #0000BB">DOMDocument</span>
            <span style="color: #007700">(); </span>
            <span style="color: #FF8000">// Tạo đối tượng DOM

// Bỏ qua các lỗi cú pháp HTML khi load (tránh cảnh báo)
</span>
            <span style="color: #0000BB">libxml_use_internal_errors</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">true</span>
            <span style="color: #007700">);

</span>
            <span style="color: #FF8000">// Nạp nội dung HTML vừa lấy vào đối tượng DOM
</span>
            <span style="color: #0000BB">$doc</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">loadHTML</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$url</span>
            <span style="color: #007700">);

</span>
            <span style="color: #FF8000">// Lấy tất cả các thẻ &lt;img &gt; trong tài liệu HTML
</span>
            <span style="color: #0000BB">$images </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">$doc</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">getElementsByTagName</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'img'</span>
            <span style="color: #007700">);

</span>
            <span style="color: #FF8000">// Biểu thức chính quy kiểm tra file hình ảnh hợp lệ
</span>
            <span style="color: #0000BB">$file_pattern </span>
            <span style="color: #007700">= </span>
            <span style="color: #DD0000">'/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|gif)$/'</span>
            <span style="color: #007700">;

</span>
            <span style="color: #FF8000">// Duyệt qua từng thẻ &lt;img &gt; để kiểm tra tên file ảnh
</span>
            <span style="color: #0000BB">$count </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">0</span>
            <span style="color: #007700">;
</span>
            <span style="color: #0000BB">$maxCount </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">20</span>
            <span style="color: #007700">;
foreach (</span>
            <span style="color: #0000BB">$images </span>
            <span style="color: #007700">as </span>
            <span style="color: #0000BB">$image</span>
            <span style="color: #007700">) {
    </span>
            <span style="color: #0000BB">$count</span>
            <span style="color: #007700">++;
    </span>
            <span style="color: #FF8000">/** @var DOMElement $image */       // Khai báo kiểu dữ liệu cho biến $image (PHPDoc)
    
    // Lấy đường dẫn (src) của ảnh
    </span>
            <span style="color: #0000BB">$src </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">$image</span>
            <span style="color: #007700">-&gt;</span>
            <span style="color: #0000BB">getAttribute</span>
            <span style="color: #007700">(</span>
            <span style="color: #DD0000">'src'</span>
            <span style="color: #007700">);
    
    </span>
            <span style="color: #FF8000">// Lấy tên file từ đường dẫn ảnh
    </span>
            <span style="color: #0000BB">$file_name </span>
            <span style="color: #007700">= </span>
            <span style="color: #0000BB">basename</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$src</span>
            <span style="color: #007700">); </span>
            <span style="color: #FF8000">// basename() trả về phần tên file
    
    // Kiểm tra tên file có khớp với biểu thức chính quy không
    </span>
            <span style="color: #007700">if (</span>
            <span style="color: #0000BB">preg_match</span>
            <span style="color: #007700">(</span>
            <span style="color: #0000BB">$file_pattern</span>
            <span style="color: #007700">, </span>
            <span style="color: #0000BB">$file_name</span>
            <span style="color: #007700">)) {
        </span>
            <span style="color: #FF8000">// Hợp lệ thì in ra thông báo
        </span>
            <span style="color: #007700">echo </span>
            <span style="color: #DD0000">"Hình ảnh hợp lệ: </span>
            <span style="color: #0000BB">$file_name</span>
            <span style="color: #DD0000">\n"</span>
            <span style="color: #007700">. </span>
            <span style="color: #DD0000">" &lt;br &gt;"</span>
            <span style="color: #007700">;
    } else {
        </span>
            <span style="color: #FF8000">// Không hợp lệ cũng in thông báo
        </span>
            <span style="color: #007700">echo </span>
            <span style="color: #DD0000">"Hình ảnh không hợp lệ: </span>
            <span style="color: #0000BB">$file_name</span>
            <span style="color: #DD0000">\n"</span>
            <span style="color: #007700">. </span>
            <span style="color: #DD0000">" &lt;br &gt;"</span>
            <span style="color: #007700">;
    }
    if(</span>
            <span style="color: #0000BB">$count</span>
            <span style="color: #007700">&gt;=</span>
            <span style="color: #0000BB">$maxCount</span>
            <span style="color: #007700">){
        break;
    }
}
</span>
            <span style="color: #0000BB">?&gt;</span>
        </code>
    </pre>
</div>
