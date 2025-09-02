<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <title>User Dashboard</title>
</head>
<body>
      <div class="container mt-5">
         <h1 class="mb-4">Item List</h1>
         <table class="table table-striped">
         <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Category</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity}}</td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->created_at }}</td> 
                    <td>{{ $item->updated_at }}</td>
                    <td>
                        <a href="{{ route('user.view', $item->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('user.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('user.delete', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
                            </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="buttons container text-center mb-4">
            <a href="{{ route('user.create') }}" class="btn btn-success m-2">Add New Item</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary m-2">Back to Dashboard</a>
        </div>
</body>
<footer>
    
</footer>
</html>
