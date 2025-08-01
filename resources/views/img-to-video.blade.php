

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<div class="container">

<div class="card">

<h1>Generate Video</h1>

 

<form action="/generate-video" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="images[]" multiple required>
    <input type="file" name="audio" required>
    <button type="submit">Create Animated Video</button>
</form>

    
</div>

<div class="card">

<h1>Extract Image</h1>

<form action="/extract-image" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="video" required>
    <button type="submit">Extract Image</button>
</form>

</div>
</body>
</html>