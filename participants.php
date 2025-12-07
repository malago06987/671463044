<?php
require_once 'conn.php';
$topic_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($topic_id <= 0) { header('Location: index.php'); exit; }

// fetch topic
$stmt = $conn->prepare("SELECT topic_title, image_banner FROM topics WHERE topic_id = ?");
$stmt->execute([$topic_id]);
$topic = $stmt->fetch();
if (!$topic) { header('Location: index.php'); exit; }

// fetch participants
$stmt = $conn->prepare("SELECT t.* , f.faculty_name FROM training t LEFT JOIN faculty f ON t.faculty_id = f.faculty_id WHERE t.topic_id = ? ORDER BY t.created_at DESC");
$stmt->execute([$topic_id]);
$participants = $stmt->fetchAll();
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>รายชื่อผู้เข้าร่วมกิจกรรม</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.header-img{ width:100%; max-height:220px; object-fit:cover; cursor:pointer; }
</style>
</head>
<body>
<nav class="navbar navbar-light bg-primary">
  <div class="container"><a class="navbar-brand text-white" href="index.php">ระบบการลงทะเบียนอบรม</a></div>
</nav>

<div class="container my-4">
  <img src="uploads/<?php echo htmlspecialchars($topic['image_banner'] ?: 'banner.jpg'); ?>" class="header-img mb-3" onclick="location.href='detail.php?id=<?php echo $topic_id; ?>'">

  <h4 class="mb-3"><?php echo htmlspecialchars($topic['topic_title']); ?></h4>

  <div class="mb-3">
    <input id="searchInput" class="form-control form-control-lg" placeholder="ค้นหารายชื่อผู้เข้าร่วม">
  </div>

  <div class="table-responsive">
    <table class="table table-bordered" id="tbl">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>รายชื่อผู้เข้าร่วมกิจกรรม</th>
          <th>หน่วยงาน</th>
          <th>เบอร์โทร</th>
          <th>E-mail</th>
        </tr>
      </thead>
      <tbody id="tbody">
        <?php foreach($participants as $i => $p): ?>
        <tr>
          <td><?php echo $i+1; ?></td>
          <td><?php echo htmlspecialchars($p['fullname']); ?></td>
          <td><?php echo htmlspecialchars($p['faculty_name']); ?></td>
          <td><?php echo htmlspecialchars($p['phone']); ?></td>
          <td><?php echo htmlspecialchars($p['email']); ?></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>

  <a href="detail.php?id=<?php echo $topic_id; ?>" class="btn btn-secondary mt-3">กลับไปหน้ารายละเอียด</a>
</div>

<script>
const initial = <?php echo json_encode($participants); ?>;
function render(data){
  const tbody = document.getElementById('tbody');
  if(!Array.isArray(data)) data = [];
  if(data.length===0){ tbody.innerHTML = '<tr><td colspan="5" class="text-center">ไม่พบรายการ</td></tr>'; return; }
  tbody.innerHTML = data.map((p,i)=>`
    <tr>
      <td>${i+1}</td>
      <td>${escapeHtml(p.fullname)}</td>
      <td>${escapeHtml(p.faculty_name||'')}</td>
      <td>${escapeHtml(p.phone||'')}</td>
      <td>${escapeHtml(p.email||'')}</td>
    </tr>
  `).join('');
}
function escapeHtml(s){ return String(s||'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;'); }

document.getElementById('searchInput').addEventListener('input', function(e){
  const q = e.target.value.trim();
  if(q===''){ render(initial); return; }
  fetch(`api/search_people.php?q=${encodeURIComponent(q)}&id=<?php echo $topic_id; ?>`)
    .then(r=>r.json())
    .then(data=>render(data))
    .catch(()=>render(initial));
});

render(initial);
</script>
</body>
</html>
