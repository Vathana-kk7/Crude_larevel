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
    <div class="container">
        <a href="{{url("/")}}" class="btn btn-primary mt-5 mb-2" type="submit ">Back</a>
        <table class="table border  ">
            <thead class="bg-danger text-white">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>subject</th>
                    <th>Action</th>
                </tr>
            </thead>
                <tbody>
                        <tr>
                            <td>{{$select['id']}}</td>
                            <td>{{$select['name']}}</td>
                            <td>{{$select['subject']}}</td>
                            <td class="d-flex gap-3">
                                <a href="{{url("/edite",$select['id'])}}" class="btn btn-warning" >Edit</a>
                                <a href="{{url("/destroy",$select['id'])}}" class="btn btn-danger" >Delete</a>
                            </td>
                        </tr>
                </tbody>
        </table>
    </div>
</body>
</html>
