<!DOCTYPE html>
<html>
<head>
    <title>View Capsule</title>

    <style>
        body {
            font-family: Arial;
            background: #0c0c0c;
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

        .label {
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: white;
            background: #3498db;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="box">

    <h2>{{ $capsule->title }}</h2>

    <p><span class="label">Owner:</span> {{ $capsule->owner_name }}</p>
    <p><span class="label">Unlock Date:</span> {{ $capsule->unlock_date }}</p>
    <p><span class="label">Status:</span> {{ $capsule->status }}</p>

    <hr>

    @if($capsule->isUnlocked())
        <p><span class="label">Message:</span></p>
        <p>{{ $capsule->message }}</p>
    @else
        <p>🔒 This capsule is locked until {{ $capsule->unlock_date }}</p>
    @endif
    @if($capsule->image)
    <img src="{{ asset('images/' . $capsule->image) }}" width="150">
    @endif
    <a href="{{ route('capsules.index') }}">Back</a>

</div>

</body>
</html>
