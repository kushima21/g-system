    @extends('layouts.default')
    @vite(['resources/css/curricula.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @section('content')
        <div class="curricula-main-container">
            <div class="curricula-modal-main-container">
                <div class="curricula-modal-content">
                    <div class="curricula-modal-box">
                        <div class="header-modal">
                            <div class="head">
                                <h2 class="headerModal">
                                    Add Curricula
                                </h2>
                                <p class="lorim">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                            <div class="close-icon">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>
                        <hr>
                        <div class="curricula-form-main-container">
                            <div class="curricula-form">
                                <form method="" action="">
                                    @csrf
                                    <div class="form-group">
                                        <label for="">Program</label>
                                        <select name="program">
                                            <option value=""></option>
                                            <option value="BSCS">BS Computer Science</option>
                                            <option value="BSIT">BS Information Technology</option>
                                            <option value="BSIS">BS Information Systems</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Course</label>
                                        <select name="course">
                                            <option value=""></option>
                                            <option value="CS101">CS 101 - Introduction to Computer Science</option>
                                            <option value="IT101">IT 101 - Introduction to Information Technology</option>
                                            <option value="IS101">IS 101 - Introduction to Information Systems</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Academic Year</label>
                                        <select name="academic_year">
                                            <option value=""></option>
                                            <option value="2025-2026">2025-2026</option>
                                            <option value="2023-2024">2024-2025</option>
                                            <option value="2024-2025">2023-2024</option>
                                            <option value="2024-2025">2022-2023</option>
                                            <option value="2024-2025">2021-2022</option>
                                            <option value="2024-2025">2020-2021</option>
                                            <option value="2024-2025">2019-2020</option>
                                            <option value="2024-2025">2018-2019</option>
                                            <option value="2024-2025">2017-2018</option>
                                            <option value="2011-2012">2016-2017</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Pre Requisites</label>
                                        <select name="">
                                            <option value=""></option>
                                            <option value="CS101">CS 101 - Introduction to Computer Science</option>
                                            <option value="IT101">IT 101 - Introduction to Information Technology</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Academic Level</label>
                                        <select name="">
                                            <option value=""></option>
                                            <option value="">First Year</option>
                                            <option value="">Second Year</option>
                                            <option value="">Third Year</option>
                                            <option value="">Fourth Year</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Course Type</label>
                                        <select name="" class="course-type">
                                            <option value=""></option>
                                            <option value="Core">General Education</option>
                                            <option value="Elective">General Education (Mandated Course)</option>
                                            <option value="Specialization">Physical Education ()</option>
                                            <option value="Specialization">Professional Education (Foundation / theories and Concepts)</option>
                                            <option value="Specialization">Professional Education (Methods and Strategies)</option>
                                            <option value="Specialization">Professional Education (Experimental Learning)</option>
                                            <option value="Specialization">Professional Education (Special Topics)</option>
                                            <option value="Specialization">General Education (Core Courses)</option>
                                            <option value="Specialization">Mandated Courses ()</option>
                                            <option value="Specialization">Religious Studies ()</option>
                                            <option value="Specialization">Mandated Filipino and Literature Courses ()</option>
                                            <option value="Specialization">NSTP ()</option>
                                            <option value="Specialization">Professional Courses (Core Courses)</option>
                                            <option value="Specialization">Student Formation Course ()</option>
                                            <option value="Specialization">Major / Specialization ()</option>
                                            <option value="Specialization">Professional Courses (Major Courses)</option>
                                            <option value="Specialization">General Education (Electives Courses)</option>
                                            <option value="Specialization">General Education (Mandated Courses)</option>
                                            <option value="Specialization">General Education (Additional GE Courses)</option>
                                            <option value="Specialization">Major / Specialization (Professional Courses)</option>
                                            <option value="Specialization">Filipino Courses ()</option>
                                            <option value="Specialization">Elective Courses ()</option>
                                            <option value="Specialization">Other Courses ()</option>
                                            <option value="Specialization">Literature Courses ()</option>
                                            <option value="Specialization">Major / Specialization Courses (Course Common Courses)</option>
                                            <option value="Specialization">Method and Strategies()</option>
                                            <option value="Specialization">Experiential Learning ()</option>
                                            <option value="Specialization">Special Topic ()</option>
                                            <option value="Specialization">Electives ()</option>
                                            <option value="Specialization">CS Electives ()</option>
                                            <option value="Specialization">SOC Sci ()</option>
                                            <option value="Specialization">Humanities ()</option>
                                            <option value="Specialization">Mathematics ()</option>
                                            <option value="Specialization">Physics ()</option>
                                            <option value="Specialization">English ()</option>
                                            <option value="Specialization">Business Administration Core Courses ()</option>
                                            <option value="Specialization">Accounting ()</option>
                                            <option value="Specialization">HBO ()</option>
                                            <option value="Specialization">Common Business Management Education Courses ()</option>
                                            <option value="Specialization">Practicum ()</option>
                                            <option value="Specialization">BA ()</option>
                                            <option value="Specialization">Philo ()</option>
                                            <option value="Specialization">Nat Sci ()</option>
                                            <option value="Specialization">GMRC ()</option>
                                            <option value="Specialization">MTB ()</option>
                                            <option value="Specialization">EDUC 100 ()</option>
                                            <option value="Specialization">EdEng ()</option>
                                            <option value="Specialization">EdMath ()</option>
                                            <option value="Specialization">CRIM ()</option>
                                            <option value="Specialization">SW ()</option>
                                            <option value="Specialization">BS MATH ()</option>
                                            <option value="Specialization">ELS ()</option>
                                            <option value="Specialization">BSBA ()</option>
                                            <option value="Specialization">allied ()</option>
                                            <option value="Specialization">Allied ()</option>
                                            <option value="Specialization">Allied Courses ()</option>
                                            <option value="Specialization">FLE ()</option>
                                            <option value="Specialization">CS ()</option>
                                            <option value="Specialization">OJT ()</option>
                                            <option value="Specialization">Computing Courses ()</option>
                                            <option value="Specialization">Cognates ()</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Academic Term</label>
                                        <select name="">
                                            <option value=""></option>
                                            <option value="1st Semester">1st Semester</option>
                                            <option value="2nd Semester">2nd Semester</option>
                                            <option value="Summer">Summer</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" name="submit">
                                            Create
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Fixed Header --}}

                <div class="fixed-header">
                {{-- Breadcrumb --}}
                    <div class="breadcrumb-section">
                        <span>Admin</span> <span>></span>
                        <span>Manage</span> <span>></span>
                        <span>Curricula</span>
                    </div>
                        <h2 class="course-header">
                        Curricula
                        </h2>

                    <div class="search-program-container">
                        <form onsubmit="return false;">
                            <input type="text" id="searchCurricula" name="searchCourse" placeholder="Quick Search">
                        </form>
                    </div>
                </div>

                
            <div class="iconBtbn">
                <span class="fa-stack fa-2x iconBtn">
                <!-- Circle background -->
                    <i class="fa-solid fa-circle fa-stack-2x circle-bg"></i>
                        <!-- Layers icon -->
                    <i class="fa-solid fa-book-open fa-stack-1x layers-icon"></i>
                        <!-- Plus icon -->
                    <i class="fa-solid fa-plus fa-stack-1x plus-icon"></i>
                </span>
            </div>

            <div class="curricula-wrapper-container">
                <table class="curricula-table-container">
                    <thead>
                        <tr>
                            <th><input type="checkbox"></th>
                            <th>PROGRAM</th>
                            <th>COURSE</th>
                            <th>ACADEMIC YEAR</th>
                            <th>ACADEMIC TERM</th>
                            <th>ACADEMIC LEVEL</th>
                            <th>TYPE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>BS Computer Science</td>
                            <td>CS 101 - Introduction to Computer Science</td>
                            <td>2023-2024</td>
                            <td>1st Semester</td>
                            <td>Undergraduate</td>
                            <td>Core</td>
                            <td class="action-cell">
                                <i class="fas fa-ellipsis-v action-btn"></i>

                                <div class="dropdown-menu">
                                    <div class="dropdown-item">
                                        <i class="fas fa-edit"></i> Edit
                                    </div>
                                    <div class="dropdown-item delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const buttons = document.querySelectorAll(".action-btn");

        buttons.forEach(btn => {
            btn.addEventListener("click", function (e) {
                e.stopPropagation();

                // close others
                document.querySelectorAll(".dropdown-menu").forEach(menu => {
                    if (menu !== this.nextElementSibling) {
                        menu.classList.remove("show");
                    }
                });

                // toggle current
                this.nextElementSibling.classList.toggle("show");
            });
        });

        // close when clicking outside
        document.addEventListener("click", function () {
            document.querySelectorAll(".dropdown-menu").forEach(menu => {
                menu.classList.remove("show");
            });
        });
    });
    </script>
    @endsection