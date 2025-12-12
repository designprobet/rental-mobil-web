<?php
$broken_links = [];
$visited = [];

function check_link($url, $base_url, $type = 'anchor') {
    global $visited, $broken_links;

    if (isset($visited[$url])) return;
    $visited[$url] = ['url'=>$url,'type'=>$type];

    // cek status HTTP
    $headers = @get_headers($url);
    if ($headers === false) {
        $status = 'NO RESPONSE';
        $broken_links[] = ['url'=>$url, 'status'=>$status, 'type'=>$type];
        return;
    }

    preg_match('/HTTP\/.* (\d{3})/', $headers[0], $matches);
    $status = $matches[1] ?? 'UNKNOWN';

    if ($status != 200) {
        $broken_links[] = ['url'=>$url, 'status'=>$status, 'type'=>$type];
        return;
    }

    // ambil HTML
    $html = @file_get_contents($url);
    if (!$html) return;

    $tags = [];

    // anchor <a href=""> (multi-line)
    // anchor <a href="">
    preg_match_all('/<a\b[^>]*?\bhref=["\']([^"\']+)["\']/i', $html, $matches);
    foreach ($matches[1] as $link) {
        $tags[] = ['link'=>$link, 'type'=>'anchor'];
    }


    // img <img src="">
    preg_match_all('/<img\s+[^>]*src=["\']([^"\']+)["\']/is', $html, $matches);
    foreach ($matches[1] as $link) $tags[] = ['link'=>$link,'type'=>'image'];

    // script <script src="">
    preg_match_all('/<script\s+[^>]*src=["\']([^"\']+)["\']/is', $html, $matches);
    foreach ($matches[1] as $link) $tags[] = ['link'=>$link,'type'=>'script'];

    // css <link href="">
    preg_match_all('/<link\s+[^>]*href=["\']([^"\']+)["\']/is', $html, $matches);
    foreach ($matches[1] as $link) $tags[] = ['link'=>$link,'type'=>'css'];

    // form <form action="">
    preg_match_all('/<form\s+[^>]*action=["\']([^"\']+)["\']/is', $html, $matches);
    foreach ($matches[1] as $link) $tags[] = ['link'=>$link,'type'=>'form'];

    // tombol / button onclick="location.href='...'"
    preg_match_all('/onclick=["\'](?:location\.href\s*=\s*)?[\'"]([^\'"]+)["\']/is', $html, $matches);
    foreach ($matches[1] as $link) $tags[] = ['link'=>$link,'type'=>'onclick'];

    // data-url atau custom attributes (opsional)
    preg_match_all('/data-url=["\']([^"\']+)["\']/is', $html, $matches);
    foreach ($matches[1] as $link) $tags[] = ['link'=>$link,'type'=>'data-url'];

    // proses semua link
    foreach ($tags as $t) {
        $link = $t['link'];
        $t_type = $t['type'];

        if (strpos($link, '#') === 0 || empty($link)) continue;

        // relative → absolute
        if (strpos($link, 'http') !== 0) {
            if (strpos($link, '/') === 0) {
                $link = rtrim($base_url, '/') . $link;
            } else {
                $link = rtrim($base_url, '/') . '/' . $link;
            }
        }

        check_link($link, $base_url, $t_type);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Broken Link Checker Complete</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f5f5f5; margin:0; padding:0; }
.container { max-width:1000px; margin:50px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
h1 { text-align:center; color:#333; }
form { text-align:center; margin-bottom:30px; }
input[type=text] { padding:10px 15px; width:70%; border:1px solid #ccc; border-radius:5px; font-size:16px; }
button { padding:10px 20px; font-size:16px; border:none; background:#007bff; color:#fff; border-radius:5px; cursor:pointer; transition:0.3s; }
button:hover { background:#0056b3; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { padding:12px; border-bottom:1px solid #ddd; text-align:left; word-break: break-word; }
th { background:#007bff; color:#fff; }
tr:hover { background:#f1f1f1; }
.ok { color:green; font-weight:bold; }
.broken { color:red; font-weight:bold; }
.type { font-size:0.9em; color:#555; text-transform: uppercase;}
</style>
</head>
<body>
<div class="container">
<h1>Broken Link Checker Complete</h1>
<form method="post">
    <input type="text" name="base_url" placeholder="Masukkan Base URL, misal http://localhost/rental/public/" required>
    <button type="submit">Check Links</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $base_url = rtrim($_POST['base_url'], '/');
    echo "<h3>Scanning links on $base_url ...</h3>";
    check_link($base_url, $base_url);

    echo "<table>";
    echo "<tr><th>Status</th><th>URL</th><th>Type</th></tr>";

    foreach ($visited as $url => $data) {
        $type = $data['type'];
        $found = false;
        foreach ($broken_links as $bl) {
            if ($bl['url'] === $url) {
                echo "<tr><td class='broken'>BROKEN ({$bl['status']})</td><td>$url</td><td class='type'>$type</td></tr>";
                $found = true;
                break;
            }
        }
        if (!$found) {
            echo "<tr><td class='ok'>OK</td><td>$url</td><td class='type'>$type</td></tr>";
        }
    }
    echo "</table>";
}
?>
</div>
</body>
</html>
