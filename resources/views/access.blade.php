@extends('layouts.app')

@section('content')
<div class="card mx-auto shadow p-4" style="max-width:400px;">
    <h2 class="mb-3 text-center">Access Files</h2>
    <form method="POST" action="{{ url('/fetch') }}">
        @csrf
        <div class="mb-3">
            <input type="text" name="code" maxlength="6" class="form-control" placeholder="Enter 6-digit code" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Access</button>
    </form>
</div>
@endsection
