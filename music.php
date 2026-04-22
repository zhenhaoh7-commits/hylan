<?php
$dataFile = 'data.json';

// --- 邏輯 A：讀取現有的音樂資料 ---
$music_pool = [];
if (file_exists($dataFile)) {
    $json_content = file_get_contents($dataFile);
    $music_pool = json_decode($json_content, true) ?: [];
}

// --- 邏輯 B：處理「分享音樂」的提交 ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'share') {
    $new_name = trim($_POST["new_song_name"]);
    $new_link = trim($_POST["new_song_url"]);
    
    if ($new_name != "" && $new_link != "") {
        // 加入陣列
        $music_pool[$new_name] = $new_link;
        // 存回 JSON 檔案
        file_put_contents($dataFile, json_encode($music_pool, JSON_UNESCAPED_UNICODE));
        // 重新導向避免重複提交
        header("Location: music.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>音樂交換站</title>
    <style>
        body { font-family: "Microsoft JhengHei", sans-serif; background-color: #f4f4f9; text-align: center; padding: 50px; }
        .container { background: white; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 450px; }
        section { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
        input { padding: 10px; width: 80%; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-search { background-color: #28a745; }
        .btn-share { background-color: #007bff; }
        .result-box { margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🎵 音樂交換站</h1>

    <section>
        <h3>📤 我要分享音樂</h3>
        <form method="POST">
            <input type="hidden" name="action" value="share">
            <input type="text" name="new_song_name" placeholder="歌曲名稱" required><br>
            <input type="text" name="new_song_url" placeholder="YouTube 連結 (或其他網址)" required><br>
            <button type="submit" class="btn-share">送出分享</button>
        </form>
    </section>

    <section>
        <h3>🔍 搜尋音樂</h3>
        <form method="POST">
            <input type="hidden" name="action" value="search">
            <input type="text" name="song_name" placeholder="輸入你想找的歌名" required><br>
            <button type="submit" class="btn-search">開始搜尋</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'search') {
            $search_name = trim($_POST["song_name"]);
            echo "<div class='result-box'>";
            if (array_key_exists($search_name, $music_pool)) {
                $link = $music_pool[$search_name];
                echo "✅ 找到連結：<a href='$link' target='_blank'>點我聽歌</a>";
            } else {
                echo "❌ 尚未有人分享這首歌。";
            }
            echo "</div>";
        }
        ?>
    </section>
</div>

</body>
</html>