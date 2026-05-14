<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            margin: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-logout {
            background: red;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .info-box {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .role-user {
            color: white;
            background: blue;
            padding: 4px 8px;
            border-radius: 5px;
        }

        .role-admin {
            color: white;
            background: green;
            padding: 4px 8px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <!-- HEADER -->
        <div class="header">
            <h2>Dashboard</h2>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        </div>

        <!-- USER INFO -->
        <div class="info-box">
            Logged in as: <b>{{ auth()->user()->name }}</b> <br>
            Email: {{ auth()->user()->email }} <br>
            Role: {{ auth()->user()->role }}
        </div>

        <!-- USERS TABLE -->
        <h3>Users List</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'Admin')
                            <span class="role-admin">Admin</span>
                        @else
                            <span class="role-user">User</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
