<!DOCTYPE html>
<html>
<head>
    <title>Myzzone - View Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }
        .logo {
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <!-- Add your app logo here -->
{{--        <img src="/images/logo.png" alt="MyZZone" width="150">--}}
    </div>
    <h1>Opening Product...</h1>
    <p>If the app doesn't open automatically, please install our app:</p>
    <a id="storeLink" class="button" href="#">Get the App</a>
</div>

<script>
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Detect platform
        var isAndroid = /Android/i.test(navigator.userAgent);
        var isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);

        // Set the appropriate store URL based on platform
        var storeUrl = isAndroid ? "{{ $androidAppUrl }}" : "{{ $iosAppUrl }}";
        document.getElementById('storeLink').href = storeUrl;

        // Create an iframe for trying the deep link (more reliable than location.href)
        var iframe = document.createElement('iframe');
        iframe.style.display = 'none';
        iframe.src = "{{ $deepLinkUrl }}";
        document.body.appendChild(iframe);

        // Set timeout for fallback to app store
        setTimeout(function() {
            window.location.href = storeUrl;
        }, 2500); // Give more time before redirecting
    });
</script>
</body>
</html>