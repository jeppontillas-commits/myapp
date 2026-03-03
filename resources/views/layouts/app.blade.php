<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Blog')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
        }

        /* Navbar Styles */
        nav {
            background-color: #2a2a2a;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
            list-style: none;
        }

        .nav-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: #fff;
        }

        .nav-links a.active {
            color: #fff;
            font-weight: bold;
        }

        .nav-right {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-box {
            display: flex;
            align-items: center;
        }

        .search-box input {
            padding: 0.5rem 1rem;
            border: 1px solid #555;
            border-radius: 4px;
            background-color: #333;
            color: #fff;
            width: 200px;
            font-size: 0.9rem;
        }

        .search-box input::placeholder {
            color: #999;
        }

        .search-box input:focus {
            outline: none;
            border-color: #ffc107;
            background-color: #444;
        }

        .btn {
            padding: 0.5rem 1.2rem;
            border: 1px solid #555;
            background-color: transparent;
            color: #ccc;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            color: #fff;
            border-color: #999;
        }

        .btn-primary {
            background-color: #ffc107;
            color: #000;
            border: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #ffb300;
            color: #000;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background-color: #fff;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(10px, 10px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Alert Styles */
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            animation: slideIn 0.3s ease-out;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-close {
            cursor: pointer;
            float: right;
            font-size: 1.5rem;
            font-weight: bold;
            color: #155724;
        }

        .alert-close:hover {
            color: #000;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            font-family: inherit;
            background-color: #fff;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ffc107;
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 250px;
        }

        /* Posts Listing */
        .posts-container {
            background: #fff;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .post-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s ease;
        }

        .post-item:last-child {
            border-bottom: none;
        }

        .post-item:hover {
            background-color: #f9f9f9;
        }

        .post-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #007bff;
            text-decoration: none;
            margin-bottom: 0.5rem;
            display: inline-block;
        }

        .post-title:hover {
            text-decoration: underline;
        }

        .post-body {
            color: #666;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .post-date {
            font-size: 0.85rem;
            color: #999;
        }

        .form-page h1 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 2rem;
        }

        .submit-btn {
            padding: 0.75rem 2rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }

        .posts-header {
            font-size: 2rem;
            color: #333;
            margin-bottom: 2rem;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            nav {
                padding: 1rem;
                flex-wrap: wrap;
                position: relative;
            }

            .hamburger {
                display: flex;
                order: 3;
            }

            .nav-links {
                display: none;
            }

            .nav-right {
                display: none;
            }

            .dropdown-menu {
                display: none;
                position: static;
                background-color: #f8f9fa;
                padding: 0;
                border: none;
                width: 100%;
                order: 4;
                margin-top: 0;
            }

            .dropdown-menu.active {
                display: block;
            }

            .dropdown-menu a {
                display: block;
                padding: 1rem;
                color: #333;
                text-decoration: none;
                border-bottom: 1px solid #ddd;
            }

            .dropdown-menu a:last-child {
                border-bottom: none;
            }

            .dropdown-menu a:hover {
                background-color: #e9ecef;
            }

            .dropdown-menu-search {
                padding: 1rem;
                border-top: 1px solid #ddd;
                flex-direction: column;
            }

            .dropdown-menu-search input {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .dropdown-menu-search button {
                width: 100%;
            }

            .container {
                padding: 1rem;
            }

            .form-page h1 {
                font-size: 1.5rem;
            }

            .posts-header {
                font-size: 1.5rem;
            }

            .post-title {
                font-size: 1.2rem;
            }

            .posts-container {
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .nav-brand {
                font-size: 1.2rem;
                order: 1;
            }

            .hamburger {
                order: 2;
            }

            .nav-right {
                order: 4;
            }

            .form-group textarea {
                min-height: 150px;
            }

            .posts-header {
                font-size: 1.3rem;
            }

            .post-title {
                font-size: 1rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav>
        <a href="/" class="nav-brand">My Blog</a>
        
        <ul class="nav-links" id="navLinks">
            <li><a href="/" class="nav-link active">Home</a></li>
            <li><a href="#" class="nav-link">About</a></li>
            <li><a href="#" class="nav-link">Services</a></li>
            <li><a href="/posts" class="nav-link">Blog</a></li>
            <li><a href="#" class="nav-link">Contacts</a></li>
        </ul>

        <div class="nav-right">
            <div class="search-box">
                <input type="text" placeholder="Search..." id="searchInput">
            </div>
            <button class="btn">Login</button>
            <button class="btn btn-primary">Sign-up</button>
            <a href="{{ route('posts.create') }}" class="btn btn-primary" style="margin-left: auto;">Create Post</a>
        </div>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <!-- Mobile Dropdown Menu -->
        <ul class="dropdown-menu" id="dropdownMenu">
            <li><a href="/" class="nav-link">Home</a></li>
            <li><a href="#" class="nav-link">About</a></li>
            <li><a href="#" class="nav-link">Services</a></li>
            <li><a href="/posts" class="nav-link">Blog</a></li>
            <li><a href="#" class="nav-link">Contacts</a></li>
            <li><a href="#" class="nav-link disabled">Disabled</a></li>
            <li>
                <div class="dropdown-menu-search">
                    <input type="text" placeholder="Search" id="mobileSearch">
                    <button class="search-btn">Search</button>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible">
                <span class="alert-close" onclick="this.parentElement.style.display='none';">&times;</span>
                {{ $message }}
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        // Mobile menu toggle
        const hamburger = document.getElementById('hamburger');
        const dropdownMenu = document.getElementById('dropdownMenu');

        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            dropdownMenu.classList.toggle('active');
        });

        // Close menu when a link is clicked
        document.querySelectorAll('.dropdown-menu a:not(.disabled)').forEach(link => {
            link.addEventListener('click', function() {
                hamburger.classList.remove('active');
                dropdownMenu.classList.remove('active');
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInsideNav = hamburger.contains(event.target) || dropdownMenu.contains(event.target);
            if (!isClickInsideNav && dropdownMenu.classList.contains('active')) {
                hamburger.classList.remove('active');
                dropdownMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>
