<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create New Course</a>

    @forelse($courses as $course)
        <div>
            <h2>{{ $course->name }}</h2>
            <p>{{ $course->description }}</p>
            <p>Duration: {{ $course->duration }}</p>
            <p>Fee: {{ $course->fee }}</p>

            <a href="{{ route('courses.edit', $course) }}">Edit</a>

            <form method="POST" action="{{ route('courses.destroy', $course) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
        <hr>
    @empty
        <p>No courses found.</p>
    @endforelse

</body>
</html>