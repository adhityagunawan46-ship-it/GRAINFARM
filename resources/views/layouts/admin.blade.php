<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GrainFarm Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>

<body>

<div class="wrapper">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Main Content --}}
    <div class="main-content">

        {{-- Topbar --}}
        @include('partials.topbar')

        {{-- Isi halaman --}}
        <div class="content">

            @yield('content')

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
<script>

const dropdown=document.getElementsByClassName("dropdown-btn");

for(let i=0;i<dropdown.length;i++){

    dropdown[i].addEventListener("click",function(){

        this.classList.toggle("active");

        let content=this.nextElementSibling;

        if(content.style.display==="block"){

            content.style.display="none";

        }else{

            content.style.display="block";

        }

    });

}
</script>
</html>