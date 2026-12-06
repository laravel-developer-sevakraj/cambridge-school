
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Cambridge International School')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- icon links -->
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <!-- Sidebar -->

    <div class="sidebar">

        <div class="logo">
            <i class="fas fa-utensils"></i>
            <span>Cambridge School</span>
        </div>

       
        <a href="/admin/dashboard" class="active">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        

        <!-- <a href="#">
            <i class="fas fa-hamburger"></i>
            <span>Toppers</span>
        </a> -->

       
<!-- 
        <a href="#">
            <i class="fas fa-calendar-check"></i>
            <span>Registion</span>
        </a> -->

        <a href="/admin/contacts">
            <i class="fas fa-envelope"></i>
            <span>Contact Messages</span>
        </a>

      
        <a href="/">
            <i class="fas fa-cog"></i>
            <span>Home</span>
        </a>

        <!-- <a href="">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a> 
        <a href="{{ route('admin.logout') }}">
    Logout
</a> -->
        <!-- <form action="{{ route('admin.logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form> -->

<form action="{{ route('admin.logout') }}" method="POST">
    @csrf

   

     <button type="submit" class="btn btn-success">
       <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
    </button>
           
        
</form>

    </div>


    <!-- Main Content -->

    <div class="main-content">

        <!-- Navbar -->

        <nav class="navbar">

            <h4>Dashboard</h4>

            <div class="admin-info">
                <i class="fas fa-user-circle"></i>
                <span>Admin</span>
            </div>

        </nav>
          
        
       @yield('body')


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
