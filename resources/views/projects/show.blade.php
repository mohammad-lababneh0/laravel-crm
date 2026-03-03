@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-5">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h3 class="text-primary fw-bold mb-0">{{ $project->title }}</h3>
                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">رجوع للقائمة</a>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="text-muted d-block small">الشركة / العميل</label>
                    <span class="fw-bold">{{ $project->client->company }}</span>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="text-muted d-block small">تاريخ التسليم</label>
                    <span class="text-danger fw-bold">{{ $project->deadline }}</span>
                </div>
                <div class="col-12 mb-4">
                    <label class="text-muted d-block small">وصف المشروع</label>
                    <div class="bg-light p-3 rounded mt-2 border">{{ $project->description }}</div>
                </div>
            </div>

            <div class="text-start mt-3">
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning fw-bold">تعديل هذا المشروع</a>
            </div>
        </div>
    </div>
</div>
@endsection