<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>タスク管理</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
            background: #f5f5f5;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .form-group {
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .task-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .task-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            gap: 10px;
        }
        .task-item:last-child {
            border-bottom: none;
        }
        .task-title {
            flex: 1;
            font-size: 16px;
        }
        .task-title.completed {
            text-decoration: line-through;
            color: #888;
        }
        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        .empty {
            text-align: center;
            color: #888;
            padding: 40px;
        }
    </style>
</head>
<body>
    <h1>タスク管理</h1>

    {{-- 成功メッセージ --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- バリデーションエラー --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
    @endif

    {{-- タスク追加フォーム --}}
    <div class="card">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="title" placeholder="新しいタスクを入力..." value="{{ old('title') }}">
                <button type="submit" class="btn-primary">追加</button>
            </div>
        </form>
    </div>

    {{-- タスク一覧 --}}
    <div class="card">
        @if($tasks->count() > 0)
            <ul class="task-list">
                @foreach($tasks as $task)
                    <li class="task-item">
                        {{-- 完了切り替えフォーム --}}
                        <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="checkbox"
                                   onchange="this.form.submit()"
                                   {{ $task->is_completed ? 'checked' : '' }}>
                        </form>

                        {{-- タスクタイトル --}}
                        <span class="task-title {{ $task->is_completed ? 'completed' : '' }}">
                            {{ $task->title }}
                        </span>

                        {{-- 削除フォーム --}}
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('削除しますか？')">削除</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="empty">タスクがありません</p>
        @endif
    </div>
</body>
</html>
