<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Problem Report</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#fff; padding:24px; border-radius:8px;">
        <h2 style="color:#FF1F3D;">New Problem Report</h2>

        <p><strong>Problem Type:</strong> {{ $data['problem_type'] }}</p>
        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>

        <hr>

        <p><strong>Description:</strong></p>
        <p>{{ $data['description'] }}</p>

        @if(!empty($data['screenshot_path']))
            <p><strong>Screenshot attached.</strong></p>
        @endif
    </div>
</body>
</html>