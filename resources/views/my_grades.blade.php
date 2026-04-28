@extends('layouts.default')
@vite(['resources/css/index.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@section('content')
<div class="main-container">    
    <div class="breadcrumb">
        <span>Admin</span> &gt;
        <span>Manage</span> &gt;
        <span>Academic Grades Archived</span>
    </div>
    <h2 class="my-header">Academic Grades Archived</h2>

    <!-- Filters -->
    <form method="GET" action="{{ route('my_grades') }}" class="select-container">
        <div class="select-info">
            <label for="">Academic Year:</label>
            <select name="academic_year">
                <option value="">Select Academic Year</option>
                @foreach ($academicYears as $year)
                    <option value="{{ $year }}" {{ request('academic_year') == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="select-info">
            <label for="">Academic Period:</label>
            <select name="academic_period">
                <option value="">Select Academic Period</option>
                @foreach ($academicPeriods as $period)
                    <option value="{{ $period }}" {{ request('academic_period') == $period ? 'selected' : '' }}>
                        {{ $period }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="select-info">
            <button type="submit" class="searchBtn">
                <i class="fa fa-search"></i> Search
            </button>
        </div>
    </form>

    <hr>

    <!-- Grades Table -->
    <div class="grades-wrapper-container">
        @if ($grades->isEmpty())
            <p style="color: var(--color1)">No grades available.</p>
        @else
            @foreach ($grades as $academic_year => $periodGroups)
                @foreach ($periodGroups as $academic_period => $gradeList)
                    <table class="grade-table-container">
                        <thead>
                            <tr>
                                <th>Course No</th>
                                <th>Descriptive Title</th>
                                <th>Instructor</th>
                                <th>Final</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($gradeList as $grade)
                                <tr>
                                    <td>{{ $grade->course_no }}</td>
                                    <td>{{ $grade->descriptive_title }}</td>
                                    <td>{{ $grade->instructor }}</td>
                                    <td>
                                        {{ $grade->final }}
                                    </td>
                                    <td style="color: {{ strtolower($grade->remarks) == 'failed' ? 'red' : 'green' }}; background-color:var(--color9b);">
                                        {{ $grade->remarks }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            @endforeach
        @endif
    </div>

    <!-- Chart -->
    <canvas id="gradesChart" style="max-width: 600px; display: none; overflow: auto; margin-top:20px;"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chartInstance = null;
    document.getElementById('toggleViewBtn')?.addEventListener('click', function() {
        const tableView = document.querySelector('.grades-wrapper-container');
        const chartCanvas = document.getElementById('gradesChart');
        const btn = document.getElementById('toggleViewBtn');

        if (tableView.style.display === "none") {
            tableView.style.display = "block";
            chartCanvas.style.display = "none";
            btn.innerHTML = '<i class="fas fa-chart-bar"></i> View Grades in Graph';
        } else {
            tableView.style.display = "none";
            chartCanvas.style.display = "block";
            btn.innerHTML = '<i class="fas fa-table"></i> View Grades in Table';

            if (!chartInstance) {
                const ctx = chartCanvas.getContext('2d');
                const subjects = @json($grades->flatten()->pluck('course_no'));
                const finalGrades = @json($grades->flatten()->pluck('final'));

                chartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: subjects,
                        datasets: [{
                            label: 'Finals',
                            data: finalGrades.map(g => 5 - g),
                            backgroundColor: '#80b918'
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                min: 0,
                                max: 4,
                                ticks: {
                                    stepSize: 0.25,
                                    callback: function(value) {
                                        return 5 - value;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }
    });
</script>
@endsection
