<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent Approval</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Parent Approval for Visitor</h2>

    <p>Visitor: <strong>{{ $visitor->name }}</strong></p>
    <p>Student: <strong>{{ $visitor->student_name }}</strong></p>

    <form method="POST" action="/parent/confirm">
        @csrf
        <input type="hidden" name="visitor_id" value="{{ $visitor->id }}">
        <div class="mb-3">
            <label for="otp" class="form-label">Enter OTP / USSD Code</label>
            <input type="text" class="form-control" name="otp" id="otp" required>
        </div>
        <button type="submit" class="btn btn-success">Confirm Visitor</button>
    </form>
</div>
</body>
</html>
