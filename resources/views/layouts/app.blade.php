<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMARET</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f1f0;
            color: #1a1a1a;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            width: 250px;
            background: #fff6f6;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            left: -250px;
            transition: 0.3s;
            z-index: 999;
        }
        .sidebar.open { left: 0; }
        .sidebar a {
            display: flex;
            align-items: center;
            padding: 15px;
            color: #80000f;
            text-decoration: none;
            border-bottom: 1px solid #ddd;
            transition: all 0.3s ease;
        }
        .sidebar a:hover {
            background-color: #f8d7da; /* Efek hover */
            padding-left: 20px; /* Sedikit geser kanan */
        }
        .sidebar a i { margin-right: 10px; }
        .sidebar a span { display: none; }
        .sidebar.open a span { display: inline; }
        .content { 
            margin-left: 0; 
            padding: 20px; 
            transition: margin-left 0.3s;
        }

        .title {
            background: #f9f1f0;
            font-family: 'Segoe UI', sans-serif;
            font-size: 40px;
            font-style: italic; /* Bikin miring */
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3); /* Tambah shadow lembut */
        }
        .si-part {
            color: #b6252a;
        }

        .maret-part {
            color: #0A0A00;
        }

        .header {
            background: linear-gradient(to right, #aa1945 , #80000f );
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .hamburger {
            font-size: 28px;
            cursor: pointer;
            color: #f9f1f0;
            transition: all 0.3s ease-in-out;
        }

        .copyright {
            position: absolute;
            bottom: 20px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 0.9em;
            color: #333;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .hamburger {
                margin-bottom: 10px;
            }
        }

        /* striped-table: selang-seling baris terang-gelap */
        table.striped-table tr:nth-child(even) {
            background-color: #ffeeee;
        }
        table.striped-table tr:nth-child(odd) {
            background-color: #fff6f6;
        }
        table.striped-table tbody tr:hover {
            background-color: #f8d7da;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h2 class="title text-center py-3">
            <span class="si-part">SI</span><span class="maret-part">MARET</span>
        </h2>
        <a href="{{ route('home') }}"><i class="fas fa-home"></i> <span>Dashboard</span></a>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('projects.index') }}"><i class="fas fa-list"></i> <span>Daftar Proyek</span></a>
            <a href="{{ route('materials.index') }}"><i class="fas fa-box"></i> <span>Daftar Material</span></a>
            <a href="{{ route('requests.index') }}"><i class="fas fa-box-open"></i> <span>Permintaan Material</span></a>
            <a href="{{ route('rekap.index') }}"><i class="fas fa-clipboard-list"></i> <span>Rekap Material</span></a>
        @elseif(auth()->user()->role === 'waspang')
            <a href="{{ route('projects.index') }}"><i class="fas fa-list"></i> <span>Proyek</span></a>
            <a href="{{ route('materials.index') }}"><i class="fas fa-box"></i> <span>Material</span></a>
            <a href="{{ route('requests.index') }}"><i class="fas fa-box-open"></i> <span>Permintaan Material</span></a>
            <a href="{{ route('rekap.index') }}"><i class="fas fa-clipboard-list"></i> <span>Rekap Material</span></a>
        @endif

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <div class="copyright">© 2025 Project</div>
    </div>

    <!-- Main Content -->
    <div class="content" id="content">
        <div class="header">
            <div class="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </div>

            <!-- Dropdown Profile Menu -->
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle text-dark" type="button" id="dropdownMenuButton"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ ucfirst(auth()->user()->name ?? 'User') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log Out</a>
                </div>
            </div>
        </div>

        <div class="welcome">
            @yield('content')
        </div>
    </div>

    <!-- jQuery + Popper.js v1 + Bootstrap 4 -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebar = document.getElementById("sidebar");
            const content = document.getElementById("content");

            // Cek apakah sidebar sebelumnya terbuka
            if (localStorage.getItem("sidebar") === "open") {
                sidebar.classList.add("open");
                content.style.marginLeft = "250px";
            }

            // Toggle sidebar + simpan status
            window.toggleSidebar = function () {
                sidebar.classList.toggle("open");
                const isOpen = sidebar.classList.contains("open");
                content.style.marginLeft = isOpen ? "250px" : "0";
                localStorage.setItem("sidebar", isOpen ? "open" : "closed");
            };
        });
    </script>
</body>
</html>
