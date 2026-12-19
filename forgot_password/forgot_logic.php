<?php

include "../database_conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "vendor/autoload.php";
$mail = new PHPMailer(true);



if (isset($_POST['send_button'])) {

    $email = trim($_POST['email']);



    $check_email = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $check_email->execute([$email]);


    if ($check_email->rowCount() > 0) {


        $user = $check_email->fetch(PDO::FETCH_ASSOC);

        $user_id = $user['user_id'];


        $token = bin2hex(random_bytes(32));


        $token_expiry = date(
            "Y-m-d H:i:s",
            strtotime("+30 minutes")
        );


        // Save token and expi
        $update_token = $conn->prepare("
            UPDATE users
            SET reset_token = ?,
                token_expiry = ?
            WHERE user_id = ?
        ");


        $update_token->execute([
            $token,
            $token_expiry,
            $user_id
        ]);


        $reset_link =
            "http://localhost/CampusConnect/forgot_password/reset_password.php?token=". $token;


       


        try {

            //
            $mail->isSMTP();

            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;

          
            $mail->Username = "pratapanirudra2362@gmail.com";

       
            $mail->Password = "dklq uhwh sgqp rple";

        
            $mail->SMTPSecure =
                PHPMailer::ENCRYPTION_STARTTLS;

    
            $mail->Port = 587;

            $mail->setFrom(
                "pratapanirudra2362@gmail.com",
                "CampusConnect"
            );



            $mail->addAddress($email);


        
            $mail->isHTML(true);


      
            $mail->Subject =
                "CampusConnect - Password Reset";


        
            $mail->Body = "

                <h2>Password Reset</h2>

                <p>Hello,</p>

                <p>
                    We received a request to reset your
                    CampusConnect password.
                </p>

                <p>
                    Click the button below to reset your password:
                </p>

                <p>

                    <a href='$reset_link'
                       style='
                       display:inline-block;
                       padding:12px 20px;
                       background-color:#007bff;
                       color:white;
                       text-decoration:none;
                       border-radius:5px;
                       '>

                       Reset Password

                    </a>

                </p>

                <p>
                    This link will expire in 30 minutes.
                </p>

                <p>
                    If you did not request a password reset,
                    you can safely ignore this email.
                </p>

                <p>
                    Regards,<br>
                    CampusConnect Team
                </p>

            ";


          
            $mail->send();


            echo "
                <script>
                    alert('Password reset link has been sent to your email.');
                </script>
            ";


        } catch (Exception $e) {

            echo "
                <script>
                    alert('Email could not be sent.');
                </script>
            ";

            echo "Mailer Error: " . $mail->ErrorInfo;
        }


    } else {

        echo "
            <script>

                alert('Email does not exist.');

            </script>
        ";
    }
}

?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Form</title>


    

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

            font-family: "Segoe UI", sans-serif;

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

            background: rgba(255, 255, 255, 0.12);

            backdrop-filter: blur(10px);

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 0 40px;

            border-bottom:
                1px solid rgba(255, 255, 255, 0.2);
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



        .login-section {

            min-height: calc(100vh - 80px);

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 25px;
        }


   

        .login-card {

            width: 430px;

            background: rgba(255, 255, 255, 0.95);

            border-radius: 18px;

            padding: 35px;

            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.18);
        }


    

        .login-card h2 {

            text-align: center;

            color: #0d6efd;

            font-size: 30px;

            font-weight: 700;

            margin-bottom: 8px;
        }



        .login-card p {

            text-align: center;

            color: #666;

            margin-bottom: 30px;
        }



        .login-card label {

            font-weight: 600;

            margin-bottom: 8px;

            color: #444;
        }




        .form-control {

            height: 50px;

            border-radius: 10px;

            border: 1px solid #d0d7de;

            transition: 0.3s;

            font-size: 15px;
        }


        .form-control:focus {

            border-color: #0d6efd;

            box-shadow:
                0 0 0 0.18rem
                rgba(13, 110, 253, 0.2);
        }


 

        .btn-forgot {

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



        .btn-forgot:hover {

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


  

            <div style="width:80px;"></div>

        </nav>

    </header>





    <section class="login-section">




        <div class="login-card">


  

            <h2>

                 Forgot Password

            </h2>


  

            <p>

                Enter a email for reset password

            </p>



            <form method="POST">


       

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




                <button
                    class="btn btn-forgot"
                    name="send_button";
                    type="submit"
                >

                    Send Email

                </button>


            </form>

        </div>

    </section>


</body>

</html>
 
