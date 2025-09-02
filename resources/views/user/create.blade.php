<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <title>Create</title>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Create New Item</h1>
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Item Name</label>
                <input type="text" class='form-control' id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" class='form-control' id="price" name="price" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class='form-control' id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input class='form-control' id="quantity" name="quantity" rows="3" required></input>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <input type="text" class='form-control' id="category" name="category" required>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Create Item</button>
            </div>
        </form>
        <div class="buttons container text-center mb-4">
            <a href="{{ route('user.index') }}" class="btn btn-success m-2">Back to Items</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary m-2">Back to Dashboard</a>
        </div> 
</body>
</html>