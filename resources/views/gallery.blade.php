<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    @vite(['resources/css/style3.css'])
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="{{ url('/laravel') }}">Laravel</a></li>
            <li><a href="{{ url('/curriculum') }}">Curriculum Vitae</a></li>
            <li><a href="{{ url('/gallery') }}">Gallery</a></li>
        </ul>
    </nav>

    <div class="content">
        <h2>My Gallery</h2>

        <div class="gallery">
            <div class="photo">   <img src="{{ asset('storage/images/1.jpg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/2.png') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/3.png') }}" alt="Photo 1" ></div>

            <div class="photo">   <img src="{{ asset('storage/images/4.jpg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/5.jpg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/6.jpg') }}" alt="Photo 1" ></div>

            <div class="photo">   <img src="{{ asset('storage/images/7.jpg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/8.jpg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/9.png') }}" alt="Photo 1" ></div>

           <div class="photo">   <img src="{{ asset('storage/images/10.JPG') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/11.jpeg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/12.JPG') }}" alt="Photo 1" ></div>

            <div class="photo">   <img src="{{ asset('storage/images/13.jpeg') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/14.JPG') }}" alt="Photo 1" ></div>
            <div class="photo">   <img src="{{ asset('storage/images/15.png') }}" alt="Photo 1" ></div>
        </div>
    </div>
</body>
</html>
