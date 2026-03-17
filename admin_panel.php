<?php
// admin_panel.php
session_start();
require 'config.php';

if (!isset($_SESSION['admin_id'])) {
header("Location: admin_login.php");
exit;
}

$msg = "";

/* =========================
DELETE IMAGE HANDLING
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image_id'])) {
$deleteId = (int)$_POST['delete_image_id'];

// Get image path from DB
$stmt = $conn->prepare("SELECT image_path FROM greeting_image WHERE id = ?");
$stmt->bind_param("i", $deleteId);
$stmt->execute();
$stmt->bind_result($imgPath);
$stmt->fetch();
$stmt->close();

if (!empty($imgPath)) {
// Delete physical file
$fsPath = __DIR__ . '/' . $imgPath;
if (file_exists($fsPath)) {
@unlink($fsPath);
}

// Delete DB row
$stmt = $conn->prepare("DELETE FROM greeting_image WHERE id = ?");
$stmt->bind_param("i", $deleteId);
$stmt->execute();
$stmt->close();

$msg = "Image deleted successfully.";
} else {
$msg = "Unable to find image to delete.";
}
}

/* =========================
UPLOAD HANDLING
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['greeting_image']) && empty($_POST['delete_image_id'])) {
$file = $_FILES['greeting_image'];
$fileName = $file['name']; // ORIGINAL filename
$tmpName = $file['tmp_name'];
$error = $file['error'];

if ($error === UPLOAD_ERR_OK) {
$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif'];

if (in_array($ext, $allowed, true)) {

if (!is_dir('uploads')) {
mkdir('uploads', 0777, true);
}

// base name without extension
$baseName = pathinfo($fileName, PATHINFO_FILENAME);

// sanitize base name (keep similar to original but safe)
$baseName = preg_replace('/[^A-Za-z0-9._-]/', '_', $baseName);

// final filename = sanitized original + original extension
$finalName = $baseName . '.' . $ext;

$destPathFs = __DIR__ . '/uploads/' . $finalName; // file system path
$destPath = 'uploads/' . $finalName; // path stored in DB

// OPTIONAL: avoid overwriting existing file with same name
$counter = 1;
$nameOnly = $baseName;
while (file_exists($destPathFs)) {
$finalName = $nameOnly . '_' . $counter . '.' . $ext;
$destPathFs = __DIR__ . '/uploads/' . $finalName;
$destPath = 'uploads/' . $finalName;
$counter++;
}

if (move_uploaded_file($tmpName, $destPathFs)) {
$stmt = $conn->prepare("INSERT INTO greeting_image (image_path) VALUES (?)");
$stmt->bind_param("s", $destPath);
$stmt->execute();
$stmt->close();
$msg = "Image uploaded successfully.";
} else {
$msg = "Failed to move uploaded file.";
}
} else {
$msg = "Only image files (jpg, jpeg, png, gif) allowed.";
}
} else {
$msg = "Upload error code: " . $error;
}
}

/* =========================
FETCH CURRENT IMAGE
========================= */
$currentImage = "";
$res = $conn->query("SELECT image_path FROM greeting_image ORDER BY uploaded_at DESC LIMIT 1");
if ($res && $row = $res->fetch_assoc()) {
$currentImage = $row['image_path'];
}

/* =========================
FETCH ALL IMAGES FOR GRID
========================= */
$allImages = [];
$resAll = $conn->query("SELECT id, image_path FROM greeting_image ORDER BY uploaded_at DESC");
if ($resAll) {
while ($r = $resAll->fetch_assoc()) {
$allImages[] = $r;
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Greeting Image</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
--bg-gradient-start: #0b1020;
--bg-gradient-end: #10182f;
--card-bg: rgba(255, 255, 255, 0.06);
--accent: #00d4ff;
--accent-soft: rgba(0, 212, 255, 0.25);
--text-main: #f7f9fc;
--text-muted: #a3adc8;
--success: #4cd964;
--danger: #ff6b6b;
}

* {
box-sizing: border-box;
margin: 0;
padding: 0;
}

body {
min-height: 100vh;
display: flex;
justify-content: center;
background: radial-gradient(circle at top, #1c2640 0, #050814 50%, #03040a 100%);
font-family: 'Poppins', sans-serif;
color: var(--text-main);
}

.layout {
width: 100%;
max-width: 1080px;
display: grid;
grid-template-columns: minmax(0, 1.5fr) minmax(0, 1.3fr);
gap: 22px;
padding: 24px 16px;
}

@media (max-width: 840px) {
.layout {
grid-template-columns: 1fr;
max-width: 520px;
}
}

.panel-card {
position: relative;
background: var(--card-bg);
border-radius: 18px;
padding: 20px 20px 18px;
box-shadow:
0 18px 45px rgba(0, 0, 0, 0.65),
0 0 0 1px rgba(255, 255, 255, 0.03);
backdrop-filter: blur(14px);
border: 1px solid rgba(255, 255, 255, 0.09);
}

.panel-card::before {
content: "";
position: absolute;
inset: -2px;
border-radius: inherit;
border: 1px solid transparent;
background:
linear-gradient(135deg, rgba(0, 212, 255, 0.6), transparent) border-box;
mask:
linear-gradient(#000 0 0) padding-box,
linear-gradient(#000 0 0);
mask-composite: exclude;
opacity: 0.7;
pointer-events: none;
}

.panel-header {
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 14px;
}

.panel-title {
font-size: 1.15rem;
font-weight: 600;
}

.panel-subtitle {
font-size: 0.82rem;
color: var(--text-muted);
margin-top: 4px;
}

.user-pill {
display: inline-flex;
align-items: center;
gap: 8px;
padding: 6px 11px;
border-radius: 999px;
background: rgba(0, 0, 0, 0.35);
border: 1px solid rgba(163, 173, 200, 0.55);
font-size: 0.78rem;
color: var(--text-muted);
}

.user-avatar {
width: 24px;
height: 24px;
border-radius: 50%;
background: linear-gradient(135deg, #00d4ff, #40ffb7);
display: flex;
align-items: center;
justify-content: center;
font-size: 0.75rem;
color: #050816;
font-weight: 600;
}

.logout-link {
margin-left: 10px;
font-size: 0.78rem;
color: var(--accent);
text-decoration: none;
border-bottom: 1px dashed transparent;
transition: border-color 0.15s ease, color 0.15s ease;
}

.logout-link:hover {
border-color: var(--accent);
color: #7df7ff;
}

.status-message {
margin-bottom: 14px;
font-size: 0.82rem;
padding: 8px 10px;
border-radius: 9px;
border: 1px solid transparent;
}

.status-message.success {
color: var(--success);
background: rgba(76, 217, 100, 0.08);
border-color: rgba(76, 217, 100, 0.5);
}

.status-message.error {
color: var(--danger);
background: rgba(255, 107, 107, 0.1);
border-color: rgba(255, 107, 107, 0.5);
}

.section-label {
font-size: 0.8rem;
text-transform: uppercase;
letter-spacing: 0.09em;
color: var(--text-muted);
margin-bottom: 8px;
}

.drop-container {
position: relative;
border-radius: 14px;
padding: 20px 18px;
border: 1px dashed rgba(163, 173, 200, 0.7);
background: radial-gradient(circle at top left, rgba(0, 212, 255, 0.28), transparent 55%);
display: flex;
flex-direction: column;
gap: 6px;
cursor: pointer;
transition: border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
}

.drop-container:hover {
border-color: var(--accent);
background: radial-gradient(circle at top left, rgba(0, 212, 255, 0.4), transparent 60%);
transform: translateY(-1px);
}

.drop-title {
font-size: 0.9rem;
font-weight: 500;
}

.drop-subtext {
font-size: 0.8rem;
color: var(--text-muted);
}

.file-input {
margin-top: 8px;
font-size: 0.78rem;
color: var(--text-muted);
}

.file-input input[type="file"] {
width: 100%;
font-size: 0.8rem;
color: var(--text-main);
}

.file-input input[type="file"]::file-selector-button {
margin-right: 12px;
border: none;
background: rgba(0, 212, 255, 0.12);
border-radius: 999px;
padding: 7px 14px;
color: var(--accent);
cursor: pointer;
font-size: 0.78rem;
transition: background 0.2s ease, transform 0.1s ease;
}

.file-input input[type="file"]::file-selector-button:hover {
background: rgba(0, 212, 255, 0.2);
transform: translateY(-0.5px);
}

.btn-primary {
margin-top: 14px;
padding: 9px 18px;
border-radius: 999px;
border: none;
outline: none;
cursor: pointer;
font-size: 0.9rem;
font-weight: 500;
color: #050816;
background: linear-gradient(135deg, #00d4ff, #40ffb7);
box-shadow:
0 9px 22px rgba(0, 212, 255, 0.4),
0 0 14px rgba(64, 255, 183, 0.45);
transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
}

.btn-primary:hover {
transform: translateY(-1px);
filter: brightness(1.04);
box-shadow:
0 12px 26px rgba(0, 212, 255, 0.55),
0 0 18px rgba(64, 255, 183, 0.6);
}

.btn-primary:active {
transform: translateY(1px) scale(0.99);
box-shadow: 0 6px 14px rgba(0, 0, 0, 0.7);
}

.helper-note {
margin-top: 8px;
font-size: 0.78rem;
color: var(--text-muted);
}

.helper-note span {
color: var(--accent);
}

.preview-card {
text-align: center;
}

.preview-wrapper {
margin-top: 10px;
border-radius: 14px;
overflow: hidden;
background: rgba(0, 0, 0, 0.45);
border: 1px solid rgba(163, 173, 200, 0.35);
}

.preview-wrapper img {
display: block;
width: 100%;
max-height: 320px;
object-fit: contain;
background: radial-gradient(circle at center, #151b2e 0, #050814 70%);
}

.preview-placeholder {
padding: 40px 16px;
font-size: 0.85rem;
color: var(--text-muted);
}

.preview-label {
font-size: 0.78rem;
text-transform: uppercase;
letter-spacing: 0.1em;
color: var(--text-muted);
margin-bottom: 6px;
}

.preview-caption {
font-size: 0.84rem;
color: var(--text-muted);
margin-top: 6px;
}

.tag-pill {
display: inline-block;
margin-top: 6px;
padding: 4px 9px;
border-radius: 999px;
border: 1px solid rgba(163, 173, 200, 0.6);
font-size: 0.74rem;
color: var(--text-muted);
}

/* === IMAGE GRID STYLES === */
.image-grid-wrapper {
margin-top: 18px;
}
.image-grid-title {
font-size: 0.9rem;
font-weight: 500;
margin-bottom: 8px;
}
.image-grid {
display: grid;
grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
gap: 12px;
}
.image-item {
position: relative;
border-radius: 10px;
border: 1px solid rgba(163, 173, 200, 0.35);
background: rgba(0, 0, 0, 0.45);
padding: 6px;
text-align: center;
}
.image-item img {
max-width: 100%;
height: 100px;
object-fit: cover;
cursor: pointer;
border-radius: 6px;
}
.delete-btn {
margin-top: 6px;
padding: 4px 10px;
border-radius: 999px;
border: none;
cursor: pointer;
font-size: 0.75rem;
color: #fff;
background: var(--danger);
}
.delete-btn:hover {
background: #e34b4b;
}
.image-filename {
margin-top: 2px;
font-size: 0.6rem; /* very small */
color: var(--text-muted);
word-break: break-all;
}
/* === PREVIEW OVERLAY === */
.img-preview-overlay {
display: none;
position: fixed;
inset: 0;
background: rgba(0, 0, 0, 0.75);
justify-content: center;
align-items: center;
z-index: 9999;
}
.img-preview-content {
position: relative;
max-width: 40%; /* smaller window */
max-height: 60%;
}
.img-preview-content img {
max-width: 100%;
max-height: 100%;
display: block;
border-radius: 10px;
box-shadow: 0 12px 30px rgba(0,0,0,0.7);
}
.img-preview-close {
position: absolute;
top: -10px;
right: -10px;
background: #fff;
border-radius: 50%;
width: 26px;
height: 26px;
border: none;
cursor: pointer;
font-weight: 700;
font-size: 16px;
line-height: 26px;
text-align: center;
}
</style>
</head>
<body>
<div class="layout">
<!-- Left: Upload panel -->
<div class="panel-card">
<div class="panel-header">
<div>
<div class="panel-title">Greeting Image Manager</div>
<p class="panel-subtitle">Upload and update the festival greeting shown on your site</p>
</div>
<div>
<div class="user-pill">
<div class="user-avatar">
<?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
</div>
<span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
</div>
<a href="admin_logout.php" class="logout-link">Logout</a>
</div>
</div>

<?php if ($msg): ?>
<?php
$isSuccess = stripos($msg, 'success') !== false;
$statusClass = $isSuccess ? 'success' : 'error';
?>
<div class="status-message <?php echo $statusClass; ?>">
<?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<div class="section-label">Upload new image</div>
<form method="post" enctype="multipart/form-data">
<label class="drop-container">
<div class="drop-title">Click to choose or drag & drop</div>
<div class="drop-subtext">Supported formats: JPG, JPEG, PNG, GIF. Recommended width 1000px.</div>
<div class="file-input">
<input type="file" name="greeting_image" accept="image/*" required>
</div>
</label>
<button type="submit" class="btn-primary">Upload image</button>
<p class="helper-note">
This image will be used as the live <span>greeting banner</span> on the public page.
</p>
</form>

<!-- All images grid -->
<div class="image-grid-wrapper">
<div class="image-grid-title">All uploaded images</div>
<?php if (empty($allImages)): ?>
<p style="font-size:0.8rem;color:var(--text-muted);">No images uploaded yet.</p>
<?php else: ?>
<div class="image-grid">
<?php foreach ($allImages as $img): ?>
<div class="image-item">
<img src="<?php echo htmlspecialchars($img['image_path']); ?>"
alt="Greeting image"
onclick="openImgPreview('<?php echo htmlspecialchars($img['image_path']); ?>')">

<?php
// extract just the filename from the path, e.g. uploads/abc.jpg -> abc.jpg
$fileNameOnly = basename($img['image_path']);
?>
<div class="image-filename">
<?php echo htmlspecialchars($fileNameOnly); ?>
</div>

<form method="post" onsubmit="return confirm('Delete this image?');">
<input type="hidden" name="delete_image_id" value="<?php echo (int)$img['id']; ?>">
<button type="submit" class="delete-btn">Delete</button>
</form>
</div>

<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
</div>

<!-- Right: Current image preview -->
<div class="panel-card preview-card">
<div class="panel-header">
<div>
<div class="panel-title">Current Greeting</div>
<p class="panel-subtitle">Preview of the latest active greeting image</p>
</div>
</div>

<div class="preview-wrapper">
<?php if ($currentImage): ?>
<div class="preview-inner">
<div class="preview-label">Active image</div>
<img src="<?php echo htmlspecialchars($currentImage); ?>" alt="Current greeting image">
<div class="preview-caption">
The image above is currently displayed in the greeting section on your site.
</div>
</div>
<?php else: ?>
<div class="preview-placeholder">
<div class="preview-label">No image yet</div>
<p>No greeting image has been uploaded yet. Upload an image from the panel on the left.</p>
<div class="tag-pill">Waiting for first upload</div>
</div>
<?php endif; ?>
</div>
</div>
</div>

<!-- Image preview overlay -->
<div id="imgPreviewOverlay" class="img-preview-overlay" onclick="closeImgPreview(event)">
<div class="img-preview-content">
<button class="img-preview-close" onclick="closeImgPreview(event)">×</button>
<img id="imgPreviewElement" src="" alt="Preview">
</div>
</div>

<script>
function openImgPreview(src) {
var overlay = document.getElementById('imgPreviewOverlay');
var img = document.getElementById('imgPreviewElement');
img.src = src;
overlay.style.display = 'flex';
}

function closeImgPreview(e) {
if (e) e.stopPropagation();
var overlay = document.getElementById('imgPreviewOverlay');
overlay.style.display = 'none';
}
</script>
</body>
</html>