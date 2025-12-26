@extends('layouts.app')

@section('content')
<div class="card mx-auto shadow p-4 text-center" style="max-width:400px;">
    <h2 class="mb-3 text-success">Upload Successful ✅</h2>

    <p class="mb-2">Your access code:</p>

    <input id="code" class="form-control text-center fw-bold mb-3"
           value="{{ $code }}" readonly>

    <button class="btn btn-outline-secondary w-100 mb-3"
            onclick="copyCode()">
        Copy Code
    </button>

    <a href="/access" class="btn btn-success w-100">
        Go to Access Page
    </a>
</div>

<script>
function copyCode() {
    navigator.clipboard.writeText(document.getElementById('code').value);
    alert("Code copied!");
}
</script>
@endsection
