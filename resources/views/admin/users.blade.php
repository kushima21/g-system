@extends('layouts.default')
@vite(['resources/css/user.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

@section('content')

<!-- MODAL -->
<div class="users-modal-main-container" id="userModal" style="display: none;">
    <div class="modal-container-box">
        <h2 class="modal-header">Update User</h2>
        <hr>
        <h2 class="s-header">Account Information</h2>
        <p class="text-update">Review and update your personal information below.</p>

        <div class="form-main-container">
            <div class="form-box">
                <form method="POST" action="{{ route('user.edit') }}">
                    @csrf

                    <!-- School ID -->
                    <div class="profile-info">
                        <label for="modal_studentID">School ID</label>
                        <input type="number" name="user_id" id="modal_studentID">
                    </div>

                    <!-- Name -->
                    <div class="profile-info">
                        <label for="modal_name">Name</label>
                        <input type="text" name="name" id="modal_name">
                    </div>

                    <!-- Gender -->
                    <div class="profile-info">
                        <label for="modal_gender">Gender</label>
                        <select name="gender" id="modal_gender">
                            <option value=""></option>
                            <option value="female">FEMALE</option>
                            <option value="male">MALE</option>
                        </select>
                    </div>

                    <!-- Email -->
                    <div class="profile-info">
                        <label for="modal_email">Email</label>
                        <input type="email" name="email" id="modal_email" readonly>
                    </div>

                    <!-- Department -->
                    <div class="profile-info">
                        <label for="modal_department">Department</label>
                        <select name="department" id="modal_department">
                            <option value=""></option>
                            <option value="Bachelor of Science in Computer Science">Bachelor of Science in Computer Science</option>
                            <option value="Bachelor of Science in Business Administration">Bachelor of Science in Business Administration</option>
                            <option value="Bachelor of Science in Criminology">Bachelor of Science in Criminology</option>
                            <option value="Bachelor of Arts in English Language Studies">Bachelor of Arts in English Language Studies</option>
                            <option value="Bachelor of Science in Social Work">Bachelor of Science in Social Work</option>
                            <option value="Bachelor of Science in Education">Bachelor of Science in Education</option>
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="profile-info">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" placeholder="Leave blank if no change">
                    </div>

                    <!-- Roles -->
                    <div class="profile-info">
                        <label for="modal_roles">Roles</label>
                        <div class="role-box" id="roleBox">
                            <input type="text" placeholder="Select roles..." readonly>
                            <div class="role-dropdown" id="roleDropdown">
                                <div data-role="student">Student</div>
                                <div data-role="instructor">Instructor</div>
                                <div data-role="dean">Dean</div>
                                <div data-role="registrar">Registrar</div>
                                <div data-role="admin">Admin</div>
                            </div>
                        </div>
                        <input type="hidden" name="roles" id="modal_roles">
                    </div>

                    <!-- Buttons -->
                    <div class="profileBtn">
                        <button type="submit" class="updateBtn">Update</button>
                        <button type="button" class="closeBtn">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- USERS TABLE -->
<div class="users-main-container">

        {{-- Fixed Header --}}
        <div class="fixed-header">
            {{-- Breadcrumb --}}
            <div class="breadcrumb-section">
                <span>Admin</span> <span>></span> <span>Manage</span> <span>></span> <span>Users</span>
            </div>
        </div>

    <h2 class="my-header">Users</h2>

    <div class="search-bar">
        <input type="text" name="searchUser" id="searchUser" placeholder="Quick Search...">
    </div>

    <div class="user-wrapper-container">
        <table class="user-table-container">
            <thead>
                <tr>
                    <th>School ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Roles</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->studentID }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->department }}</td>
                        <td>
                            <div style="display:flex; gap:5px;">
                                @foreach(explode(',', $user->role) as $role)
                                    @php
                                        $role = trim($role);
                                        $colors = ['student'=>'green','instructor'=>'orange','dean'=>'red','registrar'=>'violet','admin'=>'black'];
                                    @endphp
                                    <span class="role-dot" style="background:{{ $colors[$role] ?? 'gray' }}" data-role="{{ ucfirst($role) }}"></span>
                                @endforeach
                            </div>
                        </td>
                        <td>
                            <!-- Edit Button -->
                            <i class="bi bi-pencil-square editUserBtn"
                               data-id="{{ $user->studentID }}"
                               data-name="{{ $user->name }}"
                               data-email="{{ $user->email }}"
                               data-gender="{{ $user->gender }}"
                               data-department="{{ $user->department }}"
                               data-role="{{ $user->role }}">
                            </i>

                            <!-- Delete Button -->
                            <form action="{{ route('user.destroy') }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="user_id" value="{{ $user->studentID }}">
                                <button type="submit" style="border:none; background:none; cursor:pointer;">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Roles Dropdown Script -->
<script>
const roleBox = document.getElementById('roleBox');
const roleInput = roleBox.querySelector('input');
const roleDropdown = document.getElementById('roleDropdown');
const hiddenInput = document.getElementById('modal_roles');
let selectedRoles = [];
const uniqueRoles = ["Instructor", "Dean", "Registrar", "Admin"];

// Toggle dropdown
roleBox.addEventListener('click', () => {
    roleDropdown.style.display = roleDropdown.style.display === 'block' ? 'none' : 'block';
});

// Populate modal on edit
document.querySelectorAll('.editUserBtn').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const email = this.dataset.email;
        const gender = this.dataset.gender;
        const department = this.dataset.department;
        const role = this.dataset.role;

        document.getElementById('modal_studentID').value = id;
        document.getElementById('modal_name').value = name;
        document.getElementById('modal_email').value = email;
        document.getElementById('modal_gender').value = gender;
        document.getElementById('modal_department').value = department;

        selectedRoles = role.split(',').map(r => r.trim());
        hiddenInput.value = selectedRoles.join(',');
        roleBox.querySelectorAll('.role-tag').forEach(t => t.remove());

        selectedRoles.forEach(roleName => {
            const tag = document.createElement('div');
            tag.className = 'role-tag';
            tag.innerHTML = `${roleName} <span>&times;</span>`;
            roleBox.insertBefore(tag, roleInput);
            tag.querySelector('span').addEventListener('click', e => {
                e.stopPropagation();
                tag.remove();
                selectedRoles = selectedRoles.filter(r => r !== roleName);
                hiddenInput.value = selectedRoles.join(',');
                roleInput.value = selectedRoles.join(', ');
            });
        });

        roleInput.value = selectedRoles.join(', ');
        document.getElementById('userModal').style.display = 'flex';
    });
});

// Close modal
document.querySelector('#userModal .closeBtn').addEventListener('click', () => {
    document.getElementById('userModal').style.display = 'none';
});

// Add role from dropdown
roleDropdown.querySelectorAll('div').forEach(role => {
    role.addEventListener('click', () => {
        const roleName = role.dataset.role;
        if (uniqueRoles.includes(roleName) && selectedRoles.includes(roleName)) return;
        if (!selectedRoles.includes(roleName)) {
            selectedRoles.push(roleName);
            const tag = document.createElement('div');
            tag.className = 'role-tag';
            tag.innerHTML = `${roleName} <span>&times;</span>`;
            roleBox.insertBefore(tag, roleInput);
            tag.querySelector('span').addEventListener('click', e => {
                e.stopPropagation();
                tag.remove();
                selectedRoles = selectedRoles.filter(r => r !== roleName);
                hiddenInput.value = selectedRoles.join(',');
                roleInput.value = selectedRoles.join(', ');
            });
            hiddenInput.value = selectedRoles.join(',');
            roleInput.value = selectedRoles.join(', ');
        }
    });
});

// Close dropdown if clicked outside
document.addEventListener('click', e => {
    if (!roleBox.contains(e.target)) roleDropdown.style.display = 'none';
});
</script>

@endsection
