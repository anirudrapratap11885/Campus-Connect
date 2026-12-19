<?php

/* =====================================================
   DATABASE CONNECTION
===================================================== */

include "database_conn.php";


/* =====================================================
   START SESSION
===================================================== */

session_start();


/* =====================================================
   LOGIN PROCESS
===================================================== */

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    /* Get form values */

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];


    /* =================================================
       VALIDATION
    ================================================= */

    if (empty($email) || empty($pass)) {

        echo "<script>
                alert('All fields are required');
              </script>";

    } else {

        /* =================================================
           CHECK USER FROM DATABASE
        ================================================= */

        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);


        /* Get user data */

        $row = $stmt->fetch(PDO::FETCH_ASSOC);


        /* =================================================
           USER EXISTS
        ================================================= */

        if ($row) {

            /* =================================================
               VERIFY PASSWORD
            ================================================= */

            if (password_verify($pass, $row['password'])) {

                /* =================================================
                   CREATE SESSION
                ================================================= */

                $_SESSION['user_id']   = $row['user_id'];
                $_SESSION['user_name'] = $row['full_name'];
                $_SESSION['role'] = $row['role'];


                /* =================================================
                   UPDATE LAST LOGIN
                ================================================= */

                $update = $conn->prepare(
                    "UPDATE users 
                     SET last_login = NOW() 
                     WHERE user_id = :id"
                );

                $update->execute([
                    "id" => $row['user_id']
                ]);


                /* =================================================
                   LOGIN SUCCESS
                ================================================= */

                header("Location: dashboard.php");
                exit();

            } else {

                /* Wrong password */

                echo "<script>
                        alert('Invalid password');
                      </script>";
            }

        } else {

            /* User does not exist */

            echo "<script>
                    alert('Please contact super admin for registration');
                  </script>";
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>


    <!-- =================================================
         BOOTSTRAP
    ================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- =================================================
         CUSTOM CSS
    ================================================== -->

    <style>

        /* =================================================
           RESET
        ================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =================================================
           BODY
        ================================================= */

        body {

            font-family: "Segoe UI", sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #00b4d8
                );

            min-height: 100vh;
        }


        /* =================================================
           NAVBAR
        ================================================= */

        .nav-container {

            height: 83px;

            background: rgba(255, 255, 255, 0.12);

            backdrop-filter: blur(10px);

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 0 40px;

            border-bottom:
                1px solid rgba(255, 255, 255, 0.2);
        }


        /* =================================================
           NAVBAR IMAGE
        ================================================= */

        .nav-img img {

            width: 70px;

            height: 70px;

            border-radius: 50%;

            background: white;

            padding: 6px;
        }


        /* =================================================
           NAVBAR TITLE
        ================================================= */

        .nav-title {

            color: white;

            font-size: 28px;

            font-weight: 700;

            letter-spacing: 1px;
        }


        /* =================================================
           LOGIN SECTION
        ================================================= */

        .login-section {

            min-height: calc(100vh - 80px);

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 25px;
        }


        /* =================================================
           LOGIN CARD
        ================================================= */

        .login-card {

            width: 430px;

            background: rgba(255, 255, 255, 0.95);

            border-radius: 18px;

            padding: 35px;

            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.18);
        }


        /* =================================================
           LOGIN HEADING
        ================================================= */

        .login-card h2 {

            text-align: center;

            color: #0d6efd;

            font-size: 30px;

            font-weight: 700;

            margin-bottom: 8px;
        }


        /* =================================================
           LOGIN DESCRIPTION
        ================================================= */

        .login-card p {

            text-align: center;

            color: #666;

            margin-bottom: 30px;
        }


        /* =================================================
           LABEL
        ================================================= */

        .login-card label {

            font-weight: 600;

            margin-bottom: 8px;

            color: #444;
        }


        /* =================================================
           INPUT
        ================================================= */

        .form-control {

            height: 50px;

            border-radius: 10px;

            border: 1px solid #d0d7de;

            transition: 0.3s;

            font-size: 15px;
        }


        /* =================================================
           INPUT FOCUS
        ================================================= */

        .form-control:focus {

            border-color: #0d6efd;

            box-shadow:
                0 0 0 0.18rem
                rgba(13, 110, 253, 0.2);
        }


        /* =================================================
           LOGIN BUTTON
        ================================================= */

        .btn-login {

            width: 100%;

            height: 50px;

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #0096ff
                );

            border: none;

            border-radius: 10px;

            color: white;

            font-size: 17px;

            font-weight: 600;

            transition: 0.3s;
        }


        /* =================================================
           LOGIN BUTTON HOVER
        ================================================= */

        .btn-login:hover {

            transform: translateY(-2px);

            background:
                linear-gradient(
                    135deg,
                    #0b5ed7,
                    #0077cc
                );

            color: white;

            box-shadow:
                0 10px 20px
                rgba(13, 110, 253, 0.3);
        }


        /* =================================================
           FORGOT PASSWORD
        ================================================= */

        .forgot {

            margin-top: 18px;

            text-align: center;
        }


        .forgot a {

            color: #0d6efd;

            text-decoration: none;

            font-weight: 500;
        }


        .forgot a:hover {

            text-decoration: underline;
        }


        /* =================================================
           RESPONSIVE
        ================================================= */

        @media (max-width: 576px) {

            .nav-container {

                padding: 0 15px;

                height: 80px;
            }


            .nav-title {

                font-size: 18px;

                text-align: center;
            }


            .nav-img img {

                width: 45px;

                height: 45px;
            }


            .login-section {

                min-height:
                    calc(100vh - 80px);
            }


            .login-card {

                width: 100%;

                padding: 25px;
            }

        }

    </style>

</head>


<body>


    <!-- =================================================
         NAVBAR
    ================================================== -->

    <header>

        <nav class="nav-container">

            <!-- Logo -->

            <div class="nav-img">

                <img
                    src="https://img.magnific.com/free-vector/vector-education-logo_779267-2083.jpg?semt=ais_hybrid&w=740&q=80"
                    alt="Student"
                >

            </div>


            <!-- Title -->

            <div class="nav-title">

                STUDENT MANAGEMENT SYSTEM

            </div>


            <!-- Empty space for alignment -->

            <div style="width:80px;"></div>

        </nav>

    </header>



    <!-- =================================================
         LOGIN SECTION
    ================================================== -->

    <section class="login-section">


        <!-- Login Card -->

        <div class="login-card">


            <!-- Heading -->

            <h2>

                 Login

            </h2>


            <!-- Description -->

            <p>

                Login to continue

            </p>


            <!-- =================================================
                 LOGIN FORM
            ================================================== -->

            <form method="POST">


                <!-- EMAIL -->

                <div class="mb-3">

                    <label>

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                    >

                </div>



                <!-- PASSWORD -->

                <div class="mb-3">

                    <label>

                        Password

                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                    >

                </div>



                <!-- LOGIN BUTTON -->

                <button
                    class="btn btn-login"
                    type="submit"
                >

                    Login

                </button>



                <!-- FORGOT PASSWORD -->

                <div class="forgot">

                    <a href="forgot_password/forgot_logic.php">

                        Forgot Password?

                    </a>

                </div>


            </form>

        </div>

    </section>


</body>

</html>



