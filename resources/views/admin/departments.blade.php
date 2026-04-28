@extends('layouts.default')
@vite(['resources/css/departments.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

@section('content')
<div class="departments-main-container">
    {{-- Fixed Header --}}
    <div class="fixed-header">
        {{-- Breadcrumb --}}
        <div class="breadcrumb-section">
            <span>Admin</span> <span>></span>
            <span>Manage</span> <span>></span>
            <span>Departments</span>
        </div>
    </div>

    <h2 class="my-header">Departments</h2>

    <div class="search-bar">
        <form method="" action="">
            <input type="text" name="searchUser" id="searchUser" placeholder="Quick Search...">
        </form>
    </div>

    {{-- Department Modal --}}
    <div class="department-modal-container" id="departmentModal">
        <h2 class="department-modal-header">Create New Department</h2>
        <div class="department-form-container">
            <form method="POST" action="{{ route('departments.store') }}" id="departmentForm">
                @csrf
                <input type="hidden" name="department_id" id="department_id">

                <div class="form-info">
                    <label for="department_code">Department Code:</label>
                    <input type="text" id="department_code" name="department_code" placeholder="Enter Department Code..." value="{{ old('department_code') }}">
                    @error('department_code')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-info">
                    <label for="department_name">Department Name:</label>
                    <input type="text" id="department_name" name="department_name" placeholder="Enter Department Name..." value="{{ old('department_name') }}">
                    @error('department_name')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="department-modalBtn">
                    <button type="submit" id="submitDeptBtn" name="submit">Create</button>
                    <button type="button" id="closeDeptModal">Close</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Departments Table --}}
    <div class="departments-wrapper-container">
        <div class="iconBtbn">
            <span class="fa-stack fa-2x iconBtn">
                <i class="fa-solid fa-circle fa-stack-2x circle-bg"></i>
                <i class="fa-solid fa-book-open fa-stack-1x layers-icon"></i>
                <i class="fa-solid fa-plus fa-stack-1x plus-icon"></i>
            </span>
        </div>

        <table class="departments-table-container">
            <thead>
                <tr>
                    <th>Department Code</th>
                    <th>Department Name</th>
                    <th>Create At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $department)
                    <tr>
                        <td>{{ $department->code ?? $department->department_code }}</td>
                        <td>{{ $department->department_name ?? $department->name }}</td>
                        <td>{{ $department->created_at->format('Y-m-d') }}</td>
                        <td>
                            <i class="bi bi-pencil-square edit-dept-btn" 
                               title="Edit"
                               data-id="{{ $department->id }}"
                               data-code="{{ $department->code ?? $department->department_code }}"
                               data-name="{{ $department->department_name ?? $department->name }}">
                            </i>
                            <i class="bi bi-trash" title="Delete"></i>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">No departments found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
const openBtn = document.querySelector('.iconBtn'); // For new
const modal = document.getElementById('departmentModal');
const closeBtn = document.getElementById('closeDeptModal');

const form = document.getElementById('departmentForm');
const submitBtn = document.getElementById('submitDeptBtn');
const deptIdInput = document.getElementById('department_id');
const codeInput = document.getElementById('department_code');
const nameInput = document.getElementById('department_name');

// OPEN NEW DEPT MODAL
openBtn.addEventListener('click', () => {
    modal.style.display = 'block';
    form.action = "{{ route('departments.store') }}";
    submitBtn.textContent = 'Create';
    deptIdInput.value = '';
    codeInput.value = '';
    nameInput.value = '';
});

// CLOSE MODAL
closeBtn.addEventListener('click', () => modal.style.display = 'none');
modal.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });

// OPEN EDIT DEPT MODAL
document.querySelectorAll('.edit-dept-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const code = btn.dataset.code;
        const name = btn.dataset.name;

        deptIdInput.value = id;
        codeInput.value = code;
        nameInput.value = name;

        submitBtn.textContent = 'Update';
        form.action = `/departments/${id}/update`; // Route for update
        modal.style.display = 'block';
    });
});
</script>
@endsection
