/**
 * Classes View Filter System
 * Handles filtering for both student and grades tables
 */

class ClassesViewFilter {
    constructor() {
        this.originalStudents = [];
        this.originalGradeData = [];
        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.setupStudentFilters();
            this.setupGradesFilters();
            this.setupFilterVisibility();
            this.setupClearButtonVisibility();
        });
    }

    setupStudentFilters() {
        const departmentFilter = document.getElementById('departmentFilter');
        const genderFilter = document.getElementById('genderFilter');
        const statusFilter = document.getElementById('statusFilter');
        const studentSearch = document.getElementById('studentSearch');
        const clearFiltersBtn = document.getElementById('clearFilters');
        const clearSearchBtn = document.getElementById('clearSearch');
        const filterSummary = document.getElementById('filterSummary');
        const filterCount = document.getElementById('filterCount');
        const activeFilters = document.getElementById('activeFilters');
        
        // Store original student data
        const studentRows = document.querySelectorAll('.student-table-container tbody tr');
        this.originalStudents = Array.from(studentRows).map(row => ({
            element: row,
            studentId: row.cells[1]?.textContent.trim() || '',
            name: row.cells[2]?.textContent.trim() || '',
            gender: row.cells[3]?.textContent.trim() || '',
            email: row.cells[4]?.textContent.trim() || '',
            department: row.cells[5]?.textContent.trim() || '',
            hasGrades: row.dataset.hasGrades === 'true',
            isLocked: row.dataset.isLocked === 'true',
            isSubmitted: row.dataset.isSubmitted === 'true'
        }));

        // Make applyStudentFilters globally available
        window.applyStudentFilters = () => this.applyStudentFilters();
        window.applyFilters = () => this.applyStudentFilters(); // For backward compatibility

        // Event listeners
        if (departmentFilter) departmentFilter.addEventListener('change', () => this.applyStudentFilters());
        if (genderFilter) genderFilter.addEventListener('change', () => this.applyStudentFilters());
        if (statusFilter) statusFilter.addEventListener('change', () => this.applyStudentFilters());
        if (studentSearch) studentSearch.addEventListener('input', () => this.applyStudentFilters());
        if (clearFiltersBtn) clearFiltersBtn.addEventListener('click', () => this.clearAllStudentFilters());
        if (clearSearchBtn) clearSearchBtn.addEventListener('click', () => {
            if (studentSearch) studentSearch.value = '';
            this.applyStudentFilters();
        });
    }

    setupGradesFilters() {
        const gradesDepartmentFilter = document.getElementById('gradesDepartmentFilter');
        const gradesStatusFilter = document.getElementById('gradesStatusFilter');
        const gradeRangeFilter = document.getElementById('gradeRangeFilter');
        const remarksFilter = document.getElementById('remarksFilter');
        const gradesSearch = document.getElementById('gradesSearch');
        const clearGradesFiltersBtn = document.getElementById('clearGradesFilters');
        const clearGradesSearchBtn = document.getElementById('clearGradesSearch');
        const gradesFilterSummary = document.getElementById('gradesFilterSummary');
        const gradesFilterCount = document.getElementById('gradesFilterCount');
        const gradesActiveFilters = document.getElementById('gradesActiveFilters');
        
        // Store original grade data
        const gradeContainers = document.querySelectorAll('.student-grades-m-container');
        this.originalGradeData = Array.from(gradeContainers).map(container => {
            const header = container.querySelector('.student-department-header');
            const statusContainer = container.nextElementSibling;
            const gradesWrapper = statusContainer ? statusContainer.nextElementSibling : null;
            const gradesTable = gradesWrapper ? gradesWrapper.querySelector('.student-grades-table-container tbody') : null;
            const statusSpans = statusContainer ? statusContainer.querySelectorAll('.status-span') : [];
            
            return {
                element: container,
                department: header ? header.textContent.trim() : '',
                status: statusSpans[0] ? statusSpans[0].textContent.replace('Status: ', '').trim() : '',
                submitStatus: statusSpans[1] ? statusSpans[1].textContent.replace('Submit to Dean Status: ', '').trim() : '',
                deanStatus: statusSpans[2] ? statusSpans[2].textContent.replace('Dean Approval: ', '').trim() : '',
                registrarStatus: statusSpans[3] ? statusSpans[3].textContent.replace('Registrar Approval: ', '').trim() : '',
                gradesRows: gradesTable ? Array.from(gradesTable.querySelectorAll('tr')) : [],
                statusContainer: statusContainer,
                gradesWrapper: gradesWrapper
            };
        });

        // Make applyGradesFilters globally available
        window.applyGradesFilters = () => this.applyGradesFilters();

        // Event listeners
        if (gradesDepartmentFilter) gradesDepartmentFilter.addEventListener('change', () => this.applyGradesFilters());
        if (gradesStatusFilter) gradesStatusFilter.addEventListener('change', () => this.applyGradesFilters());
        if (gradeRangeFilter) gradeRangeFilter.addEventListener('change', () => this.applyGradesFilters());
        if (remarksFilter) remarksFilter.addEventListener('change', () => this.applyGradesFilters());
        if (gradesSearch) gradesSearch.addEventListener('input', () => this.applyGradesFilters());
        if (clearGradesFiltersBtn) clearGradesFiltersBtn.addEventListener('click', () => this.clearAllGradesFilters());
        if (clearGradesSearchBtn) clearGradesSearchBtn.addEventListener('click', () => {
            if (gradesSearch) gradesSearch.value = '';
            this.applyGradesFilters();
        });
    }

    applyStudentFilters() {
        const departmentFilter = document.getElementById('departmentFilter');
        const genderFilter = document.getElementById('genderFilter');
        const statusFilter = document.getElementById('statusFilter');
        const studentSearch = document.getElementById('studentSearch');
        const filterSummary = document.getElementById('filterSummary');
        const filterCount = document.getElementById('filterCount');
        const activeFilters = document.getElementById('activeFilters');
        
        const deptValue = departmentFilter ? departmentFilter.value.toLowerCase() : '';
        const genderValue = genderFilter ? genderFilter.value.toLowerCase() : '';
        const statusValue = statusFilter ? statusFilter.value : '';
        const searchValue = studentSearch ? studentSearch.value.toLowerCase().trim() : '';
        
        console.log('Applying student filters:', { deptValue, genderValue, statusValue, searchValue });
        
        let visibleCount = 0;
        const activeFilterList = [];
        const filteredItems = [];
        
        this.originalStudents.forEach(student => {
            let showRow = true;
            
            // Department filter (partial match)
            if (deptValue && !student.department.toLowerCase().includes(deptValue)) {
                showRow = false;
            }
            
            // Gender filter (partial match)
            if (genderValue && !student.gender.toLowerCase().includes(genderValue)) {
                showRow = false;
            }
            
            // Status filter
            if (statusValue) {
                switch(statusValue) {
                    case 'has-grades':
                        if (!student.hasGrades) showRow = false;
                        break;
                    case 'no-grades':
                        if (student.hasGrades) showRow = false;
                        break;
                    case 'locked':
                        if (!student.isLocked) showRow = false;
                        break;
                    case 'submitted':
                        if (!student.isSubmitted) showRow = false;
                        break;
                }
            }
            
            // Search filter
            if (searchValue) {
                const searchText = `${student.studentId} ${student.name} ${student.email} ${student.department}`.toLowerCase();
                if (!searchText.includes(searchValue)) {
                    showRow = false;
                }
            }
            
            // Show/hide row
            student.element.style.display = showRow ? '' : 'none';
            if (showRow) {
                visibleCount++;
                filteredItems.push(student.element);
            }
        });
        
        console.log('Student filter results:', { total: this.originalStudents.length, visible: visibleCount });
        
        // Update filter summary
        if (activeFilterList.length > 0 || searchValue) {
            if (filterSummary) filterSummary.style.display = 'block';
            if (filterCount) filterCount.textContent = `Showing ${visibleCount} of ${this.originalStudents.length} students`;
            if (activeFilters) activeFilters.textContent = activeFilterList.length > 0 ? `Filters: ${activeFilterList.join(', ')}` : '';
        } else {
            if (filterSummary) filterSummary.style.display = 'none';
        }

        // Update pagination
        if (window.classesViewPagination) {
            window.classesViewPagination.updateStudentFilteredItems(filteredItems);
        }

        // Update clear button visibility
        this.updateClearFiltersVisibility();
    }

    applyGradesFilters() {
        const gradesDepartmentFilter = document.getElementById('gradesDepartmentFilter');
        const gradesStatusFilter = document.getElementById('gradesStatusFilter');
        const gradeRangeFilter = document.getElementById('gradeRangeFilter');
        const remarksFilter = document.getElementById('remarksFilter');
        const gradesSearch = document.getElementById('gradesSearch');
        const gradesFilterSummary = document.getElementById('gradesFilterSummary');
        const gradesFilterCount = document.getElementById('gradesFilterCount');
        const gradesActiveFilters = document.getElementById('gradesActiveFilters');
        
        const deptValue = gradesDepartmentFilter ? gradesDepartmentFilter.value.toLowerCase() : '';
        const statusValue = gradesStatusFilter ? gradesStatusFilter.value.toLowerCase() : '';
        const rangeValue = gradeRangeFilter ? gradeRangeFilter.value.toLowerCase() : '';
        const remarksValue = remarksFilter ? remarksFilter.value.toLowerCase() : '';
        const searchValue = gradesSearch ? gradesSearch.value.toLowerCase().trim() : '';
        
        console.log('Applying grades filters:', { deptValue, statusValue, rangeValue, remarksValue, searchValue });
        
        let visibleCount = 0;
        let totalStudents = 0;
        const activeFilterList = [];
        const filteredItems = [];
        
        this.originalGradeData.forEach(data => {
            let showContainer = true;
            let visibleRows = 0;
            
            // Department filter
            if (deptValue && !data.department.toLowerCase().includes(deptValue)) {
                showContainer = false;
            }
            
            // Status filter
            if (statusValue && showContainer) {
                const statusMatch = data.status.toLowerCase().includes(statusValue) ||
                                 data.submitStatus.toLowerCase().includes(statusValue) ||
                                 data.deanStatus.toLowerCase().includes(statusValue) ||
                                 data.registrarStatus.toLowerCase().includes(statusValue);
                if (!statusMatch) showContainer = false;
            }
            
            // Search filter
            if (searchValue && showContainer) {
                const containerSearchText = `${data.department} ${data.status}`.toLowerCase();
                if (!containerSearchText.includes(searchValue)) {
                    // Check if search matches any individual student rows
                    let hasMatchingRow = false;
                    if (data.gradesRows.length > 0) {
                        data.gradesRows.forEach(row => {
                            const name = row.cells[0]?.textContent.trim() || '';
                            const department = row.cells[1]?.textContent.trim() || '';
                            const remarks = row.cells[6]?.textContent.trim() || '';
                            const rowSearchText = `${name} ${department} ${remarks}`.toLowerCase();
                            if (rowSearchText.includes(searchValue)) {
                                hasMatchingRow = true;
                            }
                        });
                    }
                    if (!hasMatchingRow) {
                        showContainer = false;
                    }
                }
            }
            
            // Filter individual grade rows if container is visible
            if (showContainer && data.gradesRows.length > 0) {
                data.gradesRows.forEach(row => {
                    let showRow = true;
                    
                    // Individual row search filter
                    if (searchValue) {
                        const name = row.cells[0]?.textContent.trim() || '';
                        const department = row.cells[1]?.textContent.trim() || '';
                        const remarks = row.cells[6]?.textContent.trim() || '';
                        const rowSearchText = `${name} ${department} ${remarks}`.toLowerCase();
                        if (!rowSearchText.includes(searchValue)) {
                            showRow = false;
                        }
                    }
                    
                    // Grade range filter
                    if (rangeValue && showRow) {
                        const prelim = row.cells[2]?.textContent.trim() || '';
                        const midterm = row.cells[3]?.textContent.trim() || '';
                        const semi = row.cells[4]?.textContent.trim() || '';
                        const finals = row.cells[5]?.textContent.trim() || '';
                        
                        if (!this.checkGradeRange(rangeValue, prelim, midterm, semi, finals)) {
                            showRow = false;
                        }
                    }
                    
                    // Remarks filter
                    if (remarksValue && showRow) {
                        const remarks = row.cells[6]?.textContent.trim() || '';
                        if (!remarks.toLowerCase().includes(remarksValue)) {
                            showRow = false;
                        }
                    }
                    
                    row.style.display = showRow ? '' : 'none';
                    if (showRow) visibleRows++;
                });
            }
            
            // Show/hide entire container
            if (data.element) {
                data.element.style.display = showContainer ? '' : 'none';
            }
            if (data.statusContainer) {
                data.statusContainer.style.display = showContainer ? '' : 'none';
            }
            if (data.gradesWrapper) {
                data.gradesWrapper.style.display = showContainer ? '' : 'none';
            }
            
            if (showContainer) {
                totalStudents++;
                visibleCount += visibleRows;
                filteredItems.push(...data.gradesRows.filter(row => row.style.display !== 'none'));
            }
        });
        
        console.log('Grades filter results:', { total: this.originalGradeData.length, visible: visibleCount });
        
        // Update filter summary
        if (activeFilterList.length > 0 || searchValue) {
            if (gradesFilterSummary) gradesFilterSummary.style.display = 'block';
            if (gradesFilterCount) gradesFilterCount.textContent = `Showing ${visibleCount} of ${totalStudents} students`;
            if (gradesActiveFilters) gradesActiveFilters.textContent = activeFilterList.length > 0 ? `Filters: ${activeFilterList.join(', ')}` : '';
        } else {
            if (gradesFilterSummary) gradesFilterSummary.style.display = 'none';
        }

        // Update pagination
        if (window.classesViewPagination) {
            window.classesViewPagination.updateGradesFilteredItems(filteredItems);
        }

        // Update clear button visibility
        this.updateClearFiltersVisibility();
    }

    checkGradeRange(range, prelim, midterm, semi, finals) {
        const grades = [prelim, midterm, semi, finals].filter(g => g !== '-' && !isNaN(g));
        if (grades.length === 0) return false;
        
        const avg = grades.reduce((a, b) => parseFloat(a) + parseFloat(b), 0) / grades.length;
        
        switch(range) {
            case 'excellent': return avg >= 90;
            case 'good': return avg >= 80 && avg < 90;
            case 'average': return avg >= 75 && avg < 80;
            case 'below': return avg < 75;
            default: return true;
        }
    }

    clearAllStudentFilters() {
        const departmentFilter = document.getElementById('departmentFilter');
        const genderFilter = document.getElementById('genderFilter');
        const statusFilter = document.getElementById('statusFilter');
        const studentSearch = document.getElementById('studentSearch');
        
        if (departmentFilter) departmentFilter.value = '';
        if (genderFilter) genderFilter.value = '';
        if (statusFilter) statusFilter.value = '';
        if (studentSearch) studentSearch.value = '';
        
        this.applyStudentFilters();
    }

    clearAllGradesFilters() {
        const gradesDepartmentFilter = document.getElementById('gradesDepartmentFilter');
        const gradesStatusFilter = document.getElementById('gradesStatusFilter');
        const gradeRangeFilter = document.getElementById('gradeRangeFilter');
        const remarksFilter = document.getElementById('remarksFilter');
        const gradesSearch = document.getElementById('gradesSearch');
        
        if (gradesDepartmentFilter) gradesDepartmentFilter.value = '';
        if (gradesStatusFilter) gradesStatusFilter.value = '';
        if (gradeRangeFilter) gradeRangeFilter.value = '';
        if (remarksFilter) remarksFilter.value = '';
        if (gradesSearch) gradesSearch.value = '';
        
        this.applyGradesFilters();
    }

    setupFilterVisibility() {
        function isElementVisible(element) {
            if (!element) return false;
            
            if (!document.contains(element)) return false;
            
            const style = window.getComputedStyle(element);
            const isVisible = style.display !== 'none' && 
                             style.visibility !== 'hidden' && 
                             style.opacity !== '0' &&
                             element.offsetParent !== null;
            
            return isVisible;
        }
        
        function updateFilterVisibility() {
            const studentWrapper = document.getElementById('studentWrapper');
            const studentFilterContainer = document.getElementById('studentFilterContainer');
            
            if (studentFilterContainer) {
                const isStudentWrapperVisible = isElementVisible(studentWrapper);
                studentFilterContainer.style.display = isStudentWrapperVisible ? 'flex' : 'none';
            }
            
            const gradesContainer = document.getElementById('gradesContainer');
            const gradesFilterContainer = document.getElementById('gradesFilterContainer');
            
            if (gradesFilterContainer) {
                const isGradesContainerVisible = isElementVisible(gradesContainer);
                gradesFilterContainer.style.display = isGradesContainerVisible ? 'flex' : 'none';
            }
        }
        
        // Initial check
        setTimeout(updateFilterVisibility, 100);
        
        // Monitor for changes with MutationObserver
        const observer = new MutationObserver(function(mutations) {
            let shouldUpdate = false;
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    const studentFilterContainer = document.getElementById('studentFilterContainer');
                    const gradesFilterContainer = document.getElementById('gradesFilterContainer');
                    const studentWrapper = document.getElementById('studentWrapper');
                    const gradesContainer = document.getElementById('gradesContainer');
                    
                    if (mutation.target.contains(studentFilterContainer) || 
                        mutation.target.contains(gradesFilterContainer) ||
                        mutation.target.id === 'studentWrapper' ||
                        mutation.target.id === 'gradesContainer') {
                        shouldUpdate = true;
                    }
                }
            });
            if (shouldUpdate) {
                setTimeout(updateFilterVisibility, 50);
            }
        });
        
        // Observe the entire body for DOM changes
        observer.observe(document.body, {
            attributes: false,
            childList: true,
            subtree: true
        });
        
        // Also check periodically as a fallback
        setInterval(updateFilterVisibility, 500);
    }

    setupClearButtonVisibility() {
        // Make updateClearFiltersVisibility globally available
        window.updateClearFiltersVisibility = () => this.updateClearFiltersVisibility();
        
        // Student filter inputs
        const studentFilters = ['departmentFilter', 'genderFilter', 'studentSearch'];
        studentFilters.forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('input', () => this.updateClearFiltersVisibility());
                element.addEventListener('change', () => this.updateClearFiltersVisibility());
            }
        });
        
        // Grades filter inputs
        const gradesFilters = ['gradesDepartmentFilter', 'gradeStatusFilter', 'gradeRangeFilter', 'remarksFilter', 'gradesSearch'];
        gradesFilters.forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('input', () => this.updateClearFiltersVisibility());
                element.addEventListener('change', () => this.updateClearFiltersVisibility());
            }
        });
        
        // Initial state - hide clear buttons
        this.updateClearFiltersVisibility();
    }

    updateClearFiltersVisibility() {
        // Student clear button
        const studentClearBtn = document.getElementById('clearFilters');
        const departmentFilter = document.getElementById('departmentFilter')?.value.toLowerCase() || '';
        const genderFilter = document.getElementById('genderFilter')?.value.toLowerCase() || '';
        const searchFilter = document.getElementById('studentSearch')?.value.toLowerCase() || '';
        const hasStudentFilters = departmentFilter || genderFilter || searchFilter;
        
        if (studentClearBtn) {
            studentClearBtn.style.display = hasStudentFilters ? 'flex' : 'none';
        }
        
        // Grades clear button
        const gradesClearBtn = document.getElementById('clearGradesFilters');
        const gradesDepartmentFilter = document.getElementById('gradesDepartmentFilter')?.value.toLowerCase() || '';
        const statusFilter = document.getElementById('gradeStatusFilter')?.value.toLowerCase() || '';
        const rangeFilter = document.getElementById('gradeRangeFilter')?.value.toLowerCase() || '';
        const remarksFilter = document.getElementById('remarksFilter')?.value.toLowerCase() || '';
        const gradesSearchFilter = document.getElementById('gradesSearch')?.value.toLowerCase() || '';
        const hasGradesFilters = gradesDepartmentFilter || statusFilter || rangeFilter || remarksFilter || gradesSearchFilter;
        
        if (gradesClearBtn) {
            gradesClearBtn.style.display = hasGradesFilters ? 'flex' : 'none';
        }
    }
}

// Initialize filter system
const classesViewFilter = new ClassesViewFilter();

// Make filter system globally available
window.classesViewFilter = classesViewFilter;

export default classesViewFilter;
