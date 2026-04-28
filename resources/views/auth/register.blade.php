    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        @vite(['resources/css/register.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="main-content">
            <div class="register-container">
                <div class="right-sidebar">
                    <div class="logo-container">
                        <img class="logo" src="{{ asset('system_images/logo.jpg') }}" alt="LOGO">
                    </div>
                    <p class="just-shipped">Just Shipped v1.2025.07.01  <span class="s">></span></p>
                    <div class="login-header">
                        <h2>Register Your Grading Account...</h2>
                    </div>
                    <div class="register-form-container">
                        <form method="POST" action="{{ route('register.post') }}">
                            @csrf
                            <div class="form-box">
                                <label for="">School ID</label>
                                <input type="number" name="studentID" id="" placeholder="School ID" required>
                            </div>
                            <div class="form-box">
                                <label for="name">Full Name</label>
                                <input type="text" name="name" id="" placeholder="Full Name"   value="{{ session('google_register.name') ?? old('name') }}" readonly>
                            </div>
                            <div class="form-box">
                                <label for="">Gender</label>
                                <select name="gender" id="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="MALE">Male</option>
                                    <option value="FEMALE">Female</option>
                                </select>
                            </div>
                            <div class="form-box">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" placeholder="@ckcm.edu.ph"   value="{{ session('google_register.email') ?? old('email') }}"
                                placeholder="@ckcm.edu.ph"
                                readonly required>
                            </div>
                            <div class="form-box">
                                <label for="">Program</label>
                                <select name="department" id="department" required>
                                    <option value="N/A">Select Department</option>
                                    <option value="Bachelor of Science in Computer Science">Bachelor of Science in Computer Science</option>
                                    <option value="Bachelor of Science in Business Administration">Bachelor of Science in Business Administration</option>
                                    <option value="Bachelor of Arts in English Language Studies">Bachelor of Arts in English Language Studies</option>
                                    <option value="Bachelor of Science in Social Work">Bachelor of Science in Social Work</option>
                                    <option value="Bachelor of Science in Education">Bachelor of Science in Education</option>
                                    <option value="Bachelor of Science in Criminology">Bachelor of Science in Criminology</option>
                                </select>
                            </div>
                            <div class="form-box">
                                <label for="password">Password</label>
                                <input type="password" name="password" id="password" placeholder="Password" required>
                            </div>
                            <div class="form-box">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                            </div>
                            <div class="form-box">
                                <label for="">Select Role</label>
                                <select name="role">
                                    <option value="student">Student</option>
                                </select>
                            </div>
                            <div class="registerBtn">
                                <button type="submit" class="register" name="submit">Register Now</button>
                            </div>

                            <input type="hidden" name="google_id"
       value="{{ session('google_register.google_id') }}">
                            <a href="{{ route('login') }}">Already have an account?</a>
                        </form>
                    </div>
                </div>
                <div class="left-sidebar">
                    <img class="logo" src="{{ asset('system_images/cat.png') }}" alt="LOGO">
                </div>
            </div>
        </div>
    </body>
    </html>