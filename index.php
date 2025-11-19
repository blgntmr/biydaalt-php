<?php
$songs = [
  "turin_duulal" => [
    "title" => "Монгол улсын төрийн дуулал",
    "category" => "niit",
    "video" => "https://www.youtube.com/embed/_mOPVBd0XrU",
    "lyrics" => "Дархан манай тусгаар улс
Даяар Монголын ариун голомт
Далай их дээдсийн гэгээн үйлс
Дандаа энхжин үүрд мөнхөн\n
Хамаг дэлхийн шударга улстай
Хамтран нэгдсэн эвээ бэхжүүлж
Хатан зориг, бүхий л чадлаараа
Хайртай Монгол орноо мандуулъя\n
Өндөр төрийн минь сүлд ивээж
Өргөн түмний минь заяа түшиж
Үндэс язгуур, хэл соёлоо
Үрийн үрдээ өвлөн бадраая\n
Эрэлхэг Монголын золтой ардууд
Эрх чөлөө жаргалыг эдлэв
Жаргалын түлхүүр, хөгжлийн тулгуур
Жавхлант манай орон мандтугай"
  ],

  "aduuchin" => [
    "title" => "Diod – Адуучин",
    "category" => "hiphop",
    "video" => "https://www.youtube.com/embed/AXZgMvPf8ro",
    "lyrics" => "Хонгор, халиун, бор минь зэлэн дээр
Хэдэн нэрмэл, айраг шингэнээр
Хайрт бүсгүйн төрх нь үзэгдээд
Хөл минь хөнгөрч түүн рүү зүглэлээ\n
Халамцуухан морин дэлэн дээр
Хээр талаар, уулсын бэлээр
Hurricane like a Hurricane
Хэн ч намайг зогсоож чадахгүй\n
Гэрлэн дохио хамаарахгүй хойд турай Drift
Байнгын тоосыг нь буулгана, би чинь дэндүү цэвэрч
Хотын соёл ярих юм, хүлгийн зогсоол алга
Энэ ч яах вэ, мал шиг хүмүүс ойртон адис авч байна\n
... (дуусашгүй урт текстийг тухайн дууны бүгд үгийг энд байрлуулж болно)"
  ],

  "tsereg" => [
    "title" => "Хурд – Цэргийн бодол",
    "category" => "ardin",
    "video" => "https://www.youtube.com/embed/6VhKoVy51FY",
    "lyrics" => "Өнчин дэрэн дээр нойр хулжин
Өнийн ирээдүйг сэтгэн байхад минь
Өөрийн эрхгүй чи минь бодогдож
Өр зүрх минь чам руу тэмүүлнэ\n
Цэрэг би чинь ингэж бодохоор
Цээжин дотор минь гал дүрэлзээд
Цэвэр сэтгэлийн уяас алдуурч
Цэргийн хуарангаас чам руу тэмүүлнэ\n
Чамайг би санан дурсаж
Чандмань мэтээр хайрлана гээд
Хэнээс ч дутахгүй сайхан амьдрах
Хэтийн зорилго надад бий шүү\n
... (бүх үг энд байршсан)"
  ]
];


$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$id = trim($_GET['id'] ?? '');

function h($text) { return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function lyric_html($text) { return nl2br(h($text)); }


$filtered = [];
foreach ($songs as $key => $s) {

  if ($category !== '' && $s['category'] !== $category) continue;


  if ($q !== '') {
    $haystack = mb_strtolower($s['title'] . ' ' . $s['lyrics'], 'UTF-8');
    $needle = mb_strtolower($q, 'UTF-8');
    if (mb_strpos($haystack, $needle) === false) continue;
  }

  $filtered[$key] = $s;
}


?><!doctype html>
<html lang="mn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Дууны үг хайх — Нэг файл (GET)</title>

  <style>
    :root{ --bg:#07061a; --card:#0f1724; --accent:#6ee7b7; --muted:#9aa5b1; --glass: rgba(255,255,255,0.04); }
    *{box-sizing:border-box;font-family:ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;}
    body{margin:0;background:linear-gradient(120deg,#081026 0%,#0a1830 50%, #07102a 100%);color:#eef2ff;min-height:100vh}
    .container{max-width:980px;margin:28px auto;padding:20px}
    header{display:flex;gap:18px;align-items:center;padding:18px;border-radius:12px;background:linear-gradient(90deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));box-shadow:0 6px 24px rgba(2,6,23,0.7)}
    header img{width:86px;height:86px;border-radius:999px;object-fit:cover;box-shadow:0 6px 20px rgba(0,0,0,0.6)}
    header h1{margin:0;font-size:20px;color:var(--accent)}
    .search-row{display:flex;gap:12px;margin-top:18px}
    input[type=text], select{flex:1;padding:12px;border-radius:10px;border:1px solid rgba(255,255,255,0.06);background:transparent;color:inherit}
    button{padding:11px 16px;border-radius:10px;border:none;background:linear-gradient(90deg,#5eead4,#34d399);color:#022;cursor:pointer;font-weight:700}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:12px;padding:18px;margin-top:18px;box-shadow:0 8px 30px rgba(3,7,18,0.6)}
    .list-group{list-style:none;padding:0;margin:0}
    .list-group-item{padding:12px;border-bottom:1px solid rgba(255,255,255,0.03)}
    a{color:var(--accent);text-decoration:none}
    a:hover{text-decoration:underline}
    .meta{color:var(--muted);font-size:13px;margin-top:8px}
    .video{width:100%;height:0;padding-bottom:56%;position:relative;border-radius:8px;overflow:hidden}
    .video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
    pre.lyrics{white-space:pre-wrap;background:var(--glass);padding:14px;border-radius:10px;color:#f7fafc}
    .back{display:inline-block;margin-top:14px;padding:8px 12px;background:#072033;border-radius:8px;color:#bfeef0}
    .footer{margin-top:28px;padding:18px;text-align:center;color:var(--muted);font-size:13px}
    @media (max-width:720px){ .search-row{flex-direction:column} button{width:100%} header{flex-direction:column;align-items:flex-start} }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <img src="logomusic.jpg" alt="logo" onerror="this.style.display='none'">
      <div>
        <h1>Дууны үг хайх </h1>
    
      </div>
    </header>


    <form method="GET" class="search-row" aria-label="Хайлт ба ангилал">
      <input type="text" name="q" placeholder="Дуу, үг хайх..." value="<?= h($q) ?>">
      <select name="category" aria-label="Ангилал">
        <option value="" <?= $category==='' ? 'selected':'' ?>>Бүгд</option>
        <option value="hiphop" <?= $category==='hiphop' ? 'selected':'' ?>>Хип хоп</option>
        <option value="ardin" <?= $category==='ardin' ? 'selected':'' ?>>Ардын</option>
        <option value="niit" <?= $category==='niit' ? 'selected':'' ?>>Нийтийн</option>
      </select>
      <button type="submit">Хайх</button>
    </form>

<?php

if ($id !== '' && isset($songs[$id])):
  $song = $songs[$id];
?>
  <div class="card">
    <h2><?= h($song['title']) ?></h2>
    <div class="meta">Ангилал: <?= h($song['category']) ?></div>

    <?php if (!empty($song['video'])): ?>
      <div class="video" style="margin-top:12px">
        <iframe src="<?= h($song['video']) ?>" allowfullscreen title="<?= h($song['title']) ?>"></iframe>
      </div>
    <?php endif; ?>

    <pre class="lyrics"><?= lyric_html($song['lyrics']) ?></pre>

    <a class="back" href="?<?= ($q? 'q='.urlencode($q).'&':'') . ($category? 'category='.urlencode($category):'') ?>">⬅ Буцах</a>
  </div>

<?php

elseif ($q !== ''):
?>
  <div class="card">
    <h3>Хайлтын үр дүн: «<?= h($q) ?>»</h3>
    <div class="meta">Нийт тохирох дуу: <?= count($filtered) ?></div>

    <?php if (count($filtered) === 0): ?>
      <p class="meta">Илэрц олдсонгүй.</p>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($filtered as $key => $s): ?>
          <li class="list-group-item">
            <a href="?id=<?= h($key) ?>"><?= h($s['title']) ?></a>
            <div class="meta">Ангилал: <?= h($s['category']) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

<?php

else:
?>
  <div class="card">
    <h3>Дууны жагсаалт <?= $category ? ' — '.h($category) : '' ?></h3>
    <ul class="list-group">
      <?php foreach ($filtered as $key => $s): ?>
        <li class="list-group-item">
          <a href="?id=<?= h($key) ?>"><?= h($s['title']) ?></a>
          <div class="meta">Ангилал: <?= h($s['category']) ?></div>
        </li>
      <?php endforeach; ?>

      <?php if (count($filtered) === 0): ?>
        <li class="list-group-item">Одоогоор энэ ангилалд дуу байхгүй байна.</li>
      <?php endif; ?>
    </ul>
  </div>
<?php endif; ?>

    <div class="footer">❤️ Хөгжмийн хайрын ертөнц — Нэг файлтай demo</div>
  </div>
</body>
</html>
