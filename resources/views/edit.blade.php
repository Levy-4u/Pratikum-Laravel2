<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="mb-4 fw-bold">Edit Tugas</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <form action="/tasks/{{ $task->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Nama Tugas</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $task->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" required>{{ old('description', $task->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>pending</option>
                                    <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>completed</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm px-3">Simpan</button>
                            <a href="/" class="btn btn-outline-secondary btn-sm px-3">Batal</a>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>