<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <div class="vh-100 d-flex justify align-items-center ">
        <div class="container w-25 shadow-lg p-4 rounded">
        <form action="{{url("/store")}}" method="POST">
             @csrf
            <h3 class="text-center">Add Student</h3>
            <div>
                <label for="form-label" class="mb-2">Name</label>
                <input type="text" class="form-control mb-3" placeholder="name" name="name" value="{{old('name')}}">
                @error("name")
                        <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div>
                <label for="form-label" class="mb-2">Subject</label>
                <input type="text" class="form-control mb-3" placeholder="subject" name="subject" value="{{old('subject')}}">
                @error("subject")
                    <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
            <div class="text-center">
                <a href="{{url("/")}}" type="submit" class="btn btn-danger ">Back</a>
                <button type="submit" class="btn btn-primary ">Submit</button>
            </div>

        </form>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

    </div>
    </div>
</body>
</html>
