<?php
require_once 'conn.php';

// fetch topics
$stmt = $conn->prepare("SELECT topic_id, topic_title, speaker, event_date, image_banner FROM topics ORDER BY event_date DESC");
$stmt->execute();
$topics = $stmt->fetchAll();
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>หน้าหลัก - หัวข้ออบรม</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.banner { height:320px; background-size:cover; background-position:center; display:flex; align-items:center; justify-content:center; color:#fff; position:relative; }
.search-box { margin-top:-40px; max-width:720px; margin-left:auto; margin-right:auto; }
.topic-card { transition:transform .2s; }
.topic-card:hover { transform:translateY(-6px); }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-primary">
  <div class="container">
    <a class="navbar-brand text-white" href="#">ระบบการลงทะเบียนอบรม</a>
  </div>
</nav>

<div class="banner" style="background-image: url('uploads/banner.jpg');">
  <div class="text-center">
    <h2>อบรม: เส้นทางสู่การเข้าถึงแหล่งทุนการวิจัย</h2>
    <p>กิจกรรมจากสถาบันวิจัยและพัฒนา</p>
  </div>
</div>

<main class="container my-5">
  <div class="search-box">
    <input id="searchInput" class="form-control form-control-lg" placeholder="ค้นหาหัวข้ออบรม หรือ ชื่อวิทยากร">
  </div>

  <div class="row mt-4" id="topicsContainer">
    <?php foreach ($topics as $t): ?>
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card topic-card h-100">
          <img src="uploads/<?php echo htmlspecialchars($t['image_banner'] ?: 'banner.jpg'); ?>" class="card-img-top" style="height:180px; object-fit:cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo htmlspecialchars($t['topic_title']); ?></h5>
            <p class="mb-1"><strong>วิทยากร:</strong> <?php echo htmlspecialchars($t['speaker']); ?></p>
            <p class="mb-3 text-muted"><strong>วันที่:</strong> <?php echo htmlspecialchars($t['event_date']); ?></p>
            <a href="detail.php?id=<?php echo $t['topic_id']; ?>" class="btn btn-primary mt-auto">ดูรายละเอียด / ลงทะเบียน</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div id="noResults" class="alert alert-info text-center" style="display:none;">
    ไม่พบหัวข้ออบรม
  </div>
</main>

<script>
// client search using Fetch API to api/search_topic.php
const allContainer = document.getElementById('topicsContainer');
const noResults = document.getElementById('noResults');
document.getElementById('searchInput').addEventListener('input', function(e){
  const q = e.target.value.trim();
  if (q === '') {
    // reload server-rendered list by reloading page or simple fetch of all; we'll fetch without q
    fetch('api/search_topic.php')
      .then(r => r.json())
      .then(renderTopics)
      .catch(()=>{});
    return;
  }
  fetch('api/search_topic.php?q=' + encodeURIComponent(q))
    .then(r => r.json())
    .then(renderTopics)
    .catch(()=>{});
});

function renderTopics(data){
  if (!Array.isArray(data) || data.length === 0) {
    allContainer.innerHTML = '';
    noResults.style.display = 'block';
    return;
  }
  noResults.style.display = 'none';
  allContainer.innerHTML = data.map(t => `
    <div class="col-12 col-md-6 col-lg-4 mb-4">
      <div class="card topic-card h-100">
        <img src="uploads/${escapeHtml(t.image_banner || 'banner.jpg')}" class="card-img-top" style="height:180px; object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${escapeHtml(t.topic_title)}</h5>
          <p class="mb-1"><strong>วิทยากร:</strong> ${escapeHtml(t.speaker)}</p>
          <p class="mb-3 text-muted"><strong>วันที่:</strong> ${escapeHtml(t.event_date)}</p>
          <a href="detail.php?id=${encodeURIComponent(t.topic_id)}" class="btn btn-primary mt-auto">ดูรายละเอียด / ลงทะเบียน</a>
        </div>
      </div>
    </div>
  `).join('');
}

function escapeHtml(s){ return String(s||'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;'); }

// initial: load all topics via API for consistent shape (if API returns empty, we keep server-rendered)
fetch('api/search_topic.php')
  .then(r=>r.json())
  .then(renderTopics)
  .catch(()=>{});
</script>
</body>
</html>