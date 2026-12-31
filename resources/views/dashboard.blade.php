<h1>Student Management Dashboards</h1>

<p>
    Welcome, {{ Auth::user()->name }}!
</p>

<hr>

<h2>System Statistics</h2>

<div style="display:flex; gap: 20px; flex-wrap: wrap;">

    <div style="padding: 20px; background: #dbeafe; border-radius: 10px;">
        <h3>Total Students</h3>
        <h1>{{ $totalStudents }}</h1>
    </div>

    <div style="padding: 20px; background: #dcfce7; border-radius: 10px;">
        <h3>Total Departments</h3>
        <h1>{{ $totalDepartments }}</h1>
    </div>

    <div style="padding: 20px; background: #fef3c7; border-radius: 10px;">
        <h3>Total Courses</h3>
        <h1>{{ $totalCourses }}</h1>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h4>Students Per Department</h4>
        </div>

        <div class="card-body">
            <canvas id="departmentChart"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const departmentLabels = @json($departmentStats->pluck('name'));

        const studentCounts = @json($departmentStats->pluck('students_count'));

        const ctx = document.getElementById('departmentChart');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: departmentLabels,

                datasets: [{
                    label: 'Number of Students',
                    data: studentCounts,
                    backgroundColor: [
                        '#7A8B7B',
                        '#E07A5F',
                        '#6C9BCF',
                        '#D4A373',
                    ],
                    borderWidth: 1
                }]
            },

            options: {
                responsive: true,
                    
                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },  
            }
        });
    </script>
</div> 

<hr>

<h2>Students by Department</h2>

<table border="1", cellpadding="10">
    
    <thead>
        <tr>
            <th>Department</th>
            <th>Total Students</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($departmentStats as $department)
            <tr>
                <td>{{ $department->name }}</td>
                <td>{{ $department->students_count }}</td>
            </tr>
        @endforeach

    </tbody>
</table>

<br>

<a href="{{ route('students.index') }}">
    View Student Records
</a>