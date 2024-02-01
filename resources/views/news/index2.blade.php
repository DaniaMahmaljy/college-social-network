<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="images/fav.png" type="image/png" sizes="16x16">

    <link rel="stylesheet" href="css/main.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/color.css">
    <link rel="stylesheet" href="css/responsive.css">

</head>
<body>
    <div class="col-lg-6 mx-auto mt-5">
        @foreach ($news as $news)
            <div class="central-meta">
                <div class="about">
                    <div class="personal">
                        <h5 class="f-title"><i class=""></i>{{$news->title}}</h5>
                        <p>{!!$news->content!!}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
