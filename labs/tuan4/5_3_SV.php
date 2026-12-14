<pre><code style="color: #000000"><span style="color: #0000BB">&lt;?php
$questions </span><span style="color: #007700">= [
    [
        </span><span style="color: #DD0000">'id' </span><span style="color: #007700">=&gt; </span><span style="color: #0000BB">1</span><span style="color: #007700">,
        </span><span style="color: #DD0000">'question_text' </span><span style="color: #007700">=&gt; </span><span style="color: #DD0000">'Ngôn ngữ lập trình PHP được phát triển lần đầu tiên bởi ai?'</span><span style="color: #007700">,
        </span><span style="color: #DD0000">'options' </span><span style="color: #007700">=&gt; [
            </span><span style="color: #DD0000">'a' </span><span style="color: #007700">=&gt; </span><span style="color: #DD0000">'Bill Gates'</span><span style="color: #007700">,
            </span><span style="color: #DD0000">'b' </span><span style="color: #007700">=&gt; </span><span style="color: #DD0000">'Rasmus Lerdorf'</span><span style="color: #007700">,
            </span><span style="color: #DD0000">'c' </span><span style="color: #007700">=&gt; </span><span style="color: #DD0000">'Mark Zuckerberg'</span><span style="color: #007700">,
            </span><span style="color: #DD0000">'d' </span><span style="color: #007700">=&gt; </span><span style="color: #DD0000">'Larry Page'
        </span><span style="color: #007700">],
        </span><span style="color: #DD0000">'correct_answer' </span><span style="color: #007700">=&gt; </span><span style="color: #DD0000">'b'
    </span><span style="color: #007700">],
    ...
</span><span style="color: #0000BB">?&gt;</span></code></pre>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Bài Kiểm Tra Ngẫu Nhiên</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .question-box {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .question-text {
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .option-label {
            display: block;
            margin-bottom: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h2>📝 Bài Kiểm Tra Trắc Nghiệm Ngẫu Nhiên (3 Câu)</h2>

    <form action="" method="POST">

                    <div class="question-box">
                <div class="question-text">
                    1. Trong PHP, hàm nào dùng để kiểm tra xem một biến có phải là một mảng hay không?                </div>

                                    <label class="option-label">
                        <input type="radio"
                            name="q_2"
                            value="a"
                            required>
                        A) is_object()                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_2"
                            value="b"
                            required>
                        B) is_string()                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_2"
                            value="c"
                            required>
                        C) is_array()                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_2"
                            value="d"
                            required>
                        D) is_int()                    </label>
                
            </div>
                    <div class="question-box">
                <div class="question-text">
                    2. Biến (variable) trong PHP phải bắt đầu bằng ký hiệu nào?                </div>

                                    <label class="option-label">
                        <input type="radio"
                            name="q_4"
                            value="a"
                            required>
                        A) @                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_4"
                            value="b"
                            required>
                        B) #                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_4"
                            value="c"
                            required>
                        C) $                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_4"
                            value="d"
                            required>
                        D) %                    </label>
                
            </div>
                    <div class="question-box">
                <div class="question-text">
                    3. Câu lệnh nào dùng để kết thúc việc thực thi script hiện tại trong PHP?                </div>

                                    <label class="option-label">
                        <input type="radio"
                            name="q_7"
                            value="a"
                            required>
                        A) stop                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_7"
                            value="b"
                            required>
                        B) return                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_7"
                            value="c"
                            required>
                        C) break                    </label>
                                    <label class="option-label">
                        <input type="radio"
                            name="q_7"
                            value="d"
                            required>
                        D) die                    </label>
                
            </div>
        
        <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Nộp Bài
        </button>

    </form>
</body>

</html>