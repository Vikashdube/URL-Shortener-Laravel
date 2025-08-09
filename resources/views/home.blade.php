<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" 
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" 
        crossorigin="anonymous">
    <style>
        body {
            background: #f7f9fc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            width: 100%;
            max-width: 500px;
            border: none;
            margin-left: 320px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card p-4">
            <h3 class="text-center mb-4">🔗 URL Shortener</h3>

            <form action="/shorten" method="POST">
                @csrf
                <div class="form-group">
                    <label for="url">Enter Long URL</label>
                    <input type="url" name="url" class="form-control" id="url" placeholder="https://example.com/your/long/url" required>
                </div>

                <button type="submit" class="btn btn-primary">Shorten URL</button>
            </form>

        </div>
    </div>

</body>
</html>
