class ClassesViewSearch {

    constructor() {
        this.students = [];
        this.init();
    }

    /* ==========================
       INITIALIZE
    ========================== */
    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.fetchStudents();   // <-- Fetch students from your users table
            this.setupModalSearch();
        });
    }

    setStudentsData(data) {
        this.students = data;
    }

    /* ==========================
       FETCH STUDENTS FROM BACKEND
    ========================== */
    fetchStudents() {
        fetch('/get-students')
            .then(res => res.json())
            .then(data => {
                this.setStudentsData(data);
            })
            .catch(err => console.error('Error fetching students:', err));
    }

    /* ==========================
       MODAL SEARCH
    ========================== */
    setupModalSearch() {

        window.filterStudents = () => {
            const input = document.getElementById("modalStudentSearch");
            const resultsBox = document.getElementById("studentResults");

            if (!input || !resultsBox) return;

            const search = input.value.toLowerCase().trim();
            resultsBox.innerHTML = "";

            if (!search) {
                resultsBox.style.display = "none";
                return;
            }

            // Filter students by name/email/id AND role = 'student'
            const filtered = this.students.filter(student =>
                (student.role === 'student') &&
                (
                    (student.name || "").toLowerCase().includes(search) ||
                    (student.email || "").toLowerCase().includes(search) ||
                    (student.studentID || "").toString().includes(search)
                )
            );

            if (!filtered.length) {
                resultsBox.innerHTML = `<div class="no-result">No students found</div>`;
                resultsBox.style.display = "block";
                return;
            }

            filtered.slice(0, 8).forEach(student => {
                const card = document.createElement("div");
                card.classList.add("student-result-item");

                card.innerHTML = `
                    <strong>${student.name}</strong><br>
                    <small>ID: ${student.studentID}</small><br>
                    <small>${student.department}</small>
                `;

                card.onclick = () => {
                    document.getElementById("name").value = student.name || "";
                    document.getElementById("student_id").value = student.studentID || "";
                    document.getElementById("email").value = student.email || "";
                    document.getElementById("gender").value = student.gender || "";
                    document.getElementById("department").value = student.department || "";

                    input.value = student.name;
                    resultsBox.style.display = "none";
                };

                resultsBox.appendChild(card);
            });

            resultsBox.style.display = "block";
        };

        // Click outside to close results
        document.addEventListener("click", (e) => {
            const input = document.getElementById("modalStudentSearch");
            const resultsBox = document.getElementById("studentResults");

            if (!input?.contains(e.target) && !resultsBox?.contains(e.target)) {
                resultsBox.style.display = "none";
            }
        });
    }
}

// Instantiate
const classesViewSearch = new ClassesViewSearch();
window.classesViewSearch = classesViewSearch;
export default classesViewSearch;