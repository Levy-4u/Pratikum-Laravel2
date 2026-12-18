<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 750px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="mb-4 fw-bold">To Do List</h3>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Tambah Tugas --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Tambah Tugas</h6>
                        <form action="/tasks" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Tugas</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm px-3">Tambah</button>
                        </form>
                    </div>
                </div>

                {{-- Daftar Tugas --}}
                <div class="card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Daftar Tugas</h6>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Tugas</th>
                                        <th>Deskripsi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($tasks as $task)
                                        <tr>
                                            <td class="fw-semibold">{{ $task->name }}</td>
                                            <td>{{ $task->description }}</td>
                                            <td>
                                                @if ($task->status === 'completed')
                                                    <span class="badge bg-success">completed</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="/tasks/{{ $task->id }}/edit" class="btn btn-outline-primary btn-sm">Edit</a>
                                                    <form action="/tasks/{{ $task->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Belum ada tugas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://jsdelivr.net"></script>
</body>
</html>
