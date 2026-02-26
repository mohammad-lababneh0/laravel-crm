<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fc; }
        .main-card { border: none; border-radius: 15px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15); }
        .card-header { background-color: #fff; border-bottom: 1px solid #e3e6f0; border-radius: 15px 15px 0 0 !important; }
        .table thead { background-color: #212529; color: white; }
        .btn-add { background-color: rgb(0, 255, 76); border: none; color: white; font-weight: bold; border-radius: 8px; }
        .btn-add:hover { background-color: rgb(0, 255, 76); color: white; }
        .badge-vat { background-color: #f1f3f9; color: #4e73df; border: 1px solid #e3e6f0; }
        .btn-action { padding: 0.25rem 0.6rem; font-size: 0.85rem; border-radius: 6px; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-view { color: #36b9cc; border: 1px solid #36b9cc; }
        .btn-view:hover { background-color: #36b9cc; color: white; }
        .btn-edit { color: #4e73df; border: 1px solid #4e73df; }
        .btn-edit:hover { background-color: #4e73df; color: white; }
        .btn-delete { color: #e74a3b; border: 1px solid #e74a3b; background: none; }
        .btn-delete:hover { background-color: #e74a3b; color: white; }
    </style>
</head>
<body class="p-5">
    <div class="container">
        <div class="card main-card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users-cog me-2"></i>Clients Management
                </h4>
                <a href="{{ route('clients.create') }}" class="btn btn-add shadow-sm">
                    <i class="fas fa-plus-circle me-1"></i> Add New Client
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>VAT Number</th>
                                <th>Address</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clients as $client)
                            <tr>
                                <td class="fw-bold">{{ $client->company }}</td>
                                <td><span class="badge badge-vat px-3 py-2">{{ $client->vat }}</span></td>
                                <td class="text-muted">{{ Str::limit($client->address, 30) }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('clients.show', $client->id) }}" class="btn btn-action btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-action btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-action btn-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>