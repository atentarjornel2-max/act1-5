<!DOCTYPE html>
<html>
<head>
    <title>Smart Delivery Request</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f5f5f5;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .form-group label {
            width: 180px; /* SAME WIDTH FOR ALL LABELS */
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            flex: 1;
            padding: 8px;
        }

        .error {
            color: red;
            margin-left: 180px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        .success {
            color: green;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Smart Delivery Request Form</h2>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/delivery-form">
    @csrf

    <div class="form-group">
        <label>Sender Name:</label>
        <input type="text" name="sender_name" value="{{ old('sender_name') }}">
    </div>
    @error('sender_name')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Receiver Name:</label>
        <input type="text" name="receiver_name" value="{{ old('receiver_name') }}">
    </div>
    @error('receiver_name')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Receiver Email:</label>
        <input type="email" name="receiver_email" value="{{ old('receiver_email') }}">
    </div>
    @error('receiver_email')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Pickup Barangay:</label>
        <input type="text" name="pickup_location" value="{{ old('pickup_location') }}">
    </div>
    @error('pickup_location')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Delivery Date:</label>
        <input type="date" name="delivery_date" value="{{ old('delivery_date') }}">
    </div>
    @error('delivery_date')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Package Value (₱):</label>
        <input type="number" name="package_value" value="{{ old('package_value') }}">
    </div>
    @error('package_value')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Delivery Speed:</label>
        <select name="delivery_type">
            <option value="">Select Type</option>
            <option value="eco" {{ old('delivery_type') == 'eco' ? 'selected' : '' }}>Eco Delivery</option>
            <option value="rush" {{ old('delivery_type') == 'rush' ? 'selected' : '' }}>Rush Delivery</option>
            <option value="vip" {{ old('delivery_type') == 'vip' ? 'selected' : '' }}>VIP Priority</option>
        </select>
    </div>
    @error('delivery_type')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Fragile Item:</label>
        <select name="is_fragile">
            <option value="">Select</option>
            <option value="yes" {{ old('is_fragile') == 'yes' ? 'selected' : '' }}>Yes</option>
            <option value="no" {{ old('is_fragile') == 'no' ? 'selected' : '' }}>No</option>
        </select>
    </div>
    @error('is_fragile')
        <div class="error">{{ $message }}</div>
    @enderror

    <div class="form-group">
        <label>Rider Instructions:</label>
        <textarea name="notes">{{ old('notes') }}</textarea>
    </div>
    @error('notes')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit">Submit Request</button>

</form>

</div>

</body>
</html>
