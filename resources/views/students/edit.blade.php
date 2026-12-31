<!DOCTYPE html>
<html>
<head>
    <title>Edit Student Information</title>
</head>

<body>

    <h1>Edit Student Information</h1>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.update', $student->id) }}"
        method="POST">
    
        @csrf
        @method('PUT')
        
        <label>Full Name</label><br>
        <input type="text" name="name"
            value="{{ old('name', $student->name) }}">
        <br><br>

        <label>Email</label><br>
        <input type="text" name="email"
            value="{{ old('email', $student->email) }}">
        <br><br>

        <label>Phone</label><br>
        <input type="text" name="phone"
            value="{{ old('phone', $student->phone) }}">
        <br><br>

        <label>Department</label><br>
        <select name="department_id" required>
            <option value="">Select Department</option>

            @foreach (App\Models\Department::all() as $department)
                <option
                    value="{{ $department->id }}"
                    {{ old('department_id', $student->department_id) == $department->id ? 'selected' : '' }}>
                
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        
        <br><br>

        <button type="submit">Update Student</button>
        
    </form>

    <br>

    <a href="{{ route('students.index') }}">
        Back to Student List
    </a>

</body>
</html>