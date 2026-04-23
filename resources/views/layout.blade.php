<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard</title>

    {{-- Redirect if not logged in --}}
    @if(!Session::has('DATA'))
        <script>
            window.location.href = "{{ url('admin/login') }}";
        </script>
    @endif

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    {{-- FontAwesome --}}
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    {{-- SB Admin 2 CSS --}}
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- DataTables CSS --}}
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

<div id="wrapper">

    <!-- SIDEBAR -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('admin') }}">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-laugh-wink"></i>
            </div>
            <div class="sidebar-brand-text mx-3">Admin</div>
        </a>

        <hr class="sidebar-divider my-0">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <!-- Interface -->
        <div class="sidebar-heading">Interface</div>

        <!-- Enseignant -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#enseignantMenu">
                <i class="fas fa-school"></i>
                <span>Enseignant</span>
            </a>
            <div id="enseignantMenu" class="collapse">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ url('admin/enseignant/create') }}">Ajouter</a>
                    <a class="collapse-item" href="{{ url('admin/enseignant') }}">Liste</a>
                </div>
            </div>
        </li>

        <!-- Apprenant -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#apprenantMenu">
                <i class="fas fa-user"></i>
                <span>Apprenant</span>
            </a>
            <div id="apprenantMenu" class="collapse">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ url('admin/apprenant/create') }}">Ajouter</a>
                    <a class="collapse-item" href="{{ url('admin/apprenant') }}">Liste</a>
                </div>
            </div>
        </li>

        <!-- Formation -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#formationMenu">
                <i class="fas fa-folder"></i>
                <span>Formation</span>
            </a>
            <div id="formationMenu" class="collapse">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ url('admin/formations/create') }}">Ajouter</a>
                    <a class="collapse-item" href="{{ url('admin/formations') }}">Liste</a>
                </div>
            </div>
        </li>

        <!-- Cours -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#coursMenu">
                <i class="fas fa-file"></i>
                <span>Cours</span>
            </a>
            <div id="coursMenu" class="collapse">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ url('admin/cours/create') }}">Ajouter</a>
                    <a class="collapse-item" href="{{ url('admin/cours') }}">Liste</a>
                </div>
            </div>
        </li>

        <!-- Quiz -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#quizMenu">
                <i class="fas fa-box"></i>
                <span>Quiz</span>
            </a>
            <div id="quizMenu" class="collapse">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ url('admin/quiz/create') }}">Ajouter</a>
                    <a class="collapse-item" href="{{ url('admin/quiz/index') }}">Liste</a>
                </div>
            </div>
        </li>

        <hr class="sidebar-divider">

        <!-- Logout -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/logout') }}">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

    <!-- CONTENT -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            <!-- TOPBAR -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

                <h5 class="ml-3 mt-2">Dashboard</h5>

            </nav>

            <!-- PAGE CONTENT -->
            <div class="container-fluid">

                @yield('Content')

            </div>

        </div>

        <!-- FOOTER -->
        <footer class="sticky-footer bg-white">
            <div class="container text-center">
                <span>Copyright &copy; 2026</span>
            </div>
        </footer>

    </div>

</div>

<!-- JS -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

@yield('scripts')

</body>
</html>