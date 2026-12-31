<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        .view {
            font-size: 14px;
            font-family: Arial;
            color: black;
            dispay: inline-block;
            margin-bottom: 10px;
            padding: 2px 5px;
            background: #ebecec;
            text-decoration: none;
            border-radius: 2px;
            border: 1px solid grey;
        }
    </style>
</head>

<body>
    <h1>Student Registration</h1>

    @if (session('success'))
        <p style="color:green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <div style="color:red;">
            <ul style="color:red;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">

        @csrf

        <label>Full Name: </label><br>
        <input type="text" name="name" value="{{ old('name') }}">
        
        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        
        <br><br>

        <label>Email: </label><br>
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        <label>Phone: </label><br>
        <input type="text" name="phone" value="{{ old('phone') }}">
        <br><br>

        <label>Department: </label><br>
        <select name="department_id" required>
            <option value="">Select Department</option>

            @foreach (App\Models\Department::all() as $department)
                <option
                    value="{{ $department->id }}"
                    {{ old('department_id') == $department->id ? 'selected' : '' }}>

                    {{  $department->name}}
                </option>
            @endforeach
            
        </select>
        <br><br>

        <button type="submit">Register Student</button>
    </form><br>

    <a class="view" href="{{ route('students.index') }}">View all registered students</a>

</body>
</html>