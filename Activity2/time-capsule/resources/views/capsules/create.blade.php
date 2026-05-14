<!DOCTYPE html>
<html>
<head>
    <title>Create Capsule</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 30px;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #2980b9;
        }

        a {
            display: block;
            margin-top: 10px;
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>

<div class="card">

    <h2>Create Time Capsule</h2>

    <form method="POST" action="{{ route('capsules.store') }}" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Title" required>

        <textarea name="message" placeholder="Message" required></textarea>

        <input type="text" name="owner_name" placeholder="Owner Name" required>

        <input type="date" name="unlock_date" required>

        <input type="file" name="image">

        <button type="submit">Save Capsule</button>
    </form>

    <a href="{{ route('capsules.index') }}">← Back to List</a>

</div>

</body>
</html>
