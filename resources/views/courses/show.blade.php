
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>

    <h1>Course Details</h1>

    <h2>{{ $course->name }}</h2>

    <p>Description: {{ $course->description }}</p>
    <p>Duration: {{ $course->duration }}</p>
    <p>Fee: {{ $course->fee }}</p>
    <p>Difficulty: {{ $course->difficulty }}</p>

    <p>
        Status:
        {{ $course->is_active ? 'Active' : 'Inactive' }}
    </p>

    <a href="{{ route('courses.edit', $course) }}">Edit Course</a>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>