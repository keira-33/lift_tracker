<?php
// THIS IS WHERE YOU CAN ADD EXERCISES
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    <link rel="stylesheet" href="css/main.css">
    <title>Dashboard</title>
</head>
<body>
    <nav class="navbar navbar-expand-sm navbar-dark" style="background-color: #5c4190;">
        <div class="container-fluid" >
            <a class="navbar-brand" href="#">Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link" href="statPages/upperStats.php">Upper Body</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="statPages/lowerStats.php">Lower Body</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="statPages/coreStats.php">Core</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>


    <section class="vh-100 gradient-custom">
        <form action="add_lift.php" method="get" name="add_lift">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-75">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card text-white" style="border-radius: 1rem; background-color: #5c4190;">
                <div class="card-body p-5 text-center">

                    <div class="mb-md-5 mt-md-4 pb-5">

                    <h2 class="fw-bold mb-2 text-uppercase">Register a Lift</h2>
                    <p class="text-white-50 mb-5">Enter the exercise and weight used below:</p>

                    <div data-mdb-input-init class="form-outline form-white mb-4">
                        <label class="form-label" for="muscle_group">Muscle Group</label>
                        <select id="muscle_group" name="muscle_group" class="form-select" aria-label="Select muscle group" required>
                            <option value="" selected disabled>Select muscle group</option>
                            <option value="upper">Upper Body</option>
                            <option value="lower">Lower Body</option>
                            <option value="core">Core</option>
                        </select>
                    </div>

                    <div data-mdb-input-init class="form-outline form-white mb-4">
                        <label class="form-label" for="weight">Weight</label>
                        <input type="number" id="weight" class="form-control form-control-lg" name="weight"required/>
                    </div>

                    <div data-mdb-input-init class="form-outline form-white mb-4">
                        <label class="form-label" for="exercise">Exercise Name</label>
                        <input type="text" id="exercise" class="form-control form-control-lg" name="exercise" required/>
                    </div>

                    <button data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-light btn-lg px-5" type="submit">Add Workout</button>

                    </div>

                </div>
                </div>
            </div>
            </div>
        </div>
        </form>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>