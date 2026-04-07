<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>

    <style>
        body {
            background: #f2f2f2; /* light grey */
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 70%;
            padding: 5px;
        }

        button {
            padding: 5px;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>To-Do List</h2>

    <form method="POST" action="/add">
        @csrf
        <input type="text" name="title">
        <button>Add</button>
    </form>

    <ul>
    @foreach($tasks as $task)
        <li>
            @if($task->completed)
                <s>{{ $task->title }}</s>
            @else
                {{ $task->title }}
            @endif

            <span>
                <a href="/toggle/{{ $task->id }}">✔</a>
                <a href="/delete/{{ $task->id }}">❌</a>
            </span>
        </li>
    @endforeach
    </ul>
</div>

</body>
</html>