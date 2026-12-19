<?php
include "database_conn.php";

$streamStmt=$conn->prepare("Select * from streams");
$streamStmt->execute();


$setting = $conn->query("SELECT is_installed FROM settings LIMIT 1");

if ($setting->rowCount() > 0) {

    $row = $setting->fetch(PDO::FETCH_ASSOC);

    if ($row['is_installed'] == 1) {
        header("Location: login.php");
        exit();
    }
}


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mob=$_POST['mobile'];
    $pass = $_POST['password'];
    $s_id=$_POST['stream_id'];
    $quali=$_POST['qualification'];
    $con_pass = $_POST['confirm_password'];

 
    if (empty($name) || empty($email) || empty($pass) || empty($con_pass) ||empty($mob)||empty($s_id)||empty($quali)) {

        echo "<script>alert('All fields are required');</script>";

    }

    elseif ($pass != $con_pass) {

        echo "<script>alert('Password and Confirm Password do not match');</script>";

    }
    else {

        
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users
                (full_name, email,mobile, password, role,stream_id,qualification)
                VALUES
                (:name, :email,:mob,:password, :role,:stream,:qualify)
            ");

            $result = $stmt->execute([
                "name" => $name,
                "email" => $email,
                "mob"=>$mob,
                "password" => $hashedPassword,
                "role" => "super_admin",
                "stream"=>$s_id,
                "qualify"=>$quali
            ]);

            if ($result) {

                $setting = $conn->query("SELECT * FROM settings");

                if ($setting->rowCount() == 0) {

                    $conn->exec("
                        INSERT INTO settings
                        (is_installed, created_at)
                        VALUES
                        (1, CURRENT_TIMESTAMP)
                    ");

                } else {

                    $conn->exec("
                        UPDATE settings
                        SET
                        is_installed = 1,
                        created_at = CURRENT_TIMESTAMP
                    ");

                }

                echo "<script>
                        alert('Super Admin Created Successfully');
                        window.location='login.php';
                      </script>";

            } else {

                echo "<script>alert('Something went wrong');</script>";

            }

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

<title>First Time Setup</title>


<!-- Bootstrap -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<style>

/* =====================================================
   RESET
===================================================== */

* {

    margin: 0;
    padding: 0;
    box-sizing: border-box;

}


/* =====================================================
   BODY
===================================================== */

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


/* =====================================================
   NAVBAR
===================================================== */

.nav-container {

    height: 83px;

    background:
        rgba(255,255,255,.12);

    backdrop-filter: blur(10px);

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 0 40px;

    border-bottom:
        1px solid
        rgba(255,255,255,.2);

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


/* =====================================================
   SETUP SECTION
===================================================== */

.setup-section {

    min-height:
        calc(100vh - 83px);

    display: flex;

    justify-content: center;

    align-items: center;

    padding: 30px 20px;

}


/* =====================================================
   SETUP CARD
===================================================== */

.setup-card {

    width: 520px;

    max-width: 100%;

    background:
        rgba(255,255,255,.95);

    border-radius: 18px;

    padding: 35px;

    box-shadow:
        0 20px 40px
        rgba(0,0,0,.18);

}


/* =====================================================
   HEADING
===================================================== */

.setup-card h2 {

    text-align: center;

    color: #0d6efd;

    font-size: 30px;

    font-weight: 700;

    margin-bottom: 8px;

}


.setup-card p {

    text-align: center;

    color: #666;

    margin-bottom: 30px;

}


/* =====================================================
   LABEL
===================================================== */

.setup-card label {

    font-weight: 600;

    margin-bottom: 8px;

    color: #444;

}


/* =====================================================
   INPUTS
===================================================== */

.form-control,
.form-select {

    height: 50px;

    border-radius: 10px;

    border:
        1px solid
        #d0d7de;

    transition: .3s;

    font-size: 15px;

}


.form-control:focus,
.form-select:focus {

    border-color: #0d6efd;

    box-shadow:
        0 0 0 .18rem
        rgba(13,110,253,.2);

}


/* =====================================================
   CREATE BUTTON
===================================================== */

.btn-setup {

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

    transition: .3s;

}


.btn-setup:hover {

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
        rgba(13,110,253,.3);

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width:576px) {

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


    .setup-section {

        min-height:
            calc(100vh - 80px);

        padding: 20px 15px;

    }


    .setup-card {

        width: 100%;

        padding: 25px;

    }

}

</style>

</head>


<body>


<header>

<nav class="nav-container">


    <!-- LOGO -->

    <div class="nav-img">

        <img
            src="https://img.magnific.com/free-vector/vector-education-logo_779267-2083.jpg?semt=ais_hybrid&w=740&q=80"
            alt="Student"
        >

    </div>


    <!-- TITLE -->

    <div class="nav-title">

        STUDENT MANAGEMENT SYSTEM

    </div>


    <!-- RIGHT SPACE -->

    <div style="width:80px;"></div>


</nav>

</header>



<section class="setup-section">


<div class="setup-card">


    <h2>

        First Time Setup

    </h2>


    <p>

        Create the Super Admin Account

    </p>



    <form
        action=""
        method="POST"
    >


        <!-- =================================================
             FULL NAME
        ================================================== -->

        <div class="mb-3">

            <label class="form-label">

                Full Name

            </label>


            <input
                type="text"
                class="form-control"
                name="name"
                required
            >

        </div>



        <!-- =================================================
             EMAIL
        ================================================== -->

        <div class="mb-3">

            <label class="form-label">

                Email Address

            </label>


            <input
                type="email"
                class="form-control"
                name="email"
                required
            >

        </div>



        <!-- =================================================
             MOBILE
        ================================================== -->

        <div class="mb-3">

            <label class="form-label">

                Mobile Number

            </label>


            <input
                type="text"
                class="form-control"
                name="mobile"
                maxlength="10"
                placeholder="Enter Mobile Number"
                required
            >

        </div>



        <!-- =================================================
             DEPARTMENT
        ================================================== -->

        <div class="mb-3">

            <label class="form-label">

                Department

            </label>


            <select
                name="stream_id"
                class="form-select"
                required
            >

                <option value="">

                    -- Select Department --

                </option>


                <?php

                while (
                    $stream =
                    $streamStmt->fetch(PDO::FETCH_ASSOC)
                ) {

                ?>

                    <option
                        value="<?= $stream['stream_id']; ?>"
                    >

                        <?= htmlspecialchars(
                            $stream['stream_name']
                        ); ?>

                    </option>

                <?php } ?>


            </select>

        </div>



        <!-- =================================================
             QUALIFICATION
        ================================================== -->

        <div class="mb-3">

            <label class="form-label">

                Qualification

            </label>


            <select
                name="qualification"
                class="form-select"
                required
            >

                <option value="">

                    -- Select Qualification --

                </option>


                <option value="B.Tech">
                    B.Tech
                </option>


                <option value="M.Tech">
                    M.Tech
                </option>


                <option value="BCA">
                    BCA
                </option>


                <option value="MCA">
                    MCA
                </option>


                <option value="MBA">
                    MBA
                </option>


                <option value="Ph.D.">
                    Ph.D.
                </option>


                <option value="Other">
                    Other
                </option>


            </select>

        </div>



        <!-- =================================================
             PASSWORD
        ================================================== -->

        <div class="mb-3">

            <label class="form-label">

                Password

            </label>


            <input
                type="password"
                class="form-control"
                name="password"
                required
            >

        </div>



        <!-- =================================================
             CONFIRM PASSWORD
        ================================================== -->

        <div class="mb-4">

            <label class="form-label">

                Confirm Password

            </label>


            <input
                type="password"
                class="form-control"
                name="confirm_password"
                required
            >

        </div>



        <!-- =================================================
             BUTTON
        ================================================== -->

        <button
            type="submit"
            class="btn btn-setup"
        >

            Create Super Admin

        </button>


    </form>


</div>

</section>


</body>

</html>