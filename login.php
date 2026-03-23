<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Repository</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Segoe UI', sans-serif; }
        
        /* Left side: The Image */
        .side-img {
        background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), 
                    url('img/sideimg.jpg') no-repeat center center;
        background-size: cover;
        min-height: 100vh;
        display: flex; /* Added to center the Welcome text */
       }

        /* Right side: The Form */
        .login-side {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
        }

        .form-container { width: 100%; max-width: 350px; padding: 20px; }
        
        .form-control {
            border: none;
            border-bottom: 1px solid #ccc;
            border-radius: 0;
            padding: 10px 0;
        }

        .form-control:focus { box-shadow: none; border-bottom: 2px solid #001e4d; }

        .btn-dark-blue {
            background-color: #001e4d;
            color: white;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>
<body>
  
<div class="container-fluid p-0">
    <div class="row g-0">
     <div class="col-md-6 d-none d-md-flex side-img align-items-center justify-content-center">
        <h1 class="text-white fw-bold" style="letter-spacing: 15px; font-size: 3.5rem;">WELCOME!</h1>
      </div>
        <div class="col-md-6 login-side">
            <div class="form-container">
                <h1 class="display-6 fw-bold mb-4">Login</h1>
                
                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert alert-danger p-2 small"><?= htmlspecialchars($_GET['error']); ?></div>
                <?php } ?>

                <form method="POST" action="auth.php">
                    <div class="mb-3">
                        <label class="small text-muted">Email</label>
                        <input type="email" 
                               class="form-control"
                               name="email" 
                               placeholder="Your email..." required>
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted">Password</label>
                        <input type="password" 
                               class="form-control" 
                               name="password" 
                               placeholder="Your password..." required>
                    </div>
                    <button type="submit" class="btn btn-dark-blue">Login</button>
                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none small text-muted">← Back to Books</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>