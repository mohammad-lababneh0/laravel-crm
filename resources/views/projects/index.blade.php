<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Projects Management</title>
</head>
<body class="bg-light p-5">

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Projects Management</h2>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                        <tr>
                            <td>{{ $project->title }}</td>
                            <td>{{ $project->status }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $project->id }}">
                                    Delete (JS)
                                </button>

                                <form id="delete-form-{{ $project->id }}" action="{{ url('projects/'.$project->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const projectId = this.getAttribute('data-id');
                    
                    Swal.fire({
                        title: 'هل أنت متأكد؟',
                        text: "لن تستطيع التراجع عن هذا الحذف!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'نعم، احذف!',
                        cancelButtonText: 'إلغاء'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('delete-form-' + projectId).submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>