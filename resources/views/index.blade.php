<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
    <meta charset="UTF-8">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .todo-card {
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .completed {
            text-decoration: line-through;
            color: gray;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">To Do List</h2>

    <!-- Add Task -->
    <div class="card todo-card mb-4">
        <div class="card-body">
            <form method="POST" action="{{route('tasks.store')}}">
                @csrf
                <div class="input-group">
                    <input type="text" name="title" class="form-control" placeholder="Enter new task...">
                    <button class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Task List -->
    <div class="card todo-card">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Task</th>
                        <th>Status</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    

@foreach($task as $tasks)
<tr>
      <td>{{$loop->iteration}}</td>
    <td>{{ $tasks->title }}</td>
    <td>
        @if($tasks->is_completed)
            Completed
        @else
            Pending
        @endif
    </td>
   <td>
<form method="POST" action="{{ route('tasks.complete', $tasks->id) }}">
    @csrf
    @method('PUT')

    <button type="submit" class="btn btn-success">
        {{ $tasks->is_completed ? 'Undo' : 'Complete' }}
    </button>
</form>
    </td>  
    <td>
<form method="POST" action="{{ route('tasks.delete', $tasks->id) }}">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-danger">
        Delete
    </button>
</form>

    </td>  
</tr>
@endforeach     
     
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>