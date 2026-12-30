<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/boosted@5.2.3/dist/css/boosted.min.css" rel="stylesheet" integrity="sha384-zYFw+mxKy6r9zpAc1NoGiYBfQmxfvg7ONEMr81WeU+WLPPaLC9QTrNGFJTBi3EIn" crossorigin="anonymous">
    <title>balqa Jury Sheet</title>
</head>
<body>
<a href="/irbid-export-jury-sheet" class="btn btn-primary">download-excel</a>

<table class="table table-striped">
    <thead>
    <tr>
        <th scope="col">#</th>
        <th scope="col">personal_img</th>
        <th scope="col">personal_img_url</th>
        <th scope="col">Name English</th>
        <th scope="col">Name Arabic</th>
        <th scope="col">Gender</th>
        <th scope="col">Email</th>
        <th scope="col">Mobile</th>
        <th scope="col">Age</th>
        <th scope="col">Education</th>
        <th scope="col">Field</th>
        {{--     <th scope="col">id_img</th>
             <th scope="col">id_img_url</th>
             <th scope="col">vaccination_img</th>
             <th scope="col">vaccination_img_url</th>
        --}} </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{$user->id}}</td>
            <td><img width="200px" src="{{'https://balqa.orangecodingacademy.com/storage/'.$user->personal_img}}"></td>
            <td>https://balqa.orangecodingacademy.com/storage/{{$user->personal_img}}</td>
            <td>{{Str::title($user->en_first_name. ' '. $user->en_second_name.' '.$user->en_third_name.' '.$user->en_last_name)}}</td>
            <td>{{$user->ar_first_name. ' '. $user->ar_second_name.' '.$user->ar_third_name.' '.$user->ar_last_name}}</td>
            <td>{{$user->gender ==0 ? 'Male' :'Female'}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->mobile}}</td>
            @php($dop = $user->year.'-'.$user->month.'-'.$user->day)

            <td>{{\Carbon\Carbon::parse($dop)->age}}</td>
            <td>{{$user->educational_level}}</td>
            <td>{{$user->field}}</td>
            {{-- <td><img width="200px" src="{{'https://irbid.orangecodingacademy.com/storage/'.$user->id_img}}"></td>
             <td>https://irbid.orangecodingacademy.com/storage/{{$user->id_img}}</td>
             <td><img width="200px" src="{{'https://irbid.orangecodingacademy.com/storage/'.$user->vaccination_img}}"></td>
             <td>https://irbid.orangecodingacademy.com/storage/{{$user->vaccination_img}}</td>
        --}} </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
