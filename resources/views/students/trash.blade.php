<!DOCTYPE html>
<html>
<head>
    <title>Deleted Students</title>

    <style>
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
    </style>
</head>

<body>
    <h1>Deleted Students - Trash</h1>

    <a href="{{ route('students.index') }}">Back to Students List</a>

    @if(session('success'))

    <p style="color: green;">
        {{ session('success') }}
    </p>

    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Deleted</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->deleted_at }}</td>
                    <td>
                        <div style="display: flex; gap: 10px;">
                            <form action="{{ route('students.restore', $student->id) }}"
                                method="POST">
                                @csrf

                                <button type="submit">Restore</button>
                            </form>

                            <form action="{{ route('students.forceDelete', $student->id) }}"
                                method="POST"
                                onsubmit="return confirm('Permanently delete this student?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete Permanently</button>
                            </form>
                        </div>
                    </td>
                </tr>
            
            @empty
                <tr>
                    <td colspan="5">Trash is empty.</td>
                </tr>
            
            @endforelse
        </tbody>
    </table>

    {{ $students->links() }}
</body>
</html>