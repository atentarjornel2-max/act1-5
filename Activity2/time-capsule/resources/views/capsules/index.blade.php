<!DOCTYPE html>
<html>
<head>
    <title>Time Capsules</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
        }

        .container {
            width: 90%;
            margin: auto;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 85%;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #333;
            color: white;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            margin: 2px;
            display: inline-block;
        }

        .view { background: #3498db; color: white; }
        .edit { background: #f39c12; color: white; }
        .delete { background: #e74c3c; color: white; border: none; cursor: pointer; }

        .top {
            margin: 20px 0;
        }

        .search-box {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Time Capsule</h1>


    <div class="top">
        <a class="btn view" href="{{ route('capsules.create') }}">+ Create New Capsule</a>
    </div>


    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search title">
        <button type="submit">Search</button>
    </form>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Owner</th>
            <th>Unlock Date</th>
            <th>Image</th>
            <th>Time Remaining</th>
            <th>Actions</th>
        </tr>

        @foreach($capsules as $capsule)
        <tr>
            <td>{{ $capsule->id }}</td>
            <td>{{ $capsule->title }}</td>
            <td>{{ $capsule->owner_name }}</td>
            <td>{{ $capsule->unlock_date }}</td>


           <td>
             @if($capsule->image)
          <img src="{{ url('images/' . $capsule->image) }}" width="60">
             @else
              No Image
             @endif
          </td>
           <td>
                @php
                     $now = \Carbon\Carbon::now();
                    $unlock = \Carbon\Carbon::parse($capsule->unlock_date);
                @endphp

                @if($now->greaterThanOrEqualTo($unlock))
                    <span style="color:green;font-weight:bold;">UNLOCKED 🎉</span>
                @else
                    {{ $unlock->diffForHumans($now, true) }} left ⏳
                @endif
            </td>

            <!-- ACTIONS -->
            <td>
                <a class="btn view" href="{{ route('capsules.show', $capsule->id) }}">View</a>
                <a class="btn edit" href="{{ route('capsules.edit', $capsule->id) }}">Edit</a>

                <form action="{{ route('capsules.destroy', $capsule->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn delete" type="submit">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </table>

    <!-- PAGINATION -->
    <div style="margin-top:20px;">
        {{ $capsules->links() }}
    </div>

</div>

</body>
</html>
