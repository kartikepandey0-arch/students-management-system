<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard — Student Management System</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Student Management System</h1>
        <div class="header-right">
            <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </header>

    <div class="toolbar">
        <input type="text" id="searchBox" placeholder="Search by name, email or course...">
        <button id="btnAdd" class="btn btn-primary">+ Add Student</button>
    </div>

    <table id="studentTable">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody><!-- filled by AJAX --></tbody>
    </table>

    <div id="pagination" class="pagination"></div>
</div>

<!-- Add / Edit Modal -->
<div id="studentModal" class="modal hidden">
    <div class="modal-content">
        <h2 id="modalTitle">Add Student</h2>
        <form id="studentForm" enctype="multipart/form-data">
            <input type="hidden" id="studentId" name="id">

            <label>Name
                <input type="text" id="name" name="name" required maxlength="150">
            </label>

            <label>Email
                <input type="email" id="email" name="email" required maxlength="150">
            </label>

            <label>Course
                <input type="text" id="course" name="course" maxlength="100">
            </label>

            <label>Photo
                <input type="file" id="photo" name="photo" accept="image/*">
            </label>
            <img id="photoPreview" class="photo-preview hidden" src="" alt="">

            <p id="formError" class="error hidden"></p>

            <div class="modal-actions">
                <button type="button" id="btnCancel" class="btn">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
