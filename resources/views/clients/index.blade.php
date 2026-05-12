@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-primary fw-bold">قائمة العملاء</h3>
    <div class="d-flex">
        <a href="{{ route('clients.deleted') }}" class="btn btn-outline-secondary me-2">
            🗑️
        </a>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">إضافة عميل</a>
    </div>
</div>

<table class="table table-white table-striped shadow-sm text-center align-middle">
    <thead class="table-light">
        <tr>
            <th>اسم الشركة</th>
            <th>الرقم الضريبي</th>
            <th>العنوان</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
        @forelse($clients as $client)
            <tr>
                <td class="fw-bold">{{ $client->company }}</td>
                <td>{{ $client->vat }}</td>
                <td>{{ $client->address }}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('clients.show', $client->id) }}" class="btn btn-sm btn-info text-white">عرض</a>
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-primary">تعديل</a>
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="py-5 text-muted">لا يوجد بيانات لعرضها حالياً.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection