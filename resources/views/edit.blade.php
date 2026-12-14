<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="navbar">
        <h1>to do list</h1>
    </div>

    <form class="konten" method="post">
        @csrf
        <div class="konten-title">
            <h3>Task Management</h3>
        </div> 
        
        <div class="konten-body">
            
            <div class="card">
                <div class="card-input">
                    <label for="title">Title</label>
                    <input type="text" value="{{$task->title}}" name="title" id="title">
                </div>
            </div>
            
            <div class="card">
                <div class="card-input">
                    <label for="description">description</label>
                    <input type="text" value="{{$task->description}}" name="description" id="description">
                </div>
            </div>
            
            <button class="btn-create2">+ Create</button>
        </div>
        
        
    </form>
</body>
</html>