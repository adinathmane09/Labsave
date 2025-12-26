@extends('layouts.app')

@section('content')
<div class="card p-4 shadow mx-auto" style="max-width:750px;">
    <div class="d-flex justify-content-between mb-2">
        <h4>Your Files</h4>
        
    </div>

    <!-- Copy Code -->
    <div class="input-group mb-3">
        <input id="code" class="form-control" value="{{ $data->share_code }}" readonly>
        <button class="btn btn-outline-secondary" onclick="copyCode()">Copy</button>
    </div>

     <!-- Text Data -->
    @if(!empty($data->text_data))
    <div class="mb-3 p-3 border rounded bg-light">
        <h6>Text</h6>
        <pre>{{ $data->text_data }}</pre>
    </div>
    @endif

    <!-- Files -->
 <ul class="list-group mb-3">
    @if(!empty($data->files))
        @foreach($data->files as $file)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $file['original'] }}</span>
                <a href="{{ asset('storage/uploads/'.$file['stored']) }}"
                   download="{{ $file['original'] }}"
                   class="btn btn-sm btn-primary">
                    Download
                </a>
            </li>
        @endforeach
    @else
        <li class="list-group-item text-center text-muted">
            No files available
        </li>
    @endif
</ul>

@if(!empty($data->files))
<a href="/download-zip/{{ $data->share_code }}"
   class="btn btn-success w-100 mb-2">
   Download All as ZIP
</a>
@endif



    <p class="text-center text-muted" id="timer"></p>
</div>

<script>
function copyCode() {
    navigator.clipboard.writeText(document.getElementById('code').value);
    alert("Code copied!");
}



let expiry = new Date("{{ $data->expires_at->toIso8601String() }}").getTime();

setInterval(() => {
    let now = new Date().getTime();
    let d = expiry - now;

    document.getElementById("timer").innerHTML =
        d > 0
        ? Math.floor(d/3600000)+"h "+Math.floor((d%3600000)/60000)+"m left"
        : "Expired";
}, 1000);
</script>
@endsection
