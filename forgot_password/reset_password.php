<?php

include "../database_conn.php";




if (!isset($_GET['token'])) {

    exit("Invalid password reset link.");

}

$token = trim($_GET['token']);



$check_token = $conn->prepare("

    SELECT
        user_id,
        reset_token,
        token_expiry

    FROM users

    WHERE reset_token = ?

");

$check_token->execute([
    $token
]);


$user = $check_token->fetch(PDO::FETCH_ASSOC);




if (!$user) {

    exit("Invalid or already used password reset link.");

}




$current_time = date("Y-m-d H:i:s");


if ($current_time > $user['token_expiry']) {

    exit("Password reset link has expired.");

}



if (isset($_POST['update_password'])) {



    $password =
        trim($_POST['pass']);


    $confirm_password =
        trim($_POST['confirm-pass']);




    if (
        empty($password) ||
        empty($confirm_password)
    ) {

        $error =
            "Please enter both passwords.";

    }




    else if (
        $password != $confirm_password
    ) {

        $error =
            "Passwords do not match.";

    }



    else if (
        strlen($password) < 8
    ) {

        $error =
            "Password must be at least 8 characters.";

    }


    else {


      

        $hashed_password =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );


       
        $update_password = $conn->prepare("

            UPDATE users

            SET
                password = ?,
                reset_token = NULL,
                token_expiry = NULL

            WHERE user_id = ?

        ");


        $update_password->execute([

            $hashed_password,

            $user['user_id']

        ]);


         echo "
                <script>
                    alert('password reset successfully');
                </script>
            ";
            
        header(
            "Location: ../login.php?reset=success"
        );

        exit;

    }

}

?>


<!DOCTYPE html>

<html lang="en">


<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reset Password</title>




    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >



    <style>



        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }


    

        body {

            font-family:
                "Segoe UI",
                sans-serif;

            background:

                linear-gradient(
                    135deg,
                    #0d6efd,
                    #00b4d8
                );

            min-height: 100vh;

        }




        .nav-container {

            height: 83px;

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.12
                );

            backdrop-filter:
                blur(10px);

            display: flex;

            justify-content:
                space-between;

            align-items:
                center;

            padding:
                0 40px;

            border-bottom:
                1px solid
                rgba(
                    255,
                    255,
                    255,
                    0.2
                );

        }


        .nav-img img {

            width: 70px;

            height: 70px;

            border-radius: 50%;

            background: white;

            padding: 6px;

        }




        .nav-title {

            color: white;

            font-size: 28px;

            font-weight: 700;

            letter-spacing: 1px;

        }


     

        .reset-section {

            min-height:
                calc(
                    100vh - 83px
                );

            display: flex;

            justify-content:
                center;

            align-items:
                center;

            padding: 25px;

        }



        .reset-card {

            width: 430px;

            background:
                rgba(
                    255,
                    255,
                    255,
                    0.95
                );

            border-radius: 18px;

            padding: 35px;

            box-shadow:

                0 20px 40px
                rgba(
                    0,
                    0,
                    0,
                    0.18
                );

        }


        .reset-card h2 {

            text-align: center;

            color: #0d6efd;

            font-size: 30px;

            font-weight: 700;

            margin-bottom: 8px;

        }



        .reset-card p {

            text-align: center;

            color: #666;

            margin-bottom: 30px;

        }



        .reset-card label {

            font-weight: 600;

            margin-bottom: 8px;

            color: #444;

        }


 

        .form-control {

            height: 50px;

            border-radius: 10px;

            border:
                1px solid #d0d7de;

            transition: 0.3s;

            font-size: 15px;

        }



        .form-control:focus {

            border-color:
                #0d6efd;

            box-shadow:

                0 0 0 0.18rem
                rgba(
                    13,
                    110,
                    253,
                    0.2
                );

        }


 

        .btn-reset {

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



        .btn-reset:hover {

            transform:
                translateY(-2px);

            background:

                linear-gradient(
                    135deg,
                    #0b5ed7,
                    #0077cc
                );

            color: white;

            box-shadow:

                0 10px 20px
                rgba(
                    13,
                    110,
                    253,
                    0.3
                );

        }


  

        .error-message {

            background:
                #f8d7da;

            color:
                #842029;

            border:
                1px solid #f5c2c7;

            border-radius: 8px;

            padding: 10px 12px;

            margin-bottom: 20px;

            font-size: 14px;

        }



        .back-login {

            margin-top: 18px;

            text-align: center;

        }


        .back-login a {

            color:
                #0d6efd;

            text-decoration:
                none;

            font-weight: 500;

        }


        .back-login a:hover {

            text-decoration:
                underline;

        }



        @media (max-width: 576px) {


            .nav-container {

                padding:
                    0 15px;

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


            .reset-section {

                min-height:
                    calc(
                        100vh - 80px
                    );

            }


            .reset-card {

                width: 100%;

                padding: 25px;

            }

        }

    </style>

</head>


<body>


 

    <header>

        <nav class="nav-container">




            <div class="nav-img">

                <img
                    src="https://img.magnific.com/free-vector/vector-education-logo_779267-2083.jpg?semt=ais_hybrid&w=740&q=80"
                    alt="Student"
                >

            </div>


   

            <div class="nav-title">

                STUDENT MANAGEMENT SYSTEM

            </div>



            <div
                style="width:80px;"
            ></div>


        </nav>

    </header>





    <section class="reset-section">


        <div class="reset-card">


    

            <h2>

                Reset Password

            </h2>


            <p>

                Create a new password for your account.

            </p>



            <?php

            if (isset($error)) {

            ?>

                <div
                    class="error-message"
                >

                    <?= htmlspecialchars($error); ?>

                </div>

            <?php

            }

            ?>



            <form
                method="POST"
            >



                <div class="mb-3">

                    <label
                        for="password"
                    >

                        New Password

                    </label>


                    <input
                        type="password"
                        name="pass"
                        id="password"
                        class="form-control"
                        placeholder="Enter your password"
                        minlength="8"
                        required
                    >

                </div>



                <div class="mb-3">

                    <label
                        for="confirm_password"
                    >

                        Confirm Password

                    </label>


                    <input
                        type="password"
                        name="confirm-pass"
                        id="confirm_password"
                        class="form-control"
                        placeholder="Confirm your password"
                        minlength="8"
                        required
                    >

                </div>



                <button
                    class="btn btn-reset"
                    id="update_pass"
                    name="update_password"
                    type="submit"
                >

                    Update Password

                </button>


            </form>


      

            <div class="back-login">

                <a
                    href="../login.php"
                >

                    ← Back to Login

                </a>

            </div>


        </div>

    </section>


</body>

</html>