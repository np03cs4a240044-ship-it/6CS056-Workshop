
<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
</head>
<body>

    <h1>Create New Course</h1>

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        @include('courses._form')

        <button type="submit">Save Course</button>
    </form>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>