





<form action="{{ route('projects.store') }}" method="POST">




    @csrf
    <div class="mb-3">
        <label>Project Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Assigned client</label>
<select name="client_id" class="form-select" required>
    <option value="">Choose a client...</option>
    @foreach($clients as $client)
        <option value="{{ $client->id }}">{{ $client->company }}</option>
    @endforeach
</select>
    </div>
    
    <button type="submit" class="btn btn-primary">Save Project</button>
</form>