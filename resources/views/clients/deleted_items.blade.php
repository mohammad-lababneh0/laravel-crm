@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-danger">العملاء المحذوفين</h5>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary btn-sm px-3">العودة للقائمة</a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>اسم الشركة</th>
                        <th>الرقم الضريبي</th>
                        <th>تاريخ الحذف</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td class="fw-bold">{{ $client->company }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $client->vat }}</span></td>
                            <td class="text-muted">{{ $client->deleted_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <form action="{{ route('clients.restore', $client->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm px-3">استعادة</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-muted">سلة المحذوفات فارغة حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection