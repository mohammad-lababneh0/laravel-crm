<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Client</title>
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card shadow" style="max-width: 600px; margin: auto;">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Client: {{ $client->company }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('clients.update', $client->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company" class="form-control" value="{{ $client->company }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">VAT Number</label>
                        <input type="text" name="vat" class="form-control" value="{{ $client->vat }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ $client->address }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>