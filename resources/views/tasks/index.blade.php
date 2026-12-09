<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
</head>
<body>

    <h1>My Tasks</h1>

    @foreach ($tasks as $task)
        <div>
            <h3>{{ $task['title'] }}</h3>
            <p>Status: {{ $task['status'] }}</p>
            <a href="{{ route('tasks.show', $task['id']) }}">
                View Task
            </a>
        </div>
        <hr>
    @endforeach

</body>
</html>