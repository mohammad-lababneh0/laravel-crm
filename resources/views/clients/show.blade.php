<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fc; padding-top: 80px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); }
        .card-header { background: #4e73df; color: white; border-radius: 15px 15px 0 0 !important; }
        .info-label { color: #4e73df; font-weight: bold; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 5px; }
        .info-value { font-size: 1.1rem; color: #3a3b45; background: #f8f9fc; padding: 12px; border-radius: 10px; border-left: 4px solid #4e73df; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container text-center mb-4">
         <a href="{{ route('clients.index') }}" class="btn btn-link text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
         </a>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card mt-2">
                    <div class="card-header p-3 text-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Client Profile</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-12">
                                <label class="info-label">Company Name</label>
                                <div class="info-value fw-bold">{{ $client->company }}</div>
                            </div>
                            <div class="col-12">
                                <label class="info-label">VAT Identification Number</label>
                                <div class="info-value">{{ $client->vat }}</div>
                            </div>
                            <div class="col-12">
                                <label class="info-label">Physical Address</label>
                                <div class="info-value">{{ $client->address }}</div>
                            </div>
                        </div>
                        <div class="d-grid mt-3">
                            <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-primary p-2 fw-bold shadow-sm" style="background-color: #4e73df; border: none;">
                                <i class="fas fa-edit me-1"></i> Update Client Info
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>