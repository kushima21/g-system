@extends('layouts.default')
@vite(['resources/css/students.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@section('content')
<div class="student-main-container">

    {{-- Fixed Header --}}
    <div class="fixed-header">
        <div class="breadcrumb-section">
            <span>Admin</span> <span>></span>
            <span>Manage</span> <span>></span>
            <span>Students Account</span>
        </div>
    </div>

    <h2 class="my-header">Students Account</h2>

    {{-- Student Modal --}}
    <div class="student-modal-container" id="studentModal" style="display:none;">
        <h3 class="student-header">Student Information</h3>

        {{-- Multiple Students Upload --}}
        <div class="multipleStudent">
            <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="studentFile" id="studentFile" accept=".csv, .xlsx">
                <button type="submit" class="uploadStudentsBtn">
                    <i class="fa-solid fa-file-arrow-up"></i> Upload
                </button>
            </form>
            <p class="aMp">Add Multiple Students</p>
        </div>

        <p class="csv-p">or add Student individually</p>

        {{-- Single Student Form --}}
        <div class="student-account-form-container">
            <form method="POST" action="{{ route('students.store') }}" id="studentForm">
                @csrf
                <input type="hidden" name="student_id" id="student_id">
                <div class="student-form-box-container">
                    <div class="form-info">
                        <label>First Name:</label>
                        <input type="text" name="fname" id="fname" placeholder="Enter Student First Name...">
                    </div>
                    <div class="form-info">
                        <label>Middle Name:</label>
                        <input type="text" name="mname" id="mname" placeholder="Enter Student Middle Name...">
                    </div>
                    <div class="form-info">
                        <label>Last Name:</label>
                        <input type="text" name="lname" id="lname" placeholder="Enter Student Last Name...">
                    </div>
                    <div class="form-info">
                        <label>School ID:</label>
                        <input type="text" name="studentID" id="studentID" placeholder="Enter School ID...">
                    </div>
                    <div class="form-info">
                        <label>Department:</label>
                        <select name="department" id="department">
                            <option value="">Select Department</option>
                            <option value="Bachelor of Science in Computer Science">Bachelor of Science in Computer Science</option>
                            <option value="Bachelor of Business in Administration">Bachelor of Business in Administration</option>
                            <option value="Bachelor of Elementary Education">Bachelor of Elementary Education</option>
                            <option value="Bachelor of Secondary Education">Bachelor of Secondary Education</option>
                            <option value="Bachelor of Science in Social Studies">Bachelor of Science in Social Studies</option>
                            <option value="Bachelor of Arts in English Studies">Bachelor of Arts in English Studies</option>
                            <option value="Bachelor of Science in Criminology">Bachelor of Science in Criminology</option>
                        </select>
                    </div>
                    <div class="form-info">
                        <label>Abbreviation:</label>
                        <input type="text" name="abbreviation" id="abbreviation" readonly>
                    </div>
                    <div class="form-info">
                        <label>Gender:</label>
                        <select name="gender" id="gender">
                            <option value="">Select Gender</option>
                            <option value="MALE">MALE</option>
                            <option value="FEMALE">FEMALE</option>
                        </select>
                    </div>
                    <div class="form-info">
                        <label>Nationality:</label>
                        <input type="text" name="nationality" id="nationality" placeholder="Enter Nationality...">
                    </div>
                    <div class="form-info">
                        <label>Major:</label>
                        <select name="major" id="major">
                            <option value="">Select Major</option>
                            <option value="">N/A</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="English">English</option>
                            <option value="Finance Management">Financial Management</option>
                            <option value="Operations Management">Operations Management</option>
                        </select>
                    </div>
                    <div class="form-info">
                        <label>Batch Year:</label>
                        <input type="text" name="batch_year" id="batch_year" placeholder="Enter Batch Year...">
                    </div>
                    <div class="form-info">
                        <label>Email:</label>
                        <input type="text" name="email" id="email" placeholder="Enter Student Email...">
                    </div>
                    <div class="studentBtn">
                        <button type="submit" id="submitBtn">Submit</button>
                        <button type="button" id="closeModalBtn">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Quick Search --}}
    <div class="search-bar">
        <input type="text" name="searchUser" id="searchUser" placeholder="Quick Search...">
    </div>

    {{-- Students Table --}}
    <div class="student-table-wrapper-container">
        <div class="iconBtbn">
            <span class="fa-stack fa-2x iconBtn" id="openModalBtn">
                <i class="fa-solid fa-circle fa-stack-2x circle-bg"></i>
                <i class="fa-solid fa-book-open fa-stack-1x layers-icon"></i>
                <i class="fa-solid fa-plus fa-stack-1x plus-icon"></i>
            </span>
        </div>

        <table class="student-table-container">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Department</th>
                    <th>Curriculum</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $student->studentID }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ strtoupper($student->gender) }}</td>
                    <td>{{ $student->department }}</td>
                    <td>{{ $student->batch_year }}</td>
                    <td>
                        <i class="bi bi-pencil-square edit-student-btn" 
                           data-id="{{ $student->id }}"
                           data-fname="{{ $student->fname }}"
                           data-mname="{{ $student->mname }}"
                           data-lname="{{ $student->lname }}"
                           data-studentid="{{ $student->studentID }}"
                           data-department="{{ $student->department }}"
                           data-abbreviation="{{ $student->abbreviation }}"
                           data-gender="{{ $student->gender }}"
                           data-nationality="{{ $student->nationality }}"
                           data-major="{{ $student->major }}"
                           data-batch_year="{{ $student->batch_year }}"
                           data-email="{{ $student->email }}"
                        ></i>
                        <i class="bi bi-trash delete-student-btn" data-id="{{ $student->id }}"></i>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;">No students found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Department Abbreviation
    const departmentSelect = document.getElementById('department');
    const abbreviationInput = document.getElementById('abbreviation');
    const abbreviations = {
        "Bachelor of Science in Computer Science": "BSCS",
        "Bachelor of Business in Administration": "BSBA",
        "Bachelor of Elementary Education": "BEED",
        "Bachelor of Secondary Education": "BSED",
        "Bachelor of Science in Social Studies": "BSSW",
        "Bachelor of Arts in English Studies": "BAELS",
        "Bachelor of Science in Criminology": "BSCRIM"
    };
    departmentSelect.addEventListener('change', function () {
        abbreviationInput.value = abbreviations[this.value] || '';
    });

    // Modal Open/Close
    const openBtn = document.getElementById('openModalBtn');
    const closeBtn = document.getElementById('closeModalBtn');
    const modal = document.getElementById('studentModal');
    const form = document.getElementById('studentForm');
    const submitBtn = document.getElementById('submitBtn');

    openBtn.addEventListener('click', () => {
        form.reset();
        document.getElementById('student_id').value = '';
        submitBtn.textContent = 'Submit';
        form.action = "{{ route('students.store') }}";
        modal.style.display = 'block';
    });
    closeBtn.addEventListener('click', () => modal.style.display = 'none');

    // Edit student
    document.querySelectorAll('.edit-student-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            modal.style.display = 'block';
            submitBtn.textContent = 'Update';
            const id = btn.dataset.id;
            document.getElementById('student_id').value = id;
            form.action = `/students/${id}/update`; // make sure this route exists

            // populate form
            document.getElementById('fname').value = btn.dataset.fname;
            document.getElementById('mname').value = btn.dataset.mname;
            document.getElementById('lname').value = btn.dataset.lname;
            document.getElementById('studentID').value = btn.dataset.studentid;
            document.getElementById('department').value = btn.dataset.department;
            document.getElementById('abbreviation').value = btn.dataset.abbreviation;
            document.getElementById('gender').value = btn.dataset.gender;
            document.getElementById('nationality').value = btn.dataset.nationality;
            document.getElementById('major').value = btn.dataset.major;
            document.getElementById('batch_year').value = btn.dataset.batch_year;
            document.getElementById('email').value = btn.dataset.email;
        });
    });
});
</script>
@endsection
