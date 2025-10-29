<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Curriculum Vitae</title>
    @vite('resources/css/style2.css')
</head>
<body>

    <nav class="navbar">
        <ul>
            <li><a href="{{ url('/laravel') }}">Laravel</a></li>
            <li><a href="{{ url('/curriculum') }}" class="active">Curriculum Vitae</a></li>
            <li><a href="{{ url('/gallery') }}">Gallery</a></li>
        </ul>
    </nav>

    <div class="content">

        <div class="profile-section">
            <div class="profile-pic">
              
             <img src="{{ asset('storage/images/profile2.png') }}" alt="Profile Photo" class="profile-pic">

            </div>
            <div class="personal-info">
                <p><strong>Name:</strong> John Kevin Delos Santos</p>
                <p><strong>Address:</strong> Gun-ob Lapu-lapu City</p>
                <p><strong>Email:</strong> johnkevindelosantos@gmail.com</p>
                <p><strong>Phone:</strong> +63 927 227 8214</p>
            </div>
        </div>

        <h3>Objective</h3>
        <p>To obtain a position as an IT professional where I can apply my technical knowledge, creativity, and problem-solving skills to support organizational goals and continuous learning.</p>
        <br>
        <h3>Education</h3>
        <ul>
            <li><strong>BS Information Technology</strong> – University of Cebu Lapu - lapu and Mandaue (2023)</li>
            <li><strong>Senior High School (STEM)</strong> – Pajo National High School(2018–2020)</li>
            <li><strong>Junior High School</strong> – Pajo National High School (2014–2018)</li>
        </ul>
        <br>
        <h3>Skills</h3>
        <ul>
            <li>Web Development (HTML, CSS, Laravel)</li>
            <li>Database Management (MySQL, SQL Server)</li>
            <li>Basic Networking</li>
        </ul>
        <br>
        <h3>Experience</h3>
        <p><strong>Intern – Mactan Cebu International Airport Authority</strong> (2029)</p>
        <p>Assisted in managing schedules, processing check-ins and check-outs, performing administrative tasks, and ensuring smooth daily operations and a positive impression of the organization. </p>
        <br>
        <h3>Character Reference</h3>
        <p><strong>Mr. Vincent salazar</strong><br>
        Store Owner – Lapu-lapu City</p>
    </div>

</body>
</html>
