@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>المشاريع</h3>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">إضافة مشروع</a>
</div>

<table class="table table-white table-striped shadow-sm">
    <thead>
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
            <td>{{ $project->title }}</td>
            <td>{{ $project->client->company }}</td>
            <td>{{ $project->status }}</td>
            <td>{{ $project->deadline }}</td>
            <td>
                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info text-white">عرض</a>
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-primary">تعديل</a>
                <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">حذف</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection