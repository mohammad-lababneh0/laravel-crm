@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-5 shadow-sm">
            <h4 class="text-primary mb-4 fw-bold">تعديل بيانات العميل</h4>
            
            <form action="{{ route('clients.update', $client->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">اسم الشركة</label>
                    <input type="text" name="company" class="form-control" value="{{ $client->company }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">  (VAT)</label>
                    <input type="text" name="vat" class="form-control" value="{{ $client->vat }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">العنوان</label>
                    <textarea name="address" class="form-control" rows="3" required>{{ $client->address }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('clients.index') }}" class="btn btn-light border">إلغاء</a>
                    <button type="submit" class="btn btn-primary px-4">تحديث البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection