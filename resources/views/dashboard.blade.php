<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <pre>
        <h2>
            Nama gue : {{$nama}}
            alamat nye di : {{$alamat}}
        </h2>
    </pre>
    <h3>
        <a href="{{route ('daftar')}}">Edit </a>
        <br>    
    <a href="{{route ('welcome') }}"> Home </a>
    </h3>
</body>
</html>