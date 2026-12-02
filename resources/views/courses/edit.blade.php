
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        @include('courses._form')

        <button type="submit">Update Course</button>
    </form>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>