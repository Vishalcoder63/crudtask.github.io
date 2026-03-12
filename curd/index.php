<?php  

$insert = false;
$update = false;
$delete = false;

$servername = "localhost";
$username = "root";
$password = "";
$database = "notes";


$conn = mysqli_connect($servername, $username, $password, $database);


if (!$conn){
    die("Sorry we failed to connect: ". mysqli_connect_error());
}

if(isset($_GET['delete'])){
  $sno = $_GET['delete'];
  $delete = true;
  $sql = "DELETE FROM `notes` WHERE `sno` = $sno";
  $result = mysqli_query($conn, $sql);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
if (isset( $_POST['snoEdit'])){
  // Update the record
    $sno = $_POST["snoEdit"];
    $title = $_POST["titleEdit"];
    $description = $_POST["descriptionEdit"];

  // Sql query to be executed
  $sql = "UPDATE `notes` SET `title` = '$title' , `description` = '$description' WHERE `notes`.`sno` = $sno";
  $result = mysqli_query($conn, $sql);
  if($result){
    $update = true;
}
else{
    echo "We could not update the record successfully";
}
}
else{
    $title = $_POST["title"];
    $description = $_POST["description"];

  // Sql query to be executed
  $sql = "INSERT INTO `notes` (`title`, `description`) VALUES ('$title', '$description')";
  $result = mysqli_query($conn, $sql);

   
  if($result){ 
      $insert = true;
  }
  else{
      echo "The record was not inserted successfully because of this error ---> ". mysqli_error($conn);
  } 
}
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>iNotes — Notes taking made easy</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
  <style>
    :root {
      --bg:        #0a0a0f;
      --surface:   #13131a;
      --surface2:  #1c1c27;
      --border:    rgba(255,255,255,0.07);
      --accent:    #c8f03a;
      --accent2:   #3af0c8;
      --danger:    #ff4d6d;
      --text:      #e8e8f0;
      --muted:     #6b6b80;
      --font-head: 'Syne', sans-serif;
      --font-body: 'DM Sans', sans-serif;
      --radius:    14px;
      --shadow:    0 8px 32px rgba(0,0,0,0.4);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: var(--font-body);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ── BG TEXTURE ─────────────────────────── */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse 60% 40% at 10% 10%, rgba(200,240,58,0.06) 0%, transparent 60%),
        radial-gradient(ellipse 50% 50% at 90% 80%, rgba(58,240,200,0.05) 0%, transparent 60%);
      pointer-events: none;
    }

    /* ── NAVBAR ─────────────────────────────── */
    .navbar {
      position: sticky; top: 0; z-index: 200;
      background: rgba(10,10,15,0.85);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--border);
      padding: 0 32px;
      display: flex; align-items: center; justify-content: space-between;
      height: 64px;
    }
    .navbar-brand {
      display: flex; align-items: center; gap: 10px;
      text-decoration: none;
    }
    .brand-icon {
      width: 34px; height: 34px; border-radius: 10px;
      background: var(--accent);
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; font-weight: 800; color: #0a0a0f;
      font-family: var(--font-head);
    }
    .brand-name {
      font-family: var(--font-head);
      font-size: 20px; font-weight: 800;
      color: var(--text);
      letter-spacing: -0.5px;
    }
    .nav-links { display: flex; gap: 4px; }
    .nav-links a {
      color: var(--muted); text-decoration: none;
      font-size: 13.5px; font-weight: 500;
      padding: 6px 14px; border-radius: 8px;
      transition: all 0.18s;
    }
    .nav-links a:hover { color: var(--text); background: var(--surface2); }
    .nav-links a.active { color: var(--accent); }

    /* ── ALERT TOASTS ───────────────────────── */
    .toast-area {
      position: fixed; top: 80px; right: 24px; z-index: 9999;
      display: flex; flex-direction: column; gap: 10px;
    }
    .toast-msg {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-left: 4px solid var(--accent);
      padding: 14px 18px 14px 16px;
      border-radius: var(--radius);
      font-size: 14px; font-weight: 500;
      color: var(--text);
      box-shadow: var(--shadow);
      display: flex; align-items: center; gap: 10px;
      animation: slideIn 0.3s ease;
      max-width: 320px;
    }
    .toast-msg.danger { border-left-color: var(--danger); }
    .toast-msg .toast-dot {
      width: 8px; height: 8px; border-radius: 50%;
      background: var(--accent); flex-shrink: 0;
    }
    .toast-msg.danger .toast-dot { background: var(--danger); }
    .toast-close {
      margin-left: auto; background: none; border: none;
      color: var(--muted); cursor: pointer; font-size: 16px; line-height: 1;
      padding: 0 2px;
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateX(20px); }
      to   { opacity: 1; transform: translateX(0); }
    }

    /* ── MAIN WRAPPER ───────────────────────── */
    .main-wrap {
      position: relative; z-index: 1;
      max-width: 900px; margin: 0 auto;
      padding: 40px 24px 80px;
    }

    /* ── SECTION HEADERS ────────────────────── */
    .section-header {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 24px;
    }
    .section-badge {
      width: 8px; height: 28px; border-radius: 4px;
      background: var(--accent);
    }
    .section-title {
      font-family: var(--font-head);
      font-size: 22px; font-weight: 700;
      color: var(--text); letter-spacing: -0.3px;
    }

    /* ── CARD ───────────────────────────────── */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 28px 28px 24px;
      box-shadow: var(--shadow);
    }

    /* ── FORM ───────────────────────────────── */
    .form-group { margin-bottom: 18px; }
    .form-label {
      display: block; font-size: 12px; font-weight: 600;
      color: var(--muted); text-transform: uppercase;
      letter-spacing: 1px; margin-bottom: 8px;
    }
    .form-control {
      width: 100%;
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 12px 16px;
      color: var(--text);
      font-size: 14.5px;
      font-family: var(--font-body);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      resize: vertical;
    }
    .form-control::placeholder { color: var(--muted); }
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(200,240,58,0.1);
    }
    textarea.form-control { min-height: 90px; }

    .btn {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 11px 22px; border-radius: var(--radius);
      font-size: 14px; font-weight: 600;
      font-family: var(--font-body);
      cursor: pointer; border: none;
      transition: all 0.18s; text-decoration: none;
    }
    .btn-primary {
      background: var(--accent); color: #0a0a0f;
    }
    .btn-primary:hover { background: #d8ff4a; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(200,240,58,0.3); }
    .btn-secondary {
      background: var(--surface2); color: var(--text);
      border: 1px solid var(--border);
    }
    .btn-secondary:hover { background: var(--surface); border-color: rgba(255,255,255,0.15); }
    .btn-danger {
      background: rgba(255,77,109,0.12); color: var(--danger);
      border: 1px solid rgba(255,77,109,0.2);
    }
    .btn-danger:hover { background: rgba(255,77,109,0.2); }
    .btn-sm { padding: 7px 14px; font-size: 12.5px; border-radius: 9px; }
    .btn-edit { background: rgba(200,240,58,0.1); color: var(--accent); border: 1px solid rgba(200,240,58,0.2); }
    .btn-edit:hover { background: rgba(200,240,58,0.2); }

    /* ── TABLE ──────────────────────────────── */
    .table-wrap {
      overflow-x: auto;
      border-radius: 20px;
      border: 1px solid var(--border);
    }
    table#myTable {
      width: 100% !important;
      border-collapse: collapse;
      background: var(--surface);
    }
    table#myTable thead th {
      background: var(--surface2);
      color: var(--muted);
      font-size: 11px; font-weight: 700;
      text-transform: uppercase; letter-spacing: 1.2px;
      padding: 14px 18px;
      border-bottom: 1px solid var(--border);
      font-family: var(--font-head);
    }
    table#myTable tbody td, table#myTable tbody th {
      padding: 14px 18px;
      font-size: 14px;
      color: var(--text);
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
    }
    table#myTable tbody tr:last-child td,
    table#myTable tbody tr:last-child th { border-bottom: none; }
    table#myTable tbody tr { transition: background 0.15s; }
    table#myTable tbody tr:hover { background: var(--surface2); }

    .sno-badge {
      display: inline-block;
      background: var(--surface2);
      color: var(--muted);
      font-size: 11px; font-weight: 700;
      padding: 3px 9px; border-radius: 20px;
      font-family: monospace;
      border: 1px solid var(--border);
    }

    .td-title { font-weight: 600; color: var(--text); }
    .td-desc  { color: var(--muted); font-size: 13.5px; max-width: 320px; }

    .actions { display: flex; gap: 7px; }

    /* ── DATATABLE OVERRIDES ─────────────────── */
    .dataTables_wrapper {
      padding: 0;
      color: var(--text);
      font-family: var(--font-body);
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      padding: 14px 18px;
      font-size: 13px;
      color: var(--muted);
    }
    .dataTables_wrapper .dataTables_filter input {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 9px;
      padding: 7px 12px;
      color: var(--text);
      font-family: var(--font-body);
      font-size: 13px;
      outline: none;
      margin-left: 8px;
      transition: border-color 0.2s;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: var(--accent);
    }
    .dataTables_wrapper .dataTables_length select {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 8px;
      color: var(--text);
      padding: 5px 8px;
      font-family: var(--font-body);
      margin: 0 6px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      background: var(--surface2) !important;
      border: 1px solid var(--border) !important;
      color: var(--muted) !important;
      border-radius: 8px !important;
      padding: 5px 12px !important;
      margin: 0 2px !important;
      font-size: 13px;
      cursor: pointer;
      transition: all 0.15s;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: var(--surface) !important;
      color: var(--text) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: var(--accent) !important;
      color: #0a0a0f !important;
      border-color: var(--accent) !important;
      font-weight: 700 !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
      opacity: 0.3 !important; cursor: default !important;
    }
    table.dataTable thead .sorting::after,
    table.dataTable thead .sorting_asc::after,
    table.dataTable thead .sorting_desc::after { opacity: 0.4; }

    /* ── MODAL ──────────────────────────────── */
    .modal-overlay {
      display: none; position: fixed; inset: 0; z-index: 1000;
      background: rgba(0,0,0,0.65);
      backdrop-filter: blur(10px);
      align-items: center; justify-content: center;
      padding: 16px;
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 24px;
      padding: 32px;
      width: 100%; max-width: 480px;
      box-shadow: 0 32px 80px rgba(0,0,0,0.6);
      animation: modalIn 0.25s cubic-bezier(0.34,1.56,0.64,1);
    }
    @keyframes modalIn {
      from { opacity: 0; transform: scale(0.92) translateY(12px); }
      to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 24px;
    }
    .modal-title {
      font-family: var(--font-head);
      font-size: 18px; font-weight: 700;
      color: var(--text);
    }
    .modal-close {
      background: var(--surface2); border: 1px solid var(--border);
      color: var(--muted); width: 32px; height: 32px; border-radius: 9px;
      cursor: pointer; font-size: 16px; line-height: 1;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.15s;
    }
    .modal-close:hover { color: var(--text); border-color: rgba(255,255,255,0.15); }
    .modal-footer {
      display: flex; gap: 10px; justify-content: flex-end;
      margin-top: 24px; padding-top: 20px;
      border-top: 1px solid var(--border);
    }

    /* ── DELETE CONFIRM ─────────────────────── */
    .delete-confirm-overlay {
      display: none; position: fixed; inset: 0; z-index: 2000;
      background: rgba(0,0,0,0.7);
      backdrop-filter: blur(12px);
      align-items: center; justify-content: center;
    }
    .delete-confirm-overlay.open { display: flex; }
    .confirm-box {
      background: var(--surface);
      border: 1px solid rgba(255,77,109,0.25);
      border-radius: 20px;
      padding: 36px 28px;
      max-width: 340px; width: 100%;
      text-align: center;
      box-shadow: 0 24px 60px rgba(0,0,0,0.5);
      animation: modalIn 0.2s ease;
    }
    .confirm-icon { font-size: 40px; margin-bottom: 16px; }
    .confirm-title { font-family: var(--font-head); font-size: 18px; font-weight: 700; margin-bottom: 8px; }
    .confirm-sub { font-size: 13.5px; color: var(--muted); margin-bottom: 28px; }
    .confirm-btns { display: flex; gap: 10px; justify-content: center; }

    /* ── DIVIDER ────────────────────────────── */
    .section-divider {
      height: 1px; background: var(--border);
      margin: 40px 0;
    }

    /* ── EMPTY STATE ────────────────────────── */
    .empty-state {
      text-align: center; padding: 48px 24px;
      color: var(--muted);
    }
    .empty-icon { font-size: 36px; margin-bottom: 12px; }
    .empty-text { font-size: 14px; }

    @media (max-width: 600px) {
      .main-wrap { padding: 24px 14px 60px; }
      .card { padding: 20px 16px; }
      .navbar { padding: 0 16px; }
      .nav-links { display: none; }
    }
  </style>
</head>
<body>

<!-- ── TOAST AREA ──────────────────────────────────── -->
<div class="toast-area" id="toastArea">
<?php if($insert): ?>
  <div class="toast-msg" id="toastInsert">
    <span class="toast-dot"></span>
    Note added successfully ✓
    <button class="toast-close" onclick="this.parentElement.remove()">×</button>
  </div>
<?php endif; ?>
<?php if($update): ?>
  <div class="toast-msg" id="toastUpdate">
    <span class="toast-dot"></span>
    Note updated successfully ✓
    <button class="toast-close" onclick="this.parentElement.remove()">×</button>
  </div>
<?php endif; ?>
<?php if($delete): ?>
  <div class="toast-msg danger" id="toastDelete">
    <span class="toast-dot"></span>
    Note deleted successfully
    <button class="toast-close" onclick="this.parentElement.remove()">×</button>
  </div>
<?php endif; ?>
</div>

<!-- ── NAVBAR ──────────────────────────────────────── -->
<nav class="navbar">
  <a class="navbar-brand" href="#">
    <div class="brand-icon">N</div>
    <span class="brand-name">iNotes</span>
  </a>
  <div class="nav-links">
    <a href="#" class="active">Home</a>
    <a href="#">About</a>
    <a href="#">Contact Us</a>
  </div>
</nav>

<!-- ── EDIT MODAL ─────────────────────────────────── -->
<div class="modal-overlay" id="editModal">
  <div class="modal-box">
    <div class="modal-header">
      <span class="modal-title">Edit Note</span>
      <button class="modal-close" id="modalCloseBtn">×</button>
    </div>
    <form action="/curd/index.php" method="POST">
      <input type="hidden" name="snoEdit" id="snoEdit">
      <div class="form-group">
        <label class="form-label" for="titleEdit">Note Title</label>
        <input type="text" class="form-control" id="titleEdit" name="titleEdit" placeholder="Enter title…">
      </div>
      <div class="form-group">
        <label class="form-label" for="descriptionEdit">Description</label>
        <textarea class="form-control" id="descriptionEdit" name="descriptionEdit" rows="4" placeholder="What's on your mind…"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="modalCancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- ── DELETE CONFIRM MODAL ───────────────────────── -->
<div class="delete-confirm-overlay" id="deleteConfirm">
  <div class="confirm-box">
    <div class="confirm-icon">🗑️</div>
    <div class="confirm-title">Delete this note?</div>
    <div class="confirm-sub">This action cannot be undone.</div>
    <div class="confirm-btns">
      <button class="btn btn-secondary" id="confirmCancelBtn">Cancel</button>
      <a class="btn btn-danger" id="confirmDeleteBtn" href="#">Delete</a>
    </div>
  </div>
</div>

<!-- ── MAIN CONTENT ───────────────────────────────── -->
<div class="main-wrap">

  <!-- ADD NOTE FORM -->
  <div class="section-header">
    <div class="section-badge"></div>
    <h2 class="section-title">Add a New Note</h2>
  </div>
  <div class="card" style="margin-bottom: 40px;">
    <form action="/curd/index.php" method="POST">
      <div class="form-group">
        <label class="form-label" for="title">Note Title</label>
        <input type="text" class="form-control" id="title" name="title" placeholder="Give your note a title…">
      </div>
      <div class="form-group">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Write something…"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Note
      </button>
    </form>
  </div>

  <div class="section-divider"></div>

  <!-- NOTES TABLE -->
  <div class="section-header">
    <div class="section-badge" style="background: var(--accent2);"></div>
    <h2 class="section-title">Your Notes</h2>
  </div>
  <div class="table-wrap">
    <table id="myTable">
      <thead>
        <tr>
          <th>S.No</th>
          <th>Title</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sql = "SELECT * FROM `notes`";
          $result = mysqli_query($conn, $sql);
          $sno = 0;
          while($row = mysqli_fetch_assoc($result)){
            $sno++;
            echo "<tr>
              <td><span class='sno-badge'>" . $sno . "</span></td>
              <td class='td-title'>" . htmlspecialchars($row['title']) . "</td>
              <td class='td-desc'>" . htmlspecialchars($row['description']) . "</td>
              <td>
                <div class='actions'>
                  <button class='btn btn-sm btn-edit edit' id='" . $row['sno'] . "'>
                    <svg width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5'><path d='M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7'/><path d='M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z'/></svg>
                    Edit
                  </button>
                  <button class='btn btn-sm btn-danger delete' id='d" . $row['sno'] . "'>
                    <svg width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2.5'><polyline points='3 6 5 6 21 6'/><path d='M19 6l-1 14H6L5 6'/><path d='M10 11v6M14 11v6'/></svg>
                    Delete
                  </button>
                </div>
              </td>
            </tr>";
          }
        ?>
      </tbody>
    </table>
  </div>

</div><!-- /.main-wrap -->

<!-- ── SCRIPTS ────────────────────────────────────── -->
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function () {
    $('#myTable').DataTable();
  });

  // ── Auto-dismiss toasts ──────────────────────────
  setTimeout(() => {
    document.querySelectorAll('.toast-msg').forEach(el => {
      el.style.transition = 'opacity 0.4s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 400);
    });
  }, 3500);

  // ── Edit Modal ───────────────────────────────────
  const editModal    = document.getElementById('editModal');
  const closeModal   = () => editModal.classList.remove('open');

  document.getElementById('modalCloseBtn').addEventListener('click', closeModal);
  document.getElementById('modalCancelBtn').addEventListener('click', closeModal);
  editModal.addEventListener('click', (e) => { if (e.target === editModal) closeModal(); });

  document.querySelectorAll('.edit').forEach((element) => {
    element.addEventListener("click", (e) => {
      const tr          = e.target.closest('tr');
      const tds         = tr.getElementsByTagName("td");
      const title       = tds[1].innerText;
      const description = tds[2].innerText;
      document.getElementById('titleEdit').value       = title;
      document.getElementById('descriptionEdit').value = description;
      document.getElementById('snoEdit').value         = e.target.closest('button').id;
      editModal.classList.add('open');
    });
  });

  // ── Delete Confirm Modal ─────────────────────────
  const deleteOverlay = document.getElementById('deleteConfirm');
  const confirmBtn    = document.getElementById('confirmDeleteBtn');

  document.getElementById('confirmCancelBtn').addEventListener('click', () => deleteOverlay.classList.remove('open'));
  deleteOverlay.addEventListener('click', (e) => { if (e.target === deleteOverlay) deleteOverlay.classList.remove('open'); });

  document.querySelectorAll('.delete').forEach((element) => {
    element.addEventListener("click", (e) => {
      const sno = e.target.closest('button').id.substr(1);
      confirmBtn.href = `/curd/index.php?delete=${sno}`;
      deleteOverlay.classList.add('open');
    });
  });
</script>
</body>
</html>