@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-5">
            <h4 class="text-primary mb-4 fw-bold">تعديل بيانات المشروع</h4>
            
            <form action="{{ route('projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">العميل</label>
                    <select name="client_id" class="form-select" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $project->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">عنوان المشروع</label>
                    <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
                </div>

               
                

                <div class="mb-4">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control" rows="4">{{ $project->description }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('projects.index') }}" class="btn btn-light border">إلغاء</a>
                    <button type="submit" class="btn btn-primary px-4">تحديث البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection