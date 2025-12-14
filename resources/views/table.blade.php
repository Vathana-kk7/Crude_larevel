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
        <a href="{{url("/addstudent")}}" class="btn btn-primary mt-5 mb-2" type="submit ">Add Students</a>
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
                    @foreach ($data as $val)
                        <tr>
                            <td>{{$val['id']}}</td>
                            <td>{{$val['name']}}</td>
                            <td>{{$val['subject']}}</td>
                            <td class="d-flex gap-3">
                                <a href="{{url("/show",$val['id'])}}" class="btn btn-warning" >View</ា>
                                <a href="{{url("/destroy",$val['id'])}}" class="btn btn-danger" >Remove</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
        </table>
    </div>
</body>
</html>
