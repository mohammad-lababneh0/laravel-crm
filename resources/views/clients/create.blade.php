<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fc; }
        .card { border: none; border-radius: 12px; }
        .card-header { border-radius: 12px 12px 0 0 !important; background-color: #4e73df !important; }
        .form-label { font-weight: bold; color: #4e73df; }
        .form-control:focus { border-color: #4e73df; box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1); }
        
        .btn-save { 
            background-color: #1cc88a; 
            border: none; 
            color: white; 
            font-weight: bold; 
            padding: 10px 30px; 
            transition: all 0.3s;
        }
        .btn-save:hover { 
            background-color: #17a673; 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(28, 200, 138, 0.3);
        }

        .back-link { 
            text-decoration: none; 
            color: #858796; 
            font-weight: 500; 
            transition: color 0.2s;
        }
        .back-link:hover { color: #4e73df; }
    </style>
</head>
<body class="p-5">

    <div class="container">
        <div class="card shadow mx-auto" style="max-width: 600px;">
            <div class="card-header py-3 text-white text-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-user-plus me-2"></i>Create New Client
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company" class="form-control" placeholder="Enter company name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">VAT Number</label>
                        <input type="text" name="vat" class="form-control" placeholder="e.g. 0000" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter full address" required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-save shadow-sm w-100 mb-3">
                            <i class="fas fa-check-circle me-1"></i> Save Client
                        </button>
                        
                        <a href="{{ route('clients.index') }}" class="back-link">
                            <i class="fas fa-arrow-left me-1"></i> Back to list
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>