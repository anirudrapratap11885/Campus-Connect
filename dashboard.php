<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Student Management System</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        <link rel="stylesheet"
        href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.css">

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>




        <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>

        <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js"></script>

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

        body {
            background: #edf2f7;
            font-family: "Segoe UI", sans-serif;
            overflow-x: hidden;
        }

    .nav-container {
        height: 80px;
        background: linear-gradient(135deg, #0d6efd, #0dcaf0);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }

.nav-img img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: white;
    padding: 5px;
}

.nav-linguistics p {
    color: white;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: .5px;
    margin: 0;
}

.nav-leave {
    background: white;
    padding: 8px 18px;
    border-radius: 30px;
    transition: .3s;
}

.nav-leave:hover {
    transform: translateY(-2px);
}

.nav-leave a {
    text-decoration: none;
    color: #0d6efd;
    font-weight: 600;
}



.dashboard-container {
    display: flex;
}



.sidebar {
    width: 230px;
    min-height: calc(100vh - 90px);
    background: #1f2937;
    color: white;
    padding: 15px;
}

.sidebar h4 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: 700;
}

.sidebar .nav-link {
    color: #d6d6d6;
    padding: 10px 14px;
    border-radius: 10px;
    margin-bottom: 8px;
    transition: .3s;
    font-size: 15px;
}

.sidebar .nav-link:hover {
    background: #0d6efd;
    color: white;
}

.sidebar i {
    margin-right: 10px;
}

.accordion {
    --bs-accordion-bg: #1f2937;
    --bs-accordion-border-color: transparent;
}

.accordion-item {
    background: transparent;
    border: none;
}

.accordion-button {
    background: #1f2937;
    color: white;
    font-size: 15px;
    font-weight: 600;
    border-radius: 10px !important;
    padding: 12px;
}

.accordion-button:not(.collapsed) {
    background: #0d6efd;
    color: white;
}

.accordion-button::after {
    filter: brightness(0) invert(1);
}

.accordion-button:focus {
    box-shadow: none;
}

.accordion-body {
    background: white;
    border-radius: 0 0 10px 10px;
}

.accordion-body a {
    display: block;
    text-decoration: none;
    color: #444;
    padding: 8px;
    border-radius: 8px;
    font-size: 14px;
    transition: .3s;
}

.accordion-body a:hover {
    background: #edf5ff;
    color: #0d6efd;
}



.content {
    flex: 1;
    padding: 20px;
}



.welcome {
    background: white;
    padding: 18px 22px;
    border-radius: 14px;
    margin-bottom: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,.08);
}

.welcome h2 {
    color: #0d6efd;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 5px;
}

.welcome p {
    color: gray;
    font-size: 15px;
    margin: 0;
}



.visualizing-cards {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 18px;
}

.power-cards {
    height: 130px;
    border-radius: 15px;
    padding: 20px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: .3s;
    box-shadow: 0 8px 18px rgba(0,0,0,.12);
}

.power-cards:hover {
    transform: translateY(-5px);
}

.power-cards h1 {
    font-size: 36px;
    margin: 0;
    font-weight: bold;
}

.power-cards p {
    margin-top: 8px;
    font-size: 16px;
    font-weight: 600;
}

.power-cards i {
    font-size: 45px;
    opacity: .25;
}

.students {
    background: linear-gradient(135deg,#0d6efd,#4d9dff);
}

.courses {
    background: linear-gradient(135deg,#20c997,#14b98b);
}

.teachers {
    background: linear-gradient(135deg,#fd7e14,#ffaf45);
}

@media(max-width:992px){

    .visualizing-cards{
        grid-template-columns:repeat(2,1fr);
    }

.bottom-row{
    grid-template-columns:1fr;
}

}

@media(max-width:768px){

    .dashboard-container{
        flex-direction:column;
    }

.sidebar{
    width:100%;
    min-height:auto;
}

.visualizing-cards{
    grid-template-columns:1fr;
}

.nav-linguistics p{
    font-size:18px;
}

.nav-container{
    padding:0 15px;
}

}


.card{
    border-radius:18px;
}

.card-header{
    padding:18px 25px;
    background:linear-gradient(135deg,#0d6efd,#00b4d8)!important;
}

.card-header h4{
    font-size:24px;
    font-weight:700;
}

.card-body{
    background:white;
}

.form-label{
    font-size:15px;
    color:#444;
}

.form-control{
    height:50px;
    border-radius:10px;
    border:1px solid #ced4da;
    transition:.3s;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .18rem rgba(13,110,253,.15);
}

.btn-primary{
    background:linear-gradient(135deg,#0d6efd,#0096ff);
    border:none;
}

.btn-primary:hover{
    background:linear-gradient(135deg,#0b5ed7,#0077cc);
}

.btn{
    border-radius:10px;
    font-weight:600;
}


.form-select{
    height:50px;
    border-radius:10px;
    border:1px solid #ced4da;
    transition:.3s;
}

.form-select:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .18rem rgba(13,110,253,.15);
}


.module-grid{

    margin-top:45px;
    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));

    gap:25px;

}

.module-card{

    background:#fff;

    border-radius:16px;

    padding:25px;

    text-align:center;

    box-shadow:0 8px 18px rgba(0,0,0,.08);

    transition:.3s;

}

.module-card:hover{

    transform:translateY(-6px);

    box-shadow:0 12px 24px rgba(0,0,0,.12);

}

.module-icon{

    width:70px;

    height:70px;

    margin:auto;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    color:#fff;

    font-size:30px;

    margin-bottom:18px;

}

.module-card h4{

    font-weight:700;

    margin-bottom:10px;

}

.module-card p{

    color:#6c757d;

    min-height:48px;

    margin-bottom:20px;

}

.module-card .btn{

    width:100%;

    border-radius:10px;

    font-weight:600;

}

/* =====================================================
   DASHBOARD OVERVIEW
===================================================== */

.dashboard-overview {

    margin-top: 20px;

    display: grid;

    grid-template-columns: 1fr 1fr 1fr;
      height:20%;

    gap: 20px;

    width: 100%;
}


/* =====================================================
   DASHBOARD PANEL
===================================================== */

.dashboard-panel {

    background: #ffffff;

    border-radius: 14px;

    padding: 20px;

    min-height: 250px;

    height: auto;

    align-self: start;

    overflow: visible;

    box-shadow:
        0 5px 15px rgba(0,0,0,.08);

    box-sizing: border-box;
}


/* =====================================================
   PANEL HEADER
===================================================== */

.dashboard-panel-header {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    padding-bottom: 15px;

    border-bottom: 1px solid #eef0f2;
}


.dashboard-panel-header h4 {

    margin: 0;

    color: #0d6efd;

    font-size: 19px;

    font-weight: 700;
}


.dashboard-panel-header p {

    margin: 4px 0 0;

    color: #6c757d;

    font-size: 13px;
}


.dashboard-panel-header i {

    font-size: 25px;

    color: #0d6efd;

    opacity: .7;
}


/* =====================================================
   PANEL CONTENT
===================================================== */

.overview-content {

    min-height: 100px;

    padding-top: 18px;
}


/* =====================================================
   ATTENDANCE COURSE LIST
===================================================== */

.attendance-course-list {

    display: flex;

    flex-direction: column;

    gap: 16px;

    width: 100%;
    height:auto;
}


/* =====================================================
   ATTENDANCE COURSE
===================================================== */

.attendance-course {

    width: 100%;

    padding: 10px 0;
}


/* =====================================================
   COURSE NAME + PERCENTAGE
===================================================== */

.attendance-course-info {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 7px;
}


.attendance-course-name {

    color: #374151;

    font-size: 14px;

    font-weight: 600;
}


.attendance-percentage {

    color: #0d6efd;

    font-size: 14px;

    font-weight: 700;
}


/* =====================================================
   ATTENDANCE PROGRESS
===================================================== */

.attendance-progress {

    width: 100%;

    height: 7px;

    background: #eef2f7;

    border-radius: 10px;

    overflow: hidden;
}


.attendance-progress-bar {

    height: 100%;

    background: #0d6efd;

    border-radius: 10px;

    transition: width 0.4s ease;
}


/* =====================================================
   NO ATTENDANCE DATA
===================================================== */

.attendance-no-data {

    min-height: 150px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    text-align: center;

    color: #9ca3af;
}


.attendance-no-data i {

    font-size: 32px;

    margin-bottom: 10px;
}


.attendance-no-data p {

    margin: 0;

    font-size: 14px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 992px) {

    .dashboard-overview {

        grid-template-columns: 1fr;

    }

}


@media(max-width: 768px) {

    .dashboard-overview {

        gap: 15px;

    }

    .dashboard-panel {

        min-height: 220px;

    }

}
/* =====================================================
   ACADEMIC STRUCTURE
===================================================== */

.academic-structure-content {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 12px;

    padding-top: 2px;
}


/* =====================================================
   ACADEMIC ITEM
===================================================== */

.academic-item {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 12px 14px;

    background: #f8fafc;

    border: 1px solid #eef2f7;

    border-radius: 9px;

}


/* =====================================================
   ITEM NAME
===================================================== */

.academic-item-name {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #374151;

    font-size: 13px;

    font-weight: 500;

}


/* =====================================================
   ITEM ICON
===================================================== */

.academic-item-name i {

    color: #0d6efd;

    font-size: 16px;

}


/* =====================================================
   ITEM VALUE
===================================================== */

.academic-item-value {

    color: #0d6efd;

    font-size: 17px;

    font-weight: 700;

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 500px) {

    .academic-structure-content {

        grid-template-columns: 1fr;

    }

}

.chart-container {
    width: 100%;
    height: 200px;
}

.chart-container canvas {
    width: 100% !important;
    height: 195px !important;
    max-width: 100%;
}
</style>

</head>

<body>

    <header>

        <nav class="nav-container">

            <div class="nav-img">
                <img src="https://img.magnific.com/free-vector/vector-education-logo_779267-2083.jpg?semt=ais_hybrid&w=740&q=80" alt="Student">
            </div>

            <div class="nav-linguistics">

                <p>STUDENT MANAGEMENT SYSTEM</p>

            </div>

            <div class="nav-leave">

                <a href="logout.php">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>

            </div>

        </nav>

    </header>
    <?php
    if(isset($_GET['page'])&& $_GET['page']=='academic_setup'){
        include "Academics/academic_setup.php";
    }
else{
?>
<main class="dashboard-container">
    <aside class="sidebar">
    <?php if(isset($_SESSION['role'])&& ($_SESSION['role']=='admin' || $_SESSION['role']=='super_admin')){ ?>
        <h4>Admin Panel</h4>
    <?php } else{ ?>

    <h4>Faculty Panel</h4>
<?php }?>

<a href="dashboard.php" class="nav-link">
    <i class="bi bi-speedometer2"></i>
    Dashboard
</a>


<?php
if (
isset($_SESSION['role']) &&
($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'super_admin'))     {
?>

<a href="dashboard.php?page=academic_setup" class="nav-link">
    <i class="bi bi-mortarboard-fill"></i>
    Academics
</a>




<!-- ==========================================
SIDEBAR ACCORDION
=========================================== -->

<div class="accordion" id="sidebarAccordion">


    <!-- ==========================================
    STUDENTS
    =========================================== -->

    <div class="accordion-item">

        <h2 class="accordion-header">

            <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#studentMenu"
            aria-expanded="false"
            aria-controls="studentMenu">

            Students

        </button>

    </h2>


    <div
    id="studentMenu"
    class="accordion-collapse collapse"
    data-bs-parent="#sidebarAccordion">

    <div class="accordion-body">

        <a href="dashboard.php?page=view_student">

            <i class="bi bi-people-fill"></i>

            View Students

        </a>

    </div>

</div>

</div>


<!-- ==========================================
USERS
=========================================== -->

<div class="accordion-item">

    <h2 class="accordion-header">

        <button
        type="button"
        class="accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#userMenu"
        aria-expanded="false"
        aria-controls="userMenu">

        Users

    </button>

     </h2>


<div
    id="userMenu"
    class="accordion-collapse collapse"
    data-bs-parent="#sidebarAccordion">

    <div class="accordion-body">

    <a href="dashboard.php?page=view_user">

        <i class="bi bi-people-fill"></i>

        View Users

    </a>

    </div>

</div>

</div>



<!-- ==========================================
REPORT
=========================================== -->



<div class="accordion-item">

    <h2 class="accordion-header">

        <button
        type="button"
        class="accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#reportMenu"
        aria-expanded="false"
        aria-controls="reportMenu">

        Reports

    </button>

     </h2>


<div
    id="reportMenu"
    class="accordion-collapse collapse"
    data-bs-parent="#sidebarAccordion">

    <div class="accordion-body">
           <a href="dashboard.php?page=student_report">

                   <i class="bi bi-people-fill"></i>

            Student Report

          </a>

              <a href="dashboard.php?page=user_report">

                   <i class="bi bi-people-fill"></i>

            User Report

          </a>
       

    </div>

</div>

</div>

<?php } ?>


<!-- ==========================================
ATTENDANCE
=========================================== -->

<div class="accordion-item">

    <h2 class="accordion-header">

        <button
        type="button"
        class="accordion-button collapsed"
        data-bs-toggle="collapse"
        data-bs-target="#attendanceMenu"
        aria-expanded="false"
        aria-controls="attendanceMenu">

        Attendance Portal

    </button>

</h2>


<div
id="attendanceMenu"
class="accordion-collapse collapse"
data-bs-parent="#sidebarAccordion">

<div class="accordion-body">

    <!-- Mark Attendance -->

    <a href="dashboard.php?page=mark_attendance">

        <i class="bi bi-person-check-fill"></i>

        Mark Attendance

    </a>


    <!-- View Attendance -->

    <a href="dashboard.php?page=view_attendance">

        <i class="bi bi-calendar-check-fill"></i>

        View Attendance

    </a>

</div>

</div>

</div>


</div>

</aside>
<section class="content">

    <?php
    if(isset($_GET['page']) && $_GET['page']=='mark_attendance'){
        include "Attendance/mark_attendance.php";
    }
elseif(isset($_GET['page']) && $_GET['page']=='view_attendance'){
    include "Attendance/view_attendance.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='add_course'){
    include "CourseModule/add_course.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='view_course'){
    include "Academics/CourseModule/view_course.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='view_streams'){
    include "Academics/streams/view_stream.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='view_sections'){
    include "Academics/sections/view_section.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='view_subjects'){
    include "Academics/subjects/view_subjects.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='subject_allocation'){
    include "Academics/Subject_alloc/subject_allocation.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='view_user'){
    include "UserModule/view_users.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='view_student'){
    include "Student_Module/view_student.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='student_report'){
    include "Student_Module/view_report.php";
}
elseif(isset($_GET['page']) && $_GET['page']=='user_report'){
    include "UserModule/view_report.php";
}
else{
    include "database_conn.php";
     $user_id=$_SESSION['user_id'];

  if($_SESSION['role']=='admin'||$_SESSION['role']=='super_admin'){

    $stmt=$conn->prepare('Select count(*) as course_count from courses');
    $stmt->execute();
    $result=$stmt->fetch(PDO::FETCH_ASSOC);
    if($result){
        $c_count=$result['course_count'];
    }
    else{
       $c_count=0;
    }

    $stmt1=$conn->prepare('select count(*) as total_faculty from users where role=?');
    $stmt1->execute(['faculty']);
    $result1=$stmt1->fetch(PDO::FETCH_ASSOC);
   if($result1){
     $f_count=$result1['total_faculty'];
    }
   else{
    $f_count=0;
   }

   $stmt2=$conn->prepare('select count(*) as total_students from students');
   $stmt2->execute();
   $result2=$stmt2->fetch(PDO::FETCH_ASSOC);
   if($result2){
     $s_count=$result2['total_students'];
   }
   else{
    $s_count=0;
   }
  }
  else{
   
    $courses_count=$conn->prepare('select count(distinct course_id) as course_count from subject_allocation where user_id=?');
    $courses_count->execute([$user_id]);
    $result1=$courses_count->fetch(PDO:: FETCH_ASSOC);
    if($result1){
        $c_count=$result1['course_count'];
    }
    else{
        $c_count=0;
    }

   $stmt2=$conn->prepare('select count(distinct st.student_id) as total_students from subject_allocation sub inner join students st on sub.course_id=st.course_id where
   sub.user_id=?');
   $stmt2->execute([$user_id]);
   $result2=$stmt2->fetch(PDO::FETCH_ASSOC);
   if($result2){
     $s_count=$result2['total_students'];
   }
   else{
    $s_count=0;
   }

    $stmt1=$conn->prepare('SELECT COUNT(DISTINCT subject_id, attendance_date) AS total_sessions
    FROM attendance
    WHERE allocation_id IN (
        SELECT allocation_id
        FROM subject_allocation
        WHERE user_id = ?
    )');
    $stmt1->execute([$user_id]);
    $result3=$stmt1->fetch(PDO::FETCH_ASSOC);
   if($result3){
     $f_count=$result3['total_sessions'];
    }
   else{
    $f_count=0;
   }


  }
?>

<div class="welcome">

  <?php
     $user_name=explode(" ",$_SESSION['user_name'])[0];
     if(isset($_SESSION['role'])&& ($_SESSION['role']=='admin' || $_SESSION['role']=='super_admin')){ ?>
    <h2>Welcome back, Administrator 👋</h2>
    <p>Manage your campus activities from here.</p>
  <?php } else{ ?>

  <h2>Welcome <?=htmlspecialchars("Prof. ".$user_name)?>👋</h2>
  <p>Here's what's happening with your classes today.</p>
  <?php }?>


<style>
    .visualizing-cards a{
        text-decoration:none;
    }
</style>

</div>

<div class="visualizing-cards">

<?php if($_SESSION['role']=='faculty'){?>

    <div class="power-cards students">
        <div>

            <h1><?php echo $s_count?></h1>

            <p>Allocated Students</p>

        </div>

        <i class="bi bi-people-fill"></i>

    </div>


   

    <div class="power-cards courses">

        <div>

            <h1><?php echo $c_count?></h1>

            <p>Allocated Courses</p>

        </div>

        <i class="bi bi-book-half"></i>

    </div>
 


            <div class="power-cards teachers">

        <div>
      
            <h1><?php echo $f_count?></h1>

            <p>Attendance Sessions</p>

        </div>

        <i class="bi bi-person-workspace"></i>

    </div>

   <?php } else{?>


           <a href="dashboard.php?page=view_student">
                  <div class="power-cards students">
                  <div>

                        <h1><?php echo $s_count?></h1>

                           <p>Total Students</p>

                  </div>

                       <i class="bi bi-people-fill"></i>

                   </div>
            </a>

            <a href="dashboard.php?page=view_course">

                     <div class="power-cards courses">

                     <div>

                          <h1><?php echo $c_count?></h1>

                          <p>Total Courses</p>

                     </div>

                       <i class="bi bi-book-half"></i>

                     </div>
             </a>

            <a href="dashboard.php?page=view_user">
                       <div class="power-cards teachers">

                      <div>
      
                          <h1><?php echo $f_count?></h1>

                           <p>Total Faculty</p>

                       </div>

                      <i class="bi bi-person-workspace"></i>

                      </div>

             </a>
    <?php }?>
      
</div>

<!-- =====================================================
     DASHBOARD OVERVIEW
===================================================== -->

<div class="dashboard-overview">


    <!-- =================================================
         ATTENDANCE OVERVIEW
    ================================================== -->

    <div class="dashboard-panel">

        <div class="dashboard-panel-header">

            <div>

                <h4>
                    Attendance Overview
                </h4>

                <p>
                    Course-wise attendance performance
                </p>

            </div>

            <i class="bi bi-calendar-check-fill"></i>

        </div>


        <div class="overview-content">

            <div
                class="attendance-course-list"
                id="course_overview">

                <!-- AJAX data will be inserted here -->

            </div>

        </div>

    </div>



    <!-- =================================================
         ACADEMIC STRUCTURE
    ================================================== -->

    <?php if($_SESSION['role']=='admin'||$_SESSION['role']=='super_admin'){?>

    <div class="dashboard-panel">

        <div class="dashboard-panel-header">

            <div>

                <h4>
                    Academic Structure
                </h4>

                <p>
                    Current academic setup
                </p>

            </div>

            <i class="bi bi-mortarboard-fill"></i>

        </div>


        <div class="overview-content">

            <div
                class="academic-structure-content"
                id="academic_structure">

                <!-- AJAX data will be inserted here -->

            </div>

         </div>
    </div>
    <?php } else{?>
            <div class="dashboard-panel">

        <div class="dashboard-panel-header">

            <div>

                <h4>
                    Allocated Academic Structure
                </h4>

                <p>
                    Current academic setup
                </p>

            </div>

            <i class="bi bi-mortarboard-fill"></i>

        </div>


        <div class="overview-content">

            <div
                class="academic-structure-content"
                id="academic_structure">

                <!-- AJAX data will be inserted here -->

            </div>

         </div>
    </div>
     <?php } ?>

    <div class="dashboard-panel">

        <div class="dashboard-panel-header">

            <div>

                <h4>
                    Attendance Performance
                </h4>

                <p>
                    Overall attendance distribution
                </p>

            </div>

            <i class="bi bi-pie-chart-fill"></i>

        </div>


        <div class="chart-container">

            <canvas id="myChart"></canvas>

        </div>

    </div>


</div>
<?php } ?>
</section>
</main>
<?php }?>




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>

<script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js"></script>

<script>
    if (document.querySelector('#courseTable')) {
        new DataTable('#courseTable');
    }
if (document.querySelector('#sectionTable')) {
    new DataTable('#sectionTable');
}

if (document.querySelector('#studentTable')) {
    new DataTable('#studentTable');
}

if (document.querySelector('#subjectTable')) {
    new DataTable('#subjectTable');
}
if (document.querySelector('#allocationTable')) {
    new DataTable('#allocationTable');
}
if (document.querySelector('#userTable')) {
    new DataTable('#userTable');
}


/* -------FUNCTION FOR ATTENDANCE AND CHART------------
   ----------------------------------------------------
   ----------------------------------------------------
*/

function load_chart_and_attendance(){


   const attendance_course_list=document.getElementById('course_overview');

            fetch('get_dashboard_data.php')

            .then(function(response) {

                return response.json();

            })

            .then(function(data) {


    

                 if (!data.success) {

                    attendance_course_list.innerHTML = `

                        <div class="attendance-no-data">

                            <i class="bi bi-calendar-x"></i>

                            <p>
                                No attendance data available.
                             </p>

                        </div>

                     `;

                     return;

                 }


                 attendance_course_list.innerHTML = "";



                if (
                     !data.attendance_overview ||
                     data.attendance_overview.length === 0
                 ) {

                    attendance_course_list.innerHTML = `

                  <div class="attendance-no-data">

                            <i class="bi bi-calendar-x"></i>

                             <p>
                        No attendance data available.
                            </p>

                        </div>

                    `;

                    return;

                 }


                 data.attendance_overview.forEach(
                    function(course) {


                         let present =
                             Number(course.present);

                         let absent =
                            Number(course.absent);


                        let total =
                            present + absent;


                        let percentage = 0;


                        if (total > 0) {

                            percentage =
                                (present / total) * 100;

                        }

               
                        attendance_course_list.innerHTML += `

                        <div class="attendance-course">

                                 <div class="attendance-course-info">

                                       <span class="attendance-course-name">
                                           ${course.course_name}
                                      </span>

                                      <span class="attendance-percentage">
                                         ${percentage.toFixed(0)}%
                                    </span>

                                 </div>


                                 <div class="attendance-progress">

                                     <div
                                           class="attendance-progress-bar"
                                           style="width: ${percentage}%;">
                                     </div>
        
                                 </div>

                        </div>

                         `;

                     }
                );


            })



    /* =================================================
       ERROR HANDLING
    ================================================== */

             .catch(function(error) {

                 console.error(
                     "Dashboard attendance error:",
                     error
                 );


                 attendance_course_list.innerHTML = `

                     <div class="attendance-no-data">

                        <i class="bi bi-exclamation-circle"></i>

                        <p>
                    Unable to load attendance data.
                        </p>

                     </div>

                 `;
        
            });
}

if (document.getElementById('course_overview')) {
    load_chart_and_attendance();
}
/*-------------------------------------------------------------------------------------------*/


    

    






/*=============function==for==academic data====================================================
================================================================================================
-===============================================================================================*/


function dash_2_data(){

      const structure_data =
   document.getElementById('academic_structure');


    fetch('get_dash2.php')

        .then(function(response) {

           return response.json();

    })

    .then(function(data) {



        if (!data.success) {

            alert("Data not found");

            return;

        }

        
        structure_data.innerHTML = `

            <div class="academic-item">

                <span class="academic-item-name">
                    <i class="bi bi-book"></i>
                    Courses
                </span>

                <span class="academic-item-value">
                    ${data.course}
                </span>

            </div>


            <div class="academic-item">

                <span class="academic-item-name">
                    <i class="bi bi-diagram-3"></i>
                    Streams
                </span>

                <span class="academic-item-value">
                    ${data.streams}
                </span>

            </div>


            <div class="academic-item">

                <span class="academic-item-name">
                    <i class="bi bi-collection"></i>
                    Sections
                </span>

                <span class="academic-item-value">
                    ${data.section}
                </span>

            </div>


            <div class="academic-item">

                <span class="academic-item-name">
                    <i class="bi bi-journal-bookmark"></i>
                    Subjects
                </span>

                <span class="academic-item-value">
                    ${data.subject}
                </span>

            </div>

        `;

    });

}

if (document.getElementById('academic_structure')) {
    dash_2_data();
}

/*===================================================================================================
=====================================================================================================*/

// pct.push(percentage);
// course_array.push(course.course_name);

 const ctx =document.getElementById('myChart');

if (ctx) {

    fetch('get_dash3.php')

        .then(function(response) {
            return response.json();
        })

        .then(function(data) {

            let present =
                Number(data.status[0].present);

            let absent =
                Number(data.status[0].absent);
            
            if (present === 0 && absent === 0) {

        const chartContainer =
            document.querySelector('.chart-container');

        chartContainer.innerHTML = `
            <div class="attendance-no-data">
                <i class="bi bi-calendar-x"></i>
                <p>No attendance recorded today.</p>
            </div>
        `;

        return;
    }

            new Chart(ctx, {

                type: 'pie',

                plugins: [ChartDataLabels],

                data: {

                    labels: ['Present', 'Absent'],

                    datasets: [{

                        label: 'Attendance',

                        data: [
                            present,
                            absent
                        ],

                        borderWidth: 1

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            position: 'top'
                        },

                        datalabels: {

                            formatter: function(value) {
                                return value;
                            },

                            color: '#ffffff',

                            font: {
                                weight: 'bold',
                                size: 14
                            }

                        }

                    }

                }

            });

        });

}
   
</script>


</body>

</html>