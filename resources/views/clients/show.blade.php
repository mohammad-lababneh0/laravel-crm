@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card p-5 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h3 class="text-primary fw-bold mb-0">تفاصيل العميل: {{ $client->company }}</h3>
                <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary">رجوع للقائمة</a>
            </div>

            <div class="row mb-5">
                <div class="col-md-4">
                    <label class="text-muted d-block small">اسم الشركة</label>
                    <span class="fw-bold fs-5">{{ $client->company }}</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted d-block small">الرقم الضريبي (VAT)</label>
                    <span class="fw-bold fs-5">{{ $client->vat }}</span>
                </div>
                <div class="col-md-4">
                    <label class="text-muted d-block small">العنوان</label>
                    <span class="fw-bold fs-5">{{ $client->address }}</span>
                </div>
            </div>

            <h4 class="text-secondary mb-3 border-bottom pb-2">المشاريع المرتبطة بهذا العميل</h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>عنوان المشروع</th>
                            <th>الحالة</th>
                            <th>تاريخ التسليم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($client->projects as $project)
                        <tr>
                            <td>{{ $project->title }}</td>
                            <td>{{ $project->status }}</td>
                            <td>{{ $project->deadline }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">لا يوجد مشاريع لهذا العميل حالياً.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-start mt-4">
                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning fw-bold">تعديل بيانات العميل</a>
            </div>
        </div>
    </div>
</div>
@endsection