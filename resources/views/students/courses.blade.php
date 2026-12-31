<!DOCTYPE html>
<html>
<head>
    <title>Course Edit Form</title>
</head>

<body>
    <h2>Manage Course Enrolments</h2>

    <h3>Student: {{ $student->name }}</h3>

    <form action="{{ route('students.courses.update', $student->id) }}" method="POST">

        @csrf
        @method('PUT')

        @foreach ($courses as $course)

            <div>
                <label>
                    <input
                        type="checkbox"
                        name="courses[]"
                        value="{{ $course->id }}"
                        {{ $student->courses->contains('id', $course->id) ? 'checked' : '' }}
                    >

                    {{ $course->name }}
                </label>
            </div>
        
        @endforeach

        <br>

        <button type="submit">Save Enrolments</button>

    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Student List</a>
</html>
</body>