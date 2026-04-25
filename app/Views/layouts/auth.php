<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Silvy Konveksi</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Background Pink Gradient yang cantik */
            background: linear-gradient(135deg, #fff0f6 0%, #ffe3ee 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 77, 136, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            padding: 2rem;
        }

        .brand-title {
            color: #ff4d88;
            font-weight: 700;
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .brand-subtitle {
            text-align: center;
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #eee;
            background-color: #f9f9f9;
        }

        .form-control:focus {
            border-color: #ff4d88;
            box-shadow: 0 0 0 4px rgba(255, 77, 136, 0.1);
            background-color: white;
        }

        .btn-pink {
            background-color: #ff4d88;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-pink:hover {
            background-color: #d63384;
            transform: translateY(-2px);
            color: white;
        }

        .link-text {
            color: #ff4d88;
            text-decoration: none;
            font-weight: 500;
        }
        
        .link-text:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <?= $this->renderSection('content') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>