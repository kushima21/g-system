@extends('layouts.default')
@vite(['resources/css/program.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@section('content')
    <div class="program-container">
             <div class="program-modal-container">
                <div class="program-modal-content">
                    <!-- Modal content goes here -->
                    <div class="program-modal-box">
                        <div class="header-modal">
                            <div class="head">
                                <h2 class="headerModal">
                                    Add Program
                                </h2>
                                <p class="lorim">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                            <div class="close-icon">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>
                        <hr>
                        <div class="program-form-main-container">
                            <div class="program-form-container">
                                <!-- Form fields go here -->
                                <form method="POST" action="">
                                    @csrf
                                    <div class="form-group">
                                        <label for="abbreviation">Abbreviation</label>
                                        <input type="text" id="abbreviation" name="abbreviation" placeholder="BSCS" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="programName">Name</label>
                                        <input type="text" id="programName" name="programName" placeholder="Bachelor of Science in Computer Science" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="major">Major</label>
                                        <input type="text" id="major" name="major" placeholder="N/A">
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea  id="description" name="description" class="description" placeholder="Enter program description here..." ></textarea>
                                    </div>
                        
                                    <input type="hidden" id="status" name="status" value="Active">
                                    <div class="form-group">
                                        <button type="submit" class="submit-btn">Create</button>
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
                    <span>Programs</span>
                </div>
                    <h2 class="course-header">
                    Programs
                    </h2>

                <div class="search-program-container">
                    <form onsubmit="return false;">
                        <input type="text" id="searchCourse" name="searchCourse" placeholder="Quick Search">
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

        <div class="program-wrapper-container">
            <table class="program-table-container">
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>MAJOR</th>
                        <th>DESCRIPTION</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>BAELS
                            <p>Bachelor of Arts in English Language Studies</p>
                        </td>
                        <td>CS101</td>
                        <td>CS101</td>
                        <td>Active</td>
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

const iconBtn = document.querySelector('.iconBtbn');
const modal = document.querySelector('.program-modal-container');
const closeBtn = modal.querySelector('.close-icon i');

// Show modal on click
iconBtn.addEventListener('click', () => {
    modal.classList.add('show');
});

// Close modal when clicking the X
closeBtn.addEventListener('click', () => {
    modal.classList.remove('show');
});

// Optional: Close modal when clicking outside modal content
modal.addEventListener('click', (e) => {
    if(e.target === modal){
        modal.classList.remove('show');
    }
});
</script>
@endsection