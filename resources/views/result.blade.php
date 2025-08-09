<!DOCTYPE html>
<html>
<head>
    <title>Shortened URL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" 
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" 
        crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            max-width: 500px;
            width: 100%;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border: none;
        }
    </style>
</head>
<body>

    <div class="card text-center">
        <h4 class="mb-3">🎉 Your Shortened URL</h4>
        <p class="lead">
            <a href="{{ $shortUrl }}" target="_blank">{{ $shortUrl }}</a>
        </p>
        <a href="/" class="btn btn-primary mt-3">Shorten Another URL</a>
    </div>

</body>
</html>
