<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        button, .btn {
            display: inline-block;
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-add {
            background: #2563eb;
            color: white;
        }

        .btn-done {
            background: #16a34a;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .task {
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            background: #fafafa;
        }

        .task.done {
            background: #dcfce7;
        }

        .task h3 {
            margin: 0 0 8px;
        }

        .task p {
            margin: 0 0 12px;
            color: #444;
        }

        .status {
            display: inline-block;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
            margin-bottom: 10px;
            background: #e5e7eb;
        }

        .status.done {
            background: #16a34a;
            color: white;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .inline-form {
            display: inline;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 20px 0;
        }

        .form-title {
            margin-bottom: 10px;
            font-size: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>To-Do List</h1>
    @if(isset($task))
        <h2 class="form-title">Редактировать задачу</h2>
        <form method="POST" action="/tasks/{{ $task->id }}">
            @csrf
            @method('PUT')
            <input type="text" name="title" value="{{ $task->title }}" required>
            <textarea name="description">{{ $task->description }}</textarea>
            <button type="submit" class="btn btn-add">Сохранить</button>
            <a href="/" class="btn">Отмена</a>
        </form>
    @else
        <h2 class="form-title">Добавить задачу</h2>
        <form method="POST" action="/tasks">
            @csrf
            <input type="text" name="title" placeholder="Название задачи" required>
            <textarea name="description" placeholder="Описание"></textarea>
            <button type="submit" class="btn btn-add">Добавить</button>
        </form>
    @endif
    @if($tasks->count())
        @foreach($tasks as $item)
            <div class="task {{ $item->status === 'done' ? 'done' : '' }}">
                <div class="status {{ $item->status === 'done' ? 'done' : '' }}">
                    {{ $item->status }}
                </div>
                <h3>{{ $item->title }}</h3>
                <p>{{ $item->description }}</p>
                <div class="actions">
                    @if($item->status !== 'done')
                        <form method="POST" action="/tasks/{{ $item->id }}/complete" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-done">Выполнено</button>
                        </form>
                    @endif
                    <a href="/tasks/{{ $item->id }}/edit" class="btn btn-edit">Редактировать</a>
                    <form method="POST" action="/tasks/{{ $item->id }}" class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Удалить</button>
                    </form>
                </div>
            </div>
        @endforeach
    @else
        <div class="empty">Пока нет задач</div>
    @endif
</div>
</body>
</html>

