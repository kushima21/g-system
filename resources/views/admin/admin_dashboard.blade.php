@extends('layouts.default')

<title>@yield('title', 'CKCM Grading | Admin')</title>

@section('content')
    @if(Auth::check() && str_contains(Auth::user()->role, 'admin'))
        <div class="dashboard">


            <!-- Header -->
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
            </div>

            <style>
                .admin-header h1 {
                    color: var(--ckcm-color4);
                    font-size: 2rem;
                    font-weight: 600;
                }
            </style>

            <!-- Departments Section -->
            <div style="display:flex;justify-content: space-between; align-items: center; flex-direction: row;">
                <h2 style="color: var(--color1)">Departments</h2>
                <button class="custom-btn-primary" onclick="openModal()">
                    <i class="fa-solid fa-plus"></i> Add New Department
                </button>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success" style="font-size:1.5rem;">
                    {{ session()->get('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" style="font-size:1.5rem;">
                    {{ session()->get('error') }}
                </div>
            @endif

            <!-- Departments Grid -->
            <div class="departments-grid">
                @forelse ($departments as $department)
                    <div class="department-card">
                        <div class="department-icon">
                            <i class="fa fa-building"></i>
                        </div>
                        <div class="department-name">{{ $department->department_name }}</div>
                        <form action="{{ route('admin.delete_department', $department->id) }}" method="POST"
                            style="position:absolute;top:10px;right:10px;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="delete-btn" onclick="confirmDeletion('{{ $department->id }}')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div style="color: #888; font-style: italic;">No departments found.</div>
                @endforelse
            </div>

            <!-- Add Department Modal -->
            <div class="modal" id="addDepartmentModal" style="display: none;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Add New Department</h2>
                        <button class="custom-close-modal" onclick="closeModal()">×</button>
                    </div>
                    <form action="{{ route('admin.add_department') }}" method="POST">
                        @csrf
                        <div class="info-container">
                            <label for="department_name">Department Name:</label>
                            <input type="text" id="department_name" name="department_name" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="save-btn">Add Department</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Password Confirmation Modal -->
            <div class="modal" id="passwordModal" style="display: none;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Confirm Deletion</h2>
                        <button class="custom-close-modal" onclick="closePasswordModal()">×</button>
                    </div>
                    <form id="deleteDepartmentForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="info-container">
                            <label for="admin_password">Enter your password to confirm:</label>
                            <input type="password" id="admin_password" name="admin_password" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="save-btn">Delete Department</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Archive Sections -->
            <div class="archive_grades_and_quizzes_score_container">
                <div class="archive-section">
                    <h2>Archived Quizzes & Scores</h2>
                    <input type="text" class="archive-search" id="quizSearch"
                        placeholder="Search by Student ID, Subject Code, or Class ID..."
                        onkeyup="filterArchiveTable('quizSearch', 'quizTable')">
                    <div class="archive-table-container">
                        <table class="archive-table" id="quizTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Class ID</th>
                                    <th>Subject Code</th>
                                    <th>Student ID</th>
                                    <th>Periodic Term</th>
                                    <th>Quiz %</th>
                                    <th>Quiz Score</th>
                                    <th>Attendance %</th>
                                    <th>Assignment %</th>
                                    <th>Exam %</th>
                                    <th>Academic Period</th>
                                    <th>Academic Year</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($archivedQuizzes as $quiz)
                                    <tr>
                                        <td>{{ $quiz->id }}</td>
                                        <td>{{ $quiz->classID }}</td>
                                        <td>{{ $quiz->subject_code }}</td>
                                        <td>{{ $quiz->studentID }}</td>
                                        <td>{{ $quiz->periodic_term }}</td>
                                        <td>{{ $quiz->quiz_percentage }}</td>
                                        <td>{{ $quiz->quiz_total_score }}</td>
                                        <td>{{ $quiz->attendance_percentage }}</td>
                                        <td>{{ $quiz->assignment_percentage }}</td>
                                        <td>{{ $quiz->exam_percentage }}</td>
                                        <td>{{ $quiz->academic_period }}</td>
                                        <td>{{ $quiz->academic_year }}</td>
                                        <td>
                                            <form action="{{ route('admin.delete_archived_quiz', $quiz->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" style="text-align:center;">No archived quizzes/scores found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="archive-section">
                    <h2>Archived Final Grades</h2>
                    <input type="text" class="archive-search" id="finalGradeSearch"
                        placeholder="Search by Student ID, Name, Subject Code, or Class ID..."
                        onkeyup="filterArchiveTable('finalGradeSearch', 'finalGradeTable')">
                    <div class="archive-table-container">
                        <table class="archive-table" id="finalGradeTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Class ID</th>
                                    <th>Subject Code</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Prelim</th>
                                    <th>Midterm</th>
                                    <th>Semi-Finals</th>
                                    <th>Final</th>
                                    <th>Remarks</th>
                                    <th>Academic Period</th>
                                    <th>Academic Year</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($archivedFinalGrades as $grade)
                                    <tr>
                                        <td>{{ $grade->id }}</td>
                                        <td>{{ $grade->classID }}</td>
                                        <td>{{ $grade->subject_code }}</td>
                                        <td>{{ $grade->studentID }}</td>
                                        <td>{{ $grade->name }}</td>
                                        <td>{{ $grade->prelim }}</td>
                                        <td>{{ $grade->midterm }}</td>
                                        <td>{{ $grade->semi_finals }}</td>
                                        <td>{{ $grade->final }}</td>
                                        <td>{{ $grade->remarks }}</td>
                                        <td>{{ $grade->academic_period }}</td>
                                        <td>{{ $grade->academic_year }}</td>
                                        <td>
                                            <form action="{{ route('admin.delete_archived_final_grade', $grade->id) }}"
                                                method="POST" onsubmit="return confirm('Delete this record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" style="text-align:center;">No archived final grades found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Unlock Archive Section -->
            <div id="archiveLockOverlay"
                style="display: flex; align-items: center; justify-content: center; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(24,31,42,0.97); z-index:10000;">
                <form id="archiveUnlockForm"
                    style="background:#232b3b; padding:32px 28px; border-radius:10px; box-shadow:0 2px 16px #0008; min-width:320px;"
                    onsubmit="return unlockArchiveSection();">
                    <h2 style="color:var(--ckcm-color4); margin-bottom:18px;">Enter Password</h2>

                    <input style="border: 1px solid var(--color7); padding: 10px ;" type="password" id="archivePassword"
                        class="archive-search" placeholder="Password" required style="margin-bottom:18px;">
                    <div id="archiveLockError" style="color:#e74c3c; margin-bottom:10px; display:none;">Incorrect password.
                    </div>
                    <button type="submit" class="custom-btn-primary" style="width:100%;"><i class="fa-solid fa-unlock"></i>
                        Unlock</button>

                    <p style="color:var(--color4) ;font-size: 0.9rem; margin-top: 10px; width: 320px; text-align: justify;">
                        For security reasons, access to the admin section is password-protected. Only authorized personnel are
                        permitted to unlock this section.
                        If you encounter any issues or require access, please contact the system administrator or developer for
                        assistance.
                    </p>
                    <br>
                    <div style="text-align:center;">
                        <a style="font-size:1.2rem; color: var(--ckcm-color4); text-decoration:none;"
                            href="{{ route('index') }}"><i class="fa-solid fa-person-walking-arrow-loop-left"></i> Return</a>
                    </div>
                </form>
            </div>

            <!-- Scripts -->
            <script>
                function openModal() {
                    const modal = document.getElementById('addDepartmentModal');
                    modal.style.display = 'flex';
                }

                function closeModal() {
                    const modal = document.getElementById('addDepartmentModal');
                    modal.style.display = 'none';
                }

                function confirmDeletion(departmentId) {
                    const passwordModal = document.getElementById('passwordModal');
                    passwordModal.style.display = 'flex';
                    const form = document.getElementById('deleteDepartmentForm');
                    form.action = '/admin/department/' + departmentId;
                }

                function closePasswordModal() {
                    const modal = document.getElementById('passwordModal');
                    modal.style.display = 'none';
                }

                window.onclick = function (event) {
                    const addModal = document.getElementById('addDepartmentModal');
                    if (event.target === addModal) {
                        addModal.style.display = 'none';
                    }
                    const passwordModal = document.getElementById('passwordModal');
                    if (event.target === passwordModal) {
                        passwordModal.style.display = 'none';
                    }
                }

                function filterArchiveTable(inputId, tableId) {
                    const input = document.getElementById(inputId);
                    const filter = input.value.toLowerCase();
                    const table = document.getElementById(tableId);
                    const trs = table.getElementsByTagName("tr");
                    for (let i = 1; i < trs.length; i++) { // skip header row
                        let show = false;
                        const tds = trs[i].getElementsByTagName("td");
                        for (let j = 0; j < tds.length - 1; j++) { // skip action column
                            if (tds[j] && tds[j].innerText.toLowerCase().indexOf(filter) > -1) {
                                show = true;
                                break;
                            }
                        }
                        trs[i].style.display = show ? "" : "none";
                    }
                }

                function unlockArchiveSection() {
                    const password = document.getElementById('archivePassword').value;
                    const errorDiv = document.getElementById('archiveLockError');
                    errorDiv.style.display = 'none';

                    fetch("{{ route('admin.verify_archive_password') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ password: password })
                    })
                        .then(response => {
                            if (!response.ok) throw new Error();
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                document.getElementById('archiveLockOverlay').style.display = 'none';
                            } else {
                                errorDiv.style.display = 'block';
                            }
                        })
                        .catch(() => {
                            errorDiv.style.display = 'block';
                        });

                    return false; // Prevent form submission
                }
            </script>

            <!-- Styles -->
            <style>
                .custom-btn-primary {
                    color: white;
                    border: none;
                    padding: 8px 12px;
                    border-radius: 4px;
                    cursor: pointer;
                }

                .custom-btn-secondary {
                    background-color: #6c757d;
                    color: white;
                    border: none;
                    padding: 8px 12px;
                    border-radius: 4px;
                    cursor: pointer;
                }

                .custom-btn-primary:hover {
                    color: var(--ckcm-color4);
                    background: var(--ckcm-color1);
                    transform: translateY(-2px);
                }

                .custom-btn-secondary:hover {
                    background-color: #5a6268;
                }

                .departments-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                    gap: 18px;
                    margin-bottom: 20px;
                    margin-top: 10px;
                }

                .department-card {
                    background: #181f2a;
                    border-radius: 10px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.10);
                    padding: 24px 18px 18px 18px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    transition: box-shadow 0.2s, transform 0.2s;
                    border: 1px solid #232b3b;
                    position: relative;
                }

                .department-card:hover {
                    box-shadow: 0 6px 24px rgba(255, 123, 0, 0.1);
                    transform: translateY(-3px) scale(1.03);
                    border-color: var(--ckcm-color4);
                }

                .department-icon {
                    font-size: 2.2rem;
                    color: var(--ckcm-color4);
                    margin-bottom: 10px;
                }

                .department-name {
                    font-size: 1.1rem;
                    font-weight: 600;
                    color: #fff;
                    text-align: center;
                    letter-spacing: 0.5px;
                    word-break: break-word;
                }

                .dashboard {
                    padding: 10px;
                }

                .archive-section {
                    margin-bottom: 32px;
                    background: #181f2a;
                    padding: 18px;
                    border-radius: 10px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                }

                .archive-section h2 {
                    color: var(--ckcm-color4);
                    margin-bottom: 10px;
                }

                .archive-table {
                    width: 100%;
                    border-collapse: collapse;
                    background: #232b3b;
                    color: #fff;
                    font-size: 0.95rem;
                }

                .archive-table th,
                .archive-table td {
                    border: 1px solid #2d3748;
                    padding: 6px 8px;
                    text-align: center;
                }

                .archive-table th {
                    background: #232b3b;
                    color: var(--ckcm-color4);
                }

                .archive-table tr:nth-child(even) {
                    background: #202736;
                }

                .delete-btn {
                    background: #e74c3c;
                    color: #fff;
                    border: none;
                    padding: 4px 10px;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 0.95rem;
                }

                .delete-btn:hover {
                    background: #c0392b;
                }

                .archive-table-container {
                    max-height: 350px;
                    overflow-y: auto;
                    border-radius: 8px;
                    margin-bottom: 10px;
                }

                .archive-search {
                    width: 100%;
                    margin-bottom: 10px;
                    padding: 6px 10px;
                    border-radius: 4px;
                    border: 1px solid #232b3b;
                    background: #202736;
                    color: #fff;
                    font-size: 1rem;
                }

                .archive-search:focus {
                    outline: 1px solid var(--ckcm-color4);
                }
            </style>

            <!-- FontAwesome CDN for icons (if not already included) -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        </div>
    @endif
@endsection





<!-- Full-screen Loader -->
<div id="loadingScreen" style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--ckcm-color1);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;">
    <div class="loader"></div>
</div>

<!-- CSS Loader Animation -->
<style>
    .loader {
        background: var(--ckcm-color1);
        border: 5px solid #f3f3f3;
        border-top: 5px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>


<!-- JavaScript to Hide Loader -->
<script>
    window.onload = function () {
        setTimeout(function () {
            document.getElementById('loadingScreen').style.display = 'none';
        }, 1000);
    };
</script>