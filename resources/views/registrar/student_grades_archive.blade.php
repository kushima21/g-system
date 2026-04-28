@extends('layouts.default')
@vite(['resources/css/student_grade_archive.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@section('content')
    {{-- =================== MODAL =================== --}}
    <div class="student-modal-m-container" style="display:none;">
        <div class="student-modal-box">
            <div class="header-box">
                <h2 class="student-header">Student Academic Records (Archived)</h2>
                <i class="bi bi-x-lg close-modal" style="cursor:pointer;"></i>
            </div>

            <p class="student-text">This section contains archived student academic records maintained for official purposes.</p>

            <div class="student-container-info">
                <span>Name:</span><span id="modal-name"></span>
                <span>Gender:</span><span id="modal-gender"></span>
                <span>Email:</span><span id="modal-email"></span>
                <span>Department:</span><span id="modal-department"></span>
            </div>
            <hr>
            <div class="student-grades-wrapper">
                <table class="student-table-grades">
                    <thead>
                        <tr>
                            <th>Instructor</th>
                            <th>Course No</th>
                            <th>Descriptive Title</th>
                            <th>Units</th>
                            <th>Final</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody id="modal-grades-body">
                        {{-- Dynamically populated --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- =================== MAIN CONTENT =================== --}}
    <div class="student-grades-archive-main-container">
        <div class="breadcrumb">
            <span>Admin</span>
            <span>></span>
            <span>Manage</span>
            <span>></span>
            <span>Student Grades Archived</span>
        </div>

        <h2 class="my-header">Student Grades Archived</h2>

        <div class="search-bar">
            <input type="text" name="searchUser" id="searchUser" placeholder="Quick Search...">
        </div>
        <hr>

        <div class="student-grades-wrapper-container">
            <table class="student-grades-table">
                <thead>
                    <tr>
                        <th>School ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
      @foreach($students as $student)
<tr>
    <td>{{ $student['studentID'] }}</td>
    <td>{{ $student['name'] }}</td>
    <td>{{ $student['gender'] }}</td>
    <td>{{ $student['email'] }}</td>
    <td>{{ $student['department'] }}</td>
    <td class="view-icon" data-student='@json($student)'>
        <i class="bi bi-eye"></i>
        <span class="tooltip-text">View</span>
    </td>
</tr>
@endforeach

                </tbody>
            </table>
        </div>
    </div>

    {{-- =================== SCRIPT =================== --}}
    <script>
        // Show modal and populate data
        document.querySelectorAll('.view-icon').forEach(td => {
            td.addEventListener('click', () => {
                const student = JSON.parse(td.dataset.student);

                // Populate student info
                document.getElementById('modal-name').innerText = student.name;
                document.getElementById('modal-gender').innerText = student.gender;
                document.getElementById('modal-email').innerText = student.email;
                document.getElementById('modal-department').innerText = student.department;

                // Populate grades
                const tbody = document.getElementById('modal-grades-body');
                tbody.innerHTML = '';
                student.grades.forEach(grade => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${grade.instructor}</td>
                        <td>${grade.course_no ?? grade.course_no}</td>
                        <td>${grade.descriptive_title}</td>
                        <td>${grade.units}</td>
                        <td>${grade.final}</td>
                        <td>${grade.remarks}</td>
                    `;
                    tbody.appendChild(tr);
                });

                // Show modal
                document.querySelector('.student-modal-m-container').style.display = 'flex';
            });
        });

        // Close modal
        document.querySelector('.close-modal').addEventListener('click', () => {
            document.querySelector('.student-modal-m-container').style.display = 'none';
        });

        // Optional: quick search
        document.getElementById('searchUser').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('.student-grades-table tbody tr').forEach(tr => {
                const name = tr.children[1].innerText.toLowerCase();
                const email = tr.children[3].innerText.toLowerCase();
                if(name.includes(filter) || email.includes(filter)) {
                    tr.style.display = '';
                } else {
                    tr.style.display = 'none';
                }
            });
        });
    </script>
@endsection
