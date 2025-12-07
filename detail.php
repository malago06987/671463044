<?php
require_once 'conn.php';

// Get topic id
$topic_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($topic_id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch topic
$stmt = $conn->prepare("SELECT * FROM topics WHERE topic_id = ?");
$stmt->execute([$topic_id]);
$topic = $stmt->fetch();
if (!$topic) {
    header('Location: index.php');
    exit;
}

// Fetch faculties for select
$stmt = $conn->prepare("SELECT * FROM faculty ORDER BY faculty_name");
$stmt->execute();
$faculties = $stmt->fetchAll();

// Handle POST (registration)
$alert = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $faculty_id = intval($_POST['faculty_id'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($fullname === '' || $faculty_id === 0) {
        $alert = '<div class="alert alert-warning">กรุณากรอกชื่อและเลือกหน่วยงาน</div>';
    } else {
        try {
            // Insert registration into training (training_id is AUTO_INCREMENT)
            $stmt = $conn->prepare("INSERT INTO training (topic_id, fullname, faculty_id, phone, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$topic_id, $fullname, $faculty_id, $phone, $email]);
            $alert = '<div class="alert alert-success">บันทึกข้อมูลเรียบร้อยแล้ว</div>';
            // optionally clear POST values
            $_POST = [];
        } catch (Exception $e) {
            $alert = '<div class="alert alert-danger">เกิดข้อผิดพลาด: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
}
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo htmlspecialchars($topic['topic_title']); ?> - ลงทะเบียน</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* minimal styles to match worksheet look */
.banner-img { max-height:300px; width:100%; object-fit:cover; border-radius:6px; }
.container-top { margin-top:20px; margin-bottom:20px; }
.form-actions .btn { min-width:200px; }
.btn-reset { background:#ff6b6b; border-color:#ff6b6b; color:#fff; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">ระบบการลงทะเบียนอบรม</a>
  </div>
</nav>

<div class="container container-top">
  <!-- Topic header -->
  <div class="card mb-4">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="uploads/<?php echo htmlspecialchars($topic['image_banner'] ?: 'banner.jpg'); ?>" alt="banner" class="img-fluid banner-img">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h4 class="card-title"><?php echo htmlspecialchars($topic['topic_title']); ?></h4>
          <p class="mb-1"><strong>วิทยากร:</strong> <?php echo htmlspecialchars($topic['speaker']); ?></p>
          <p class="mb-1"><strong>วันที่:</strong> <?php echo htmlspecialchars($topic['event_date']); ?></p>
          <p class="mb-1"><strong>สถานที่:</strong> <?php echo htmlspecialchars($topic['location']); ?></p>
          <p class="mt-3"><?php echo nl2br(htmlspecialchars($topic['description'])); ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Alert -->
  <?php if ($alert) echo $alert; ?>

  <!-- Registration form -->
  <div class="card">
    <div class="card-header">
      ป้อนข้อมูลผู้เข้าร่วมอบรม
    </div>
    <div class="card-body">
      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">ชื่อผู้เข้าร่วมอบรม</label>
          <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">หน่วยงาน</label>
          <select name="faculty_id" class="form-select" required>
            <option value="0">== เลือกหน่วยงาน ==</option>
            <?php foreach ($faculties as $f): ?>
              <option value="<?php echo $f['faculty_id']; ?>" <?php if (isset($_POST['faculty_id']) && $_POST['faculty_id'] == $f['faculty_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($f['faculty_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">เบอร์โทร</label>
          <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div class="d-flex flex-wrap gap-2 form-actions">
          <button type="submit" class="btn btn-primary">>>>> บันทึกข้อมูล <<<<</button>
          <button type="reset" class="btn btn-reset">>>>> ยกเลิก <<<<</button>
          <a href="index.php" class="btn btn-danger">>>>> กลับหน้าหลัก <<<<</a>
          <a href="participants.php?id=<?php echo $topic_id; ?>" class="btn btn-info">>>>> แสดงรายชื่อผู้เข้าร่วมกิจกรรม <<<<</a>
        </div>
      </form>
    </div>
  </div>
</div>

<footer class="text-center py-3 bg-light">
  <small>ระบบการลงทะเบียนอบรม</small>
</footer>
</body>
</html>
