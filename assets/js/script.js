$(function () {
    const API = 'api/students.php';
    let currentPage = 1;
    let searchTerm = '';
    let searchTimer = null;

    loadStudents();

    // ----- AJAX SEARCH (debounced) -----
    $('#searchBox').on('input', function () {
        clearTimeout(searchTimer);
        const val = $(this).val();
        searchTimer = setTimeout(function () {
            searchTerm = val;
            currentPage = 1;
            loadStudents();
        }, 350);
    });

    // ----- READ (list + search + pagination) -----
    function loadStudents() {
        $.ajax({
            url: API,
            method: 'GET',
            data: { search: searchTerm, page: currentPage },
            dataType: 'json',
            success: function (res) {
                renderRows(res.data || []);
                renderPagination(res.page, res.totalPages);
            },
            error: function () {
                alert('Failed to load students.');
            }
        });
    }

    function renderRows(rows) {
        const $tbody = $('#studentTable tbody').empty();

        if (rows.length === 0) {
            $tbody.append('<tr><td colspan="5" class="empty">No students found.</td></tr>');
            return;
        }

        rows.forEach(function (row) {
            const photo = row.photo
                ? `<img src="${row.photo}" class="thumb">`
                : `<div class="thumb thumb-placeholder">${row.name.charAt(0).toUpperCase()}</div>`;

            $tbody.append(`
                <tr data-id="${row.id}">
                    <td>${photo}</td>
                    <td>${escapeHtml(row.name)}</td>
                    <td>${escapeHtml(row.email)}</td>
                    <td>${escapeHtml(row.course || '')}</td>
                    <td>
                        <button class="btn btn-sm btn-edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Delete</button>
                    </td>
                </tr>
            `);
        });
    }

    function renderPagination(page, totalPages) {
        const $p = $('#pagination').empty();
        if (totalPages <= 1) return;

        for (let i = 1; i <= totalPages; i++) {
            const active = i === page ? 'active' : '';
            $p.append(`<button class="page-btn ${active}" data-page="${i}">${i}</button>`);
        }
    }

    $('#pagination').on('click', '.page-btn', function () {
        currentPage = parseInt($(this).data('page'), 10);
        loadStudents();
    });

    function escapeHtml(str) {
        return $('<div>').text(str).html();
    }

    // ----- MODAL open/close -----
    $('#btnAdd').on('click', function () {
        resetForm();
        $('#modalTitle').text('Add Student');
        $('#studentModal').removeClass('hidden');
    });

    $('#btnCancel').on('click', closeModal);

    function closeModal() {
        $('#studentModal').addClass('hidden');
        resetForm();
    }

    function resetForm() {
        $('#studentForm')[0].reset();
        $('#studentId').val('');
        $('#formError').addClass('hidden').text('');
        $('#photoPreview').addClass('hidden').attr('src', '');
    }

    // ----- CREATE / UPDATE (multipart, for image upload) -----
    $('#studentForm').on('submit', function (e) {
        e.preventDefault();

        const id = $('#studentId').val();
        const formData = new FormData(this);
        formData.append('action', id ? 'update' : 'create');

        if (!$('#name').val().trim() || !$('#email').val().trim()) {
            $('#formError').removeClass('hidden').text('Name and email are required.');
            return;
        }

        $.ajax({
            url: API,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    closeModal();
                    loadStudents();
                } else {
                    $('#formError').removeClass('hidden').text(res.message || 'Something went wrong.');
                }
            },
            error: function () {
                $('#formError').removeClass('hidden').text('Request failed.');
            }
        });
    });

    // ----- EDIT (populate form) -----
    $('#studentTable').on('click', '.btn-edit', function () {
        const id = $(this).data('id');

        $.ajax({
            url: API,
            method: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function (res) {
                if (res.success && res.data) {
                    $('#studentId').val(res.data.id);
                    $('#name').val(res.data.name);
                    $('#email').val(res.data.email);
                    $('#course').val(res.data.course);
                    if (res.data.photo) {
                        $('#photoPreview').removeClass('hidden').attr('src', res.data.photo);
                    }
                    $('#modalTitle').text('Edit Student');
                    $('#studentModal').removeClass('hidden');
                }
            }
        });
    });

    // ----- DELETE -----
    $('#studentTable').on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        if (!confirm('Delete this student?')) return;

        $.ajax({
            url: API,
            method: 'POST',
            data: { action: 'delete', id: id },
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    loadStudents();
                } else {
                    alert(res.message || 'Delete failed.');
                }
            }
        });
    });
});
