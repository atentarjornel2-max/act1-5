<!DOCTYPE html>
<html>
<head>
    <title>Edit Capsule</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            text-align: center;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        input, textarea {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #f39c12;
            border: none;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #e67e22;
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

<div class="box">

    <h2>Edit Capsule</h2>

    <form method="POST" action="{{ route('capsules.update', $capsule->id) }}">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $capsule->title }}">

        <textarea name="message">{{ $capsule->message }}</textarea>

        <input type="text" name="owner_name" value="{{ $capsule->owner_name }}">

        <input type="date" name="unlock_date" value="{{ $capsule->unlock_date }}">

        <button type="submit">Update Capsule</button>
        
        <input type="file" name="image">
    </form>

    <a href="{{ route('capsules.index') }}">Back</a>

</div>

</body>
</html>
