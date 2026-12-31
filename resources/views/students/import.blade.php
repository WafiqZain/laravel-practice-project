    <div class=container">

    <h2>Import Students from CSV</h2>
    
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.import') }}"
        method="POST"
        enctype="multipart/form-data">
        
        @csrf

        <div class="mb-3">
            <label class="form-label">CSV File</label>

            <input type="file"
                name="file"
                class="form-control"
                accept=".csv"
                required>
        </div>

        <br>

        <button type="submit" class="btn btn-primary">Import Students</button>

        <a href="{{ route('students.index') }}"
            class="btn btn-secondary">Back</a>
    </form>
</div>
