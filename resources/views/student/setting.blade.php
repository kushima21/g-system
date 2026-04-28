@extends('layouts.default')

@vite(['resources/css/setting.css', 'resources/js/app.js'])

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<meta name="csrf-token" content="{{ csrf_token() }}">

@section('content')

<div class="main-setting-container">
    <div class="main-box-container">
        <div class="left-right-box">

            <!-- LEFT SIDE -->
            <div class="setting-header-box">
                <h2>Settings</h2>
            </div>

            <div class="info-container-box" id="accountBtn">
                <i class="fa-solid fa-gear"></i>
                <div class="info-para">
                    <h2>Account</h2>
                    <p>
                        Manage your account settings, update your personal details,
                        and keep your account secure.
                    </p>
                </div>
            </div>

            <div class="info-container-box" id="securityBtn">
                <i class="fa-solid fa-key"></i>
                <div class="info-para">
                    <h2>Security</h2>
                    <p>
                        Manage your account security settings, update your password,
                        and control your privacy preferences.
                    </p>
                </div>
            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="right-container-box">

            <h2 class="right-header">Account</h2>

            <h3 class="profile-header">Profile</h3>
            <p class="profile-text">
                Update your personal details and keep your profile information up to date.
            </p>

            <div class="profile-form-container">
                <div class="profile-form-box">
                    <form method="" action="">

                        <div class="profile-info">
                            <label for="first_name">First Name</label>
                            <input type="text" name="fname" value="{{ $student->fname ?? '' }}">
                        </div>

                        <div class="profile-info">
                            <label for="last_name">Middle Name</label>
                            <input type="text" id="lname" name="lname"  value="{{ $student->mname ?? '' }}">
                        </div>

                        <div class="profile-info">
                            <label for="middle_name">Last Name</label>
                            <input type="text" id="lname" name="lname"  value="{{ $student->lname ?? '' }}">
                        </div>

                        <div class="profile-info">
                            <label for="suffix">Suffix</label>
                            <select name="suffix">
                                <option value="">N/A</option>
                                <option value="Jr.">Jr.</option>
                                <option value="Sr.">Sr.</option>
                                <option value="I">I</option>
                                <option value="II">II</option>
                                <option value="III">III</option>
                                <option value="IV">IV</option>
                                <option value="V">V</option>
                            </select>
                        </div>

                        <div class="profile-info">
                            <label>Gender</label>
                            <select name="">
                                <option value=""> {{ $student->gender ?? '' }}</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="profile-info">
                            <label for="nationality">Nationality</label>
                            <input type="text" id="nationality" name="nationality" value="{{ $student->nationality ?? '' }}" >
                        </div>

                        <div class="academic-profile">
                            <h3 class="personal-header">Academic Profile</h3>
                            <p class="personal-subtext">
                                Details about your school, program, and academic background.
                            </p>
                        </div>

                        <div class="profile-info"></div>

                        <div class="profile-info">
                            <label for="studentID">School ID</label>
                            <input type="text" name="studentID"
                                   value="{{ $student->studentID ?? '' }}" readonly>
                        </div>

                        <div class="profile-info">
                            <label for="department">Department</label>
                            <input type="text" name="department"
                                   value="{{ $student->department ?? '' }}" readonly>
                        </div>

                        <div class="profile-info">
                            <label>Abbreviation</label>
                            <input type="text" name="abbreviation"
                                   value="{{ $student->abbreviation ?? '' }}" readonly>
                        </div>

                        <div class="profile-info">
                            <label for="major">Major</label>
                            <input type="text" id="major" name="major"  value="{{ $student->major ?? '' }}" readonly>
                        </div>

                        <div class="profile-info">
                            <label for="batch_year">Curriculum</label>
                            <input type="text" id="batch_year" name="batch_year"  value="{{ $student->batch_year?? '' }}" readonly>
                        </div>

                        <div class="setting-Btn">
                            <button type="button" class="cancelBtn">Cancel</button>
                            <button type="submit" class="saveBtn">Save</button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- SECURITY -->
            <div class="security-main-container">
                <h2 class="right-header">Security</h2>
                <p class="profile-text">
                    Update your personal details and keep your profile information up to date.
                </p>
                <div class="security-form">
                    <form method="POST" action="{{ route('student.security.update') }}">
                        @csrf
                        <div class="security-info">
                            <label for="email">Email</label>
                            <input type="text" name="email" value="{{ Auth::user()->email ?? 'No Email Found' }}" readonly>
                        </div>

                        <div class="security-info">
                            <label>Password</label>
                            <input type="password" name="password">
                        </div>

                        <div class="securityBtn">
                            <button type="button" class="cancelBtn">Cancel</button>
                            <button type="submit" name="submit" class="saveBtn">Save</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const accountBtn = document.getElementById('accountBtn');
    const securityBtn = document.getElementById('securityBtn');

    const profileForm = document.querySelector('.profile-form-container');
    const securityContainer = document.querySelector('.security-main-container');

    securityBtn.addEventListener('click', () => {
        profileForm.style.display = 'none';
        securityContainer.style.display = 'block';
    });

    accountBtn.addEventListener('click', () => {
        securityContainer.style.display = 'none';
        profileForm.style.display = 'block';
    });
</script>

@endsection
