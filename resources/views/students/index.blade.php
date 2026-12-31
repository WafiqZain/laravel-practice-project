<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
        }

        h1 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .empty {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #333;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        a {
            dispay: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #198754;
            color: white;
            text-decoration: none;
            border-radius: 40px;
        }

        .below {
            padding-top:40px;
        }
    </style>
</head>

    @if (session('success'))
        <p style="color:green;">
            {{ session('success') }}
        </p>
    @endif

<body>

    <h1>Student Management System</h1>

    @if (Auth::check())
        <p>
            Welcome, {{ Auth::user()->name }}!
        </p>

        <p>
            Your role is {{ Auth::user()->role }}
        </p>

        @if (Auth::user()->isAdmin())
            <p style="color: green;">
                You have administrator access
            </p>

        @elseif (Auth::user()->role === 'user')
            <p>
                You have normal user access
            </p>
        @endif


    @else
        <p>
            You are a guest
        </p>
    
    @endif

    @if (Auth::user()->isAdmin())
        <div style="display:flex; gap:10px;">
            <a href="{{ route('students.create') }}" style="margin-right: 10px;">
                Register New Student
            </a>

            <a href="{{ route('students.trash') }}">
                View Trash
            </a>
        </div>
    @endif

    @if (Auth::check())
        <a href="{{ route('dashboard') }}">
            Back to Dashboard
        </a>
    @endif
    
    <br><br>
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
    <div class="below"></div>

    <form action="{{ route('students.index') }}" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search name or email"
            value="{{ request('search') }}">
        
        <select name="department_id">
            <option value="">All departments</option>

            @foreach (App\Models\Department::all() as $department)
                <option
                    value="{{ $department->id }}"
                    {{ request('department_id') == $department->id ? 'selected' : '' }}>
                
                    {{ $department->name }}
                </option>
                @endforeach
        </select>

        <label>Sort by: </label>

        <select name="sort">
            <option value="id" {{ request('sort') == 'id' ? 'selected' : '' }}>
                Student ID
            </option>

            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
                Name
            </option>

            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>
                Registration Date
            </option>
        </select>

        <label>Order: </label>

        <select name="direction">            
            <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>
                Ascending
            </option>

            <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>
                Descending
            </option>
        </select>
        
        <button type="submit">Search</button>
        
        <a href="{{ route('students.index') }}">Reset</a>

        @if (Auth::user()->isAdmin())
            <a href="{{ route('students.export', request()->query()) }}"
                style="background: #198754;
                    color: white;
                    padding: 10px 15px;
                    border-radius: 20px;
                    text-decoration: none;">
                    
                Export CSV
            </a>

            <a href="{{ route('students.report.pdf') }}"
                class="btn btn-danger"
                style="padding: 10px 15px;">
                Download PDF Report
            </a>

            <a href="{{ route('students.import.from') }}"
                class="btn btn-success">Import CSV
            </a>
        @endif
    </form>

    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Enrolled Courses</th>
                <th>Manage Course</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            
            @forelse ($students as $student)

                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->department?->name ?? 'Not assigned' }}</td>
                    <td>
                        @forelse ($student->courses as $course)
                            {{ $course->name }}<br>

                        @empty
                            <span class="no-course" style="color: red; font-style: italic;">No course enrolled</span>
                        
                        @endforelse
                    </td>
                    <td>

                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('students.courses.edit', $student->id) }}">
                                Manage Courses
                            </a>
                        @else
                            <p style="color: grey;">- Not allowed -</p>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 10px; align-items: center;">

                            @if (Auth::user()->isAdmin())

                                <a href="{{ route('students.edit', $student->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this student?');"
                                    style="margin: 0; transform: translateY(-10px);">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" style="margin: 0;">Delete</button>
                                    
                                </form>
                            
                            @else
                                <p style="color: grey;">- Not allowed -</p>
                            @endif
                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td class='empty' colspan="6">
                        No students registered yet
                    </td>
                </tr>
            
            @endforelse

        </tbody>
    </table><br>
    {{ $students->withQueryString()->links() }}

</body>
</html>