@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">إضافة مشروع جديد</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('projects.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">العميل</label>
                        <select name="client_id" class="form-select" required>
                            <option value="">اختر العميل...</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->company }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">عنوان المشروع</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">الوصف</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('projects.index') }}" class="btn btn-light border">إلغاء</a>
                        <button type="submit" class="btn btn-primary px-4">حفظ المشروع</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection