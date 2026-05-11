<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            margin: 0;
        }
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
            padding: 2rem;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .logout-form button {
            padding: 0.5rem 1rem;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .welcome-text {
            font-size: 1.2rem;
            color: #555;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .content {
            text-align: center;
            padding: 2rem 0;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="dashboard-header">
            <div class="welcome-text">
                Welcome, <strong>{{ auth()->user()->username }}</strong>!
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
        <div class="content">
            <h3>You have successfully logged in!</h3>
            <p style="margin-top: 1rem; color: #666;">This is your dashboard page. You can add more content here.</p>
        </div>
    </div>
</body>
</html>