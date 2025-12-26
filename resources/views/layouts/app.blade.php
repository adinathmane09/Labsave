<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LabSave</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .btn-primary, .btn-success {
            min-width: 120px;
        }
       .dark-btn {
            position: absolute;      /* position relative to navbar */
            top: 8px;               /* distance from top */
            right: 15px;             /* slight distance from right edge */
            background-color: #ffffff !important;
            padding: 7px 14px !important;
            font-size: 16px !important;
            border-radius: 8px !important;
            transition: all 0.3s ease;
        }

        .dark-btn:hover {
            background-color: #f2f2f2 !important;
            transform: scale(1.05);
        }


    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-5">
      <div class="container">
        <a class="navbar-brand" href="/">LabSave</a>
        <div>
          <a class="btn btn-light me-2" href="/">Upload</a>
          <a class="btn btn-light" href="/access">Access</a>
          <button class="btn btn-outline-dark btn-light btn-sm dark-btn" onclick="toggleDark()">
                🌙
          </button>
        </div>
      </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
    <script>
        console.log("made by Adi ")
function toggleDark() {
    document.body.classList.toggle('bg-dark');
    document.body.classList.toggle('text-light');

    // Save preference
    localStorage.setItem(
        'darkMode',
        document.body.classList.contains('bg-dark')
    );
}

// Load preference
if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('bg-dark', 'text-light');
}
</script>
</body>
</html>
