<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <title>Student Report</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #7A8B7B;
            color: white;
        }

        .date {
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <h2>Student Management System</h2>

    <h3>Student Records Report</h3>

    <p class="date">
        Generated on: {{ now()->format('d/m/Y (H+8):i') }}
    </p>

    <p>
        Total students: {{ $students->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Course</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->department?->name ?? 'Not Assigned' }}</td>
                <td>{{ $student->courses->pluck('name')->join(', ') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>