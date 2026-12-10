<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="css/main.css">
    <title>Login Page</title>
</head>
<body>
    <section class="vh-100 gradient-custom">
        <form action="process_login.php" method="get" name="user_data">
            <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-75">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card text-white" style="border-radius: 1rem; background-color: #5c4190;">
            <div class="card-body p-5 text-center">
             <div class="mb-md-5 mt-md-4 pb-5">
            
            <h2 class="fw-bold mb-2 text-uppercase">Login Page</h2>
            <p class="text-white-50 mb-5">Enter Your Information Below:</p>

            <div data-mdb-input-init class="form-outline form-white mb-4">
                <label class="form-label" for="username">Username:</label>
                <input type="text" id="username" class="form-control form-control-lg" name="username" required/>
            </div>

            <div data-mdb-input-init class="form-outline form-white mb-4">
                <label class="form-label" for="password">Password:</label>
                <input type="password" name="password" id="password" class="form-control form-control-lg" name="password" required/>
            </div>

            <button data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-light btn-lg px-5" type="submit">Login</button>
        </form>
        <p><?php echo $error;?></p>
    </section>
    <footer>
        <p>&copy; Frey Productions <?php echo date('Y')?></p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>