@extends('layouts.app')

@section('content')
<div class="card p-4 shadow-sm">
    <h3 class="text-primary mb-4">إضافة عميل جديد</h3>
    
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">  (Company)</label>
            <input type="text" name="company" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">  (VAT)</label>
            <input type="text" name="vat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold"> (Address)</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('clients.index') }}" class="btn btn-light border">إلغاء</a>
            <button type="submit" class="btn btn-primary px-4">حفظ العميل</button>
        </div>
    </form>
</div>
@endsection