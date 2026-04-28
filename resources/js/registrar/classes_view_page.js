/**
 * Classes View Pagination System
 * Handles pagination for both student and grades tables
 */

class ClassesViewPagination {
    constructor() {
        this.studentPagination = {
            currentPage: 1,
            itemsPerPage: 10,
            totalItems: 0,
            filteredItems: []
        };

        this.gradesPagination = {
            currentPage: 1,
            itemsPerPage: 10,
            totalItems: 0,
            filteredItems: []
        };

        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.initializeStudentPagination();
            this.initializeGradesPagination();
        });
    }

    initializeStudentPagination() {
        const studentTable = document.querySelector('#studentWrapper tbody');
        if (studentTable) {
            const rows = Array.from(studentTable.querySelectorAll('tr:not(#bulk-delete-row)'));
            this.studentPagination.totalItems = rows.length;
            this.studentPagination.filteredItems = rows;
            this.updateStudentPagination();
        }
    }

    initializeGradesPagination() {
        const gradesTables = document.querySelectorAll('.student-grades-table-container tbody');
        gradesTables.forEach(table => {
            const rows = Array.from(table.querySelectorAll('tr'));
            this.gradesPagination.totalItems += rows.length;
            this.gradesPagination.filteredItems.push(...rows);
        });
        this.updateGradesPagination();
    }

    updateStudentPagination() {
        const studentTable = document.querySelector('#studentWrapper tbody');
        if (!studentTable) return;
        
        const rows = Array.from(studentTable.querySelectorAll('tr:not(#bulk-delete-row)'));
        const startIndex = (this.studentPagination.currentPage - 1) * this.studentPagination.itemsPerPage;
        const endIndex = startIndex + this.studentPagination.itemsPerPage;
        
        // Hide all rows first
        rows.forEach(row => row.style.display = 'none');
        
        // Show only rows for current page
        const visibleRows = rows.slice(startIndex, endIndex);
        visibleRows.forEach(row => row.style.display = '');
        
        // Update pagination info
        const totalFiltered = this.studentPagination.filteredItems.length;
        const start = startIndex + 1;
        const end = Math.min(startIndex + this.studentPagination.itemsPerPage, totalFiltered);
        
        const paginationInfo = document.getElementById('studentPaginationInfo');
        if (paginationInfo) {
            paginationInfo.textContent = `Showing ${start}-${end} of ${totalFiltered} students`;
        }
        
        // Update pagination buttons
        this.updatePaginationButtons('student', this.studentPagination, totalFiltered);
    }

    updateGradesPagination() {
        const allGradesRows = document.querySelectorAll('.student-grades-table-container tbody tr');
        const startIndex = (this.gradesPagination.currentPage - 1) * this.gradesPagination.itemsPerPage;
        const endIndex = startIndex + this.gradesPagination.itemsPerPage;
        
        // Hide all rows first
        allGradesRows.forEach(row => row.style.display = 'none');
        
        // Show only rows for current page
        const visibleRows = Array.from(allGradesRows).slice(startIndex, endIndex);
        visibleRows.forEach(row => row.style.display = '');
        
        // Update pagination info
        const totalFiltered = this.gradesPagination.filteredItems.length;
        const start = startIndex + 1;
        const end = Math.min(startIndex + this.gradesPagination.itemsPerPage, totalFiltered);
        
        const paginationInfo = document.getElementById('gradesPaginationInfo');
        if (paginationInfo) {
            paginationInfo.textContent = `Showing ${start}-${end} of ${totalFiltered} students`;
        }
        
        // Update pagination buttons
        this.updatePaginationButtons('grades', this.gradesPagination, totalFiltered);
    }

    updatePaginationButtons(type, pagination, totalItems) {
        const totalPages = Math.ceil(totalItems / pagination.itemsPerPage);
        const prevBtn = document.getElementById(`${type}PrevBtn`);
        const nextBtn = document.getElementById(`${type}NextBtn`);
        const pageNumbers = document.getElementById(`${type}PageNumbers`);
        
        if (!prevBtn || !nextBtn || !pageNumbers) return;
        
        // Update prev/next buttons
        prevBtn.disabled = pagination.currentPage === 1;
        nextBtn.disabled = pagination.currentPage === totalPages;
        
        // Update page numbers
        pageNumbers.innerHTML = '';
        
        const maxVisiblePages = 5;
        let startPage = Math.max(1, pagination.currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
        
        if (endPage - startPage < maxVisiblePages - 1) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }
        
        for (let i = startPage; i <= endPage; i++) {
            const pageBtn = document.createElement('button');
            pageBtn.className = 'page-number';
            pageBtn.textContent = i;
            if (i === pagination.currentPage) {
                pageBtn.classList.add('active');
            }
            pageBtn.onclick = () => this.goToPage(type, i);
            pageNumbers.appendChild(pageBtn);
        }
    }

    changeStudentPage(direction) {
        const totalPages = Math.ceil(this.studentPagination.filteredItems.length / this.studentPagination.itemsPerPage);
        const newPage = this.studentPagination.currentPage + direction;
        
        if (newPage >= 1 && newPage <= totalPages) {
            this.studentPagination.currentPage = newPage;
            this.updateStudentPagination();
        }
    }

    changeGradesPage(direction) {
        const totalPages = Math.ceil(this.gradesPagination.filteredItems.length / this.gradesPagination.itemsPerPage);
        const newPage = this.gradesPagination.currentPage + direction;
        
        if (newPage >= 1 && newPage <= totalPages) {
            this.gradesPagination.currentPage = newPage;
            this.updateGradesPagination();
        }
    }

    goToPage(type, page) {
        if (type === 'student') {
            this.studentPagination.currentPage = page;
            this.updateStudentPagination();
        } else if (type === 'grades') {
            this.gradesPagination.currentPage = page;
            this.updateGradesPagination();
        }
    }

    // Method to update filtered items from external filter system
    updateStudentFilteredItems(filteredItems) {
        this.studentPagination.filteredItems = filteredItems;
        this.studentPagination.currentPage = 1;
        this.updateStudentPagination();
    }

    updateGradesFilteredItems(filteredItems) {
        this.gradesPagination.filteredItems = filteredItems;
        this.gradesPagination.currentPage = 1;
        this.updateGradesPagination();
    }
}

// Initialize pagination system
const classesViewPagination = new ClassesViewPagination();

// Make pagination functions globally available for inline event handlers
window.changeStudentPage = (direction) => classesViewPagination.changeStudentPage(direction);
window.changeGradesPage = (direction) => classesViewPagination.changeGradesPage(direction);

export default classesViewPagination;
