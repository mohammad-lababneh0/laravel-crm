@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">قائمة العملاء</h5>
        <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm px-3">إضافة عميل</a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-center">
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
                            <td><span class="badge bg-light text-dark border">{{ $client->vat }}</span></td>
                            <td class="text-muted">{{ Str::limit($client->address, 40) }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('clients.show', $client->id) }}" class="btn btn-outline-info btn-sm">عرض</a>
                                    <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-outline-primary btn-sm">تعديل</a>
                                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('حذف؟')">حذف</button>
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
        </div>
    </div>
</div>
@endsection