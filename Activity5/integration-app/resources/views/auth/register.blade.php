<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-6 rounded-lg shadow-md w-full max-w-sm">

    <h2 class="text-xl font-bold text-center mb-4">Register</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- NAME -->
        <div class="mb-3">
            <label class="text-sm">Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded text-sm" required>
        </div>

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="text-sm">Email</label>
            <input type="email" name="email" class="w-full border p-2 rounded text-sm" required>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label class="text-sm">Password</label>
            <input type="password" name="password" class="w-full border p-2 rounded text-sm" required>
        </div>

        <!-- CONFIRM -->
        <div class="mb-3">
            <label class="text-sm">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border p-2 rounded text-sm" required>
        </div>

        <!-- ROLE -->
        <div class="mb-4">
            <label class="text-sm">Role</label>
            <select name="role" class="w-full border p-2 rounded text-sm">
                <option value="User">User</option>
                <option value="Admin">Admin</option>
            </select>
        </div>

        <button class="w-full bg-blue-600 text-white p-2 rounded text-sm hover:bg-blue-700">
            Register
        </button>

        <p class="text-center mt-3 text-sm">
            <a href="{{ route('login') }}" class="text-blue-600">Already have account?</a>
        </p>

    </form>

</div>

</body>
</html>
