<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Midnight AI Challenge 2025 - Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="apple-touch-icon" sizes="57x57" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="57x57" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="60x60" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="72x72" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="76x76" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="114x114" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="120x120" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="144x144" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="152x152" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="icon" type="image/png" sizes="192x192" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="icon" type="image/png" sizes="32x32" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="icon" type="image/png" sizes="96x96" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="icon" type="image/png" sizes="16x16" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png">
<link rel="manifest" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/manifest.json">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="{{URL::asset('resources/views/adminview/assets')}}/favicon/ms-icon-144x144.png">
<meta name="theme-color" content="#ffffff">
<link rel="shortcut icon" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png" type="image/x-icon">
<link rel="icon" href="{{URL::asset('resources/views/adminview/assets')}}/favicon/favicon-16x16.png" type="image/x-icon">
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> --}}
    <style>
      
        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0);
            }
            50% {
                transform: translateY(-20px) translateX(10px);
            }
        }
        .float-animation {
            animation: float linear infinite;
        }
        body {
            background-color: #0B0C10;
        }
    </style>
</head>
<body>
    @yield('content')

    <script>
        // Smooth scroll function
        function scrollToForm() {
            document.getElementById('registration').scrollIntoView({ behavior: 'smooth' });
        }

        // File upload preview
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileUpload');
            const fileLabel = document.getElementById('fileLabel');
            
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    if (e.target.files.length > 0) {
                        fileLabel.innerHTML = '<i class="fas fa-file-pdf mr-2"></i>' + e.target.files[0].name;
                    }
                });
            }
        });
    </script>
</body>
</html>