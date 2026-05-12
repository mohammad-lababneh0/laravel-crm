@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">المشاريع</h3>
    <div class="d-flex align-items-center">
        <a href="{{ route('projects.deleted') }}" class="btn btn-outline-secondary me-2" title="سلة المحذوفات">
            🗑️
        </a>
        <a href="{{ route('projects.create') }}" class="btn btn-primary px-4">إضافة مشروع</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<table class="table table-white table-striped shadow-sm text-center align-middle">
    <thead class="table-light">
        <tr>
            <th>العنوان</th>
            <th>العميل</th>
            <th>الحالة</th>
            <th>التاريخ</th>
            <th>العمليات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td class="fw-bold">{{ $project->title }}</td>
            <td>{{ $project->client->company ?? 'عميل غير معروف'}}</td>
            <td>
                <span class="badge bg-info text-dark">{{ $project->status }}</span>
            </td>
            <td>{{ $project->deadline }}</td>
            <td>
                <div class="btn-group">
                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info text-white">عرض</a>
                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-primary">تعديل</a>
                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline" onsubmit="return confirm('هل أنت متأكد من نقل هذا المشروع للسلة؟')">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection