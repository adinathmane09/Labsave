@extends('layouts.app')

@section('content')
<div class="card p-4 shadow mx-auto" style="max-width:650px;">
    <h3 class="text-center mb-3">Upload Files</h3>

    <form method="POST" action="/upload" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Select Files (Max 50MB each)</label>
            <input type="file" name="files[]" class="form-control" multiple required>
        </div>

        <div class="mb-3">
            <label class="form-label">Paste Code / Text (Optional)</label>
            <textarea name="text_data" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Expiry</label>
            <select name="expiry" class="form-select">
                <option value="24">24 Hours</option>
                <option value="48">48 Hours</option>
            </select>
        </div>

        <button class="btn btn-primary w-100">Upload</button>
    </form>
</div>
@endsection
