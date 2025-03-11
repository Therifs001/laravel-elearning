<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar & Sidebar Fixed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        .custom-navbar {
            background-color: #1e1e1e;
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1100;
        }
        .custom-navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .search-container {
            display: flex;
            align-items: center;
            background: #2a2a2a;
            border-radius: 20px;
            padding: 5px 10px;
        }
        .search-container input {
            border: none;
            background: transparent;
            color: white;
            outline: none;
        }
        .search-container input::placeholder {
            color: #bbb;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-width: 250px; /* Memastikan sidebar tidak mengecil */
            background-color: #2a2a2a;
            color: white;
            height: 100vh;
            padding: 15px;
            overflow-y: auto;
            position: fixed;
            top: 50px;
            left: 0;
            z-index: 1000;
            flex-shrink: 0;
        }
        .sidebar h5 {
            font-weight: bold;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            max-height: 70vh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #888 #2a2a2a;
        }
        .sidebar ul::-webkit-scrollbar {
            width: 8px;
        }
        .sidebar ul::-webkit-scrollbar-track {
            background: #2a2a2a;
        }
        .sidebar ul::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .sidebar ul::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .progress-bar {
            background-color: #4caf50;
            width: 0%;
            height: 5px;
        }

        /* Main Content */
        .main-container {
            display: flex;
            margin-top: 50px; /* Menghindari navbar */
        }
        .main-content {
            flex-grow: 1;
            padding: 20px;
            margin-left: 250px; /* Agar tidak tertimpa sidebar */
            min-height: 100vh;
        }

        /* Footer */
        .footer {
            background-color: #1e1e1e;
            color: white;
            text-align: center;
            padding: 15px;
            margin-left: 250px;
        }
    </style>
</head>
<body>


<!-- Navbar -->
<nav class="custom-navbar">
        <div>
            <a href="#" class="d-flex align-items-center">
                <span class="me-2">&#8592;</span> <!-- Icon panah kiri -->
                <span>Pemograman Website Dasar</span>
            </a>
        </div>
        <div class="search-container">
            <span class="me-2">🔍</span>
            <input type="text" placeholder="Cari modul/konten">
            <span class="ms-2">CTRL /</span>
        </div>
        <div>
            <span>⚙️</span> <!-- Icon settings -->
        </div>
    </nav>

    
        </div>

