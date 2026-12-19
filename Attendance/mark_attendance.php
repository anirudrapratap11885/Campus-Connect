<?php

include "database_conn.php";


$students = [];


/* =====================================================
   SESSION
===================================================== */

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role'])
) {

    exit("Unauthorized access");
}

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];


/* =====================================================
   ALLOWED ROLES
===================================================== */

if (
    $role != 'faculty' &&
    $role != 'admin' &&
    $role != 'super_admin'
) {

    exit("Unauthorized access");
}


/* =====================================================
   LOAD COURSES
===================================================== */

if ($role == 'faculty') {

    /*
     * Faculty:
     * Only courses allocated to logged-in faculty
     */

    $stmtCourse = $conn->prepare("
        SELECT DISTINCT
            c.course_id,
            c.course_name

        FROM courses c

        INNER JOIN subject_allocation sa
            ON c.course_id = sa.course_id

        WHERE c.status = 'Active'
        AND sa.user_id = ?

        ORDER BY c.course_name
    ");

    $stmtCourse->execute([
        $user_id
    ]);

} else {

    /*
     * Admin + Super Admin:
     * All active courses
     */

    $stmtCourse = $conn->prepare("
        SELECT
            course_id,
            course_name

        FROM courses

        WHERE status = 'Active'

        ORDER BY course_name
    ");

    $stmtCourse->execute();
}


/* =====================================================
   LOAD STUDENTS
===================================================== */

if (isset($_POST['load_students'])) {

    $course =
        $_POST['course_id'];

    $stream =
        $_POST['stream_id'];

    $sem =
        $_POST['semester_id'];

    $sec =
        $_POST['section_id'];

    $subject =
        $_POST['subject_id'];

    $allocation_id =
        $_POST['faculty_id'];

    $attendance_date =
        $_POST['attendance_date'];

    
    $stmt_loading=$conn->prepare("Select * from attendance at where course_id=? and stream_id=? and semester_id=? and section_id=? and subject_id=?
    and attendance_date=?");
    $stmt_loading->execute([$course,$stream,$sem,$sec,$subject,$attendance_date]);
    $flag=false;
    if($stmt_loading->rowCount()>0){
        $stmt_student=$conn->prepare('select * from attendance at left join students st on at.student_id=st.student_id
                                      where at.course_id=? and at.stream_id=? and at.semester_id=? and at.section_id=? and at.attendance_date=?
                                      order by st.student_name');
        $stmt_student->execute([$course,
        $stream,
        $sem,
        $sec,$attendance_date]);
        $students =
           $stmt_student->fetchAll(PDO::FETCH_ASSOC);
        $flag=true;
        
    }
    else{

            /*
     * ================================================
     * GET STUDENTS
     * ================================================
     */

      $stmt_student = $conn->prepare("

        SELECT *

        FROM students

        WHERE course_id = ?
        AND stream_id = ?
        AND semester_id = ?
        AND section_id = ?

        ORDER BY student_name

      ");

      $stmt_student->execute([

        $course,
        $stream,
        $sem,
        $sec

      ]);

      $students =
           $stmt_student->fetchAll(PDO::FETCH_ASSOC);
    }


    /*
     * ================================================
     * FACULTY AUTHORIZATION
     * ================================================
     */

    if ($role == 'faculty') {

        $checkAllocation = $conn->prepare("
            SELECT allocation_id

            FROM subject_allocation

            WHERE allocation_id = ?
            AND user_id = ?

            AND course_id = ?
            AND stream_id = ?
            AND semester_id = ?
            AND section_id = ?
            AND subject_id = ?
        ");

        $checkAllocation->execute([

            $allocation_id,
            $user_id,

            $course,
            $stream,
            $sem,
            $sec,
            $subject

        ]);

        $allocation =
            $checkAllocation->fetch(PDO::FETCH_ASSOC);


        if (!$allocation) {

            exit("You are not authorized for this allocation.");
        }
    }


    /*
     * ================================================
     * GET STUDENTS
     * ================================================
     */

    // $stmt_student = $conn->prepare("

    //     SELECT *

    //     FROM students

    //     WHERE course_id = ?
    //     AND stream_id = ?
    //     AND semester_id = ?
    //     AND section_id = ?

    //     ORDER BY student_name

    // ");

    // $stmt_student->execute([

    //     $course,
    //     $stream,
    //     $sem,
    //     $sec

    // ]);

    // $students =
    //     $stmt_student->fetchAll(PDO::FETCH_ASSOC);
}


/* =====================================================
   SAVE ATTENDANCE
===================================================== */

if (isset($_POST['save_attendance'])) {

    $course_id =
        $_POST['course_id'];

    $stream_id =
        $_POST['stream_id'];

    $semester_id =
        $_POST['semester_id'];

    $section_id =
        $_POST['section_id'];

    $subject_id =
        $_POST['subject_id'];

    $attendance_date =
        $_POST['attendance_date'];

    $allocation_id =
        $_POST['allocation_id'];

    $attendance =
        $_POST['attendance'] ?? [];


    /*
     * ================================================
     * FACULTY AUTHORIZATION
     * ================================================
     */

    if ($role == 'faculty') {

        $checkAllocation = $conn->prepare("

            SELECT allocation_id

            FROM subject_allocation

            WHERE allocation_id = ?
            AND user_id = ?

            AND course_id = ?
            AND stream_id = ?
            AND semester_id = ?
            AND section_id = ?
            AND subject_id = ?

        ");

        $checkAllocation->execute([

            $allocation_id,
            $user_id,

            $course_id,
            $stream_id,
            $semester_id,
            $section_id,
            $subject_id

        ]);

        $allocation =
            $checkAllocation->fetch(PDO::FETCH_ASSOC);


        if (!$allocation) {

            exit("You are not authorized to save attendance.");
        }
    }


    /*
     * ================================================
     * GET STUDENTS
     * ================================================
     */

    $stmt_student = $conn->prepare("

        SELECT student_id

        FROM students

        WHERE course_id = ?
        AND stream_id = ?
        AND semester_id = ?
        AND section_id = ?

    ");

    $stmt_student->execute([

        $course_id,
        $stream_id,
        $semester_id,
        $section_id

    ]);

    $students =
        $stmt_student->fetchAll(PDO::FETCH_ASSOC);


    /*
     * ================================================
     * INSERT ATTENDANCE
     * ================================================
     */

    $stmt_insert = $conn->prepare("

        INSERT INTO attendance
        (
            allocation_id,
            student_id,
            course_id,
            stream_id,
            semester_id,
            section_id,
            subject_id,
            attendance_date,
            status
        )

        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)

    ");


    foreach ($students as $student) {

        $student_id =
            $student['student_id'];


        if (isset($attendance[$student_id])) {

            $status = "Present";

        } else {

            $status = "Absent";
        }


        $stmt_insert->execute([

            $allocation_id,
            $student_id,
            $course_id,
            $stream_id,
            $semester_id,
            $section_id,
            $subject_id,
            $attendance_date,
            $status

        ]);
    }


    echo "<script>

        alert('Attendance saved successfully');

        window.location.href =
        'dashboard.php?page=mark_attendance';

    </script>";

    exit();
}


if(isset($_POST['update_attendance'])){
     $course_id =
        $_POST['course_id'];

    $stream_id =
        $_POST['stream_id'];

    $semester_id =
        $_POST['semester_id'];

    $section_id =
        $_POST['section_id'];

    $subject_id =
        $_POST['subject_id'];

    $attendance_date =
        $_POST['attendance_date'];

    $allocation_id =
        $_POST['allocation_id'];

    $attendance =
        $_POST['attendance'] ?? [];

       /*
     * ================================================
     * FACULTY AUTHORIZATION
     * ================================================
     */

    if ($role == 'faculty') {

        $checkAllocation = $conn->prepare("

            SELECT allocation_id

            FROM subject_allocation

            WHERE allocation_id = ?
            AND user_id = ?

            AND course_id = ?
            AND stream_id = ?
            AND semester_id = ?
            AND section_id = ?
            AND subject_id = ?

        ");

        $checkAllocation->execute([

            $allocation_id,
            $user_id,

            $course_id,
            $stream_id,
            $semester_id,
            $section_id,
            $subject_id

        ]);

        $allocation =
            $checkAllocation->fetch(PDO::FETCH_ASSOC);


        if (!$allocation) {

            exit("You are not authorized to save attendance.");
        }
    }

//    GET student data to update

    $stmt_student=$conn->prepare('select * from attendance at left join students st on at.student_id=st.student_id
                                      where at.course_id=? and at.stream_id=? and at.semester_id=? and at.section_id=? and at.attendance_date=?
                                      order by st.student_name');
        $stmt_student->execute([$course_id,
        $stream_id,
        $semester_id,
        $section_id,$attendance_date]);
        $students =
           $stmt_student->fetchAll(PDO::FETCH_ASSOC);
        
        $update_query=$conn->prepare('update attendance as at set
          at.status=? where at.student_id=? and at.attendance_date=?');

        foreach($students as $student) {

        $student_id =
            $student['student_id'];


        if (isset($attendance[$student_id])) {

            $status = "Present";

        } else {

            $status = "Absent";
        }
        $update_query->execute([$status,$student_id,$attendance_date]);
        
        }
        echo "<script>

        alert('Attendance updated successfully');

        window.location.href =
        'dashboard.php?page=mark_attendance';

         </script>";

          exit();
}

?>


<?php if (!isset($_POST['load_students'])) { ?>

<div class="card">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold text-primary">

                    <i class="bi bi-person-check-fill"></i>

                    Mark Attendance

                </h2>

                <p class="text-muted mb-0">

                    Select class details to mark attendance

                </p>

            </div>

        </div>

        <hr>


        <form method="POST">

            <div class="row">


                <!-- =====================================
                     COURSE
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Course
                    </label>

                    <select
                        name="course_id"
                        id="attendance_course"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Course --
                        </option>

                        <?php

                        while (
                            $course =
                            $stmtCourse->fetch(PDO::FETCH_ASSOC)
                        ) {

                        ?>

                            <option
                                value="<?= htmlspecialchars($course['course_id']); ?>">

                                <?= htmlspecialchars(
                                    $course['course_name']
                                ); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- =====================================
                     STREAM
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Stream
                    </label>

                    <select
                        name="stream_id"
                        id="attendance_stream"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Stream --
                        </option>

                    </select>

                </div>


                <!-- =====================================
                     SEMESTER
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Semester
                    </label>

                    <select
                        name="semester_id"
                        id="attendance_semester"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Semester --
                        </option>

                    </select>

                </div>


                <!-- =====================================
                     SECTION
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Section
                    </label>

                    <select
                        name="section_id"
                        id="attendance_section"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Section --
                        </option>

                    </select>

                </div>


                <!-- =====================================
                     SUBJECT
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Subject
                    </label>

                    <select
                        name="subject_id"
                        id="attendance_subject"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Subject --
                        </option>

                    </select>

                </div>


                <!-- =====================================
                     FACULTY
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Faculty
                    </label>

                    <select
                        name="faculty_id"
                        id="attendance_faculty"
                        class="form-select"
                        required>

                        <option value="">
                            -- Select Faculty --
                        </option>

                    </select>

                </div>


                <!-- =====================================
                     DATE
                ====================================== -->

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Attendance Date
                    </label>

                    <input
                        type="date"
                        name="attendance_date"
                        class="form-control"
                        value="<?= date('Y-m-d'); ?>"
                        required>

                </div>

            </div>


            <!-- =====================================
                 LOAD STUDENTS
            ====================================== -->

            <div class="text-end mt-3">

                <button
                    type="submit"
                    name="load_students"
                    class="btn btn-primary">

                    <i class="bi bi-search"></i>

                    Load Students

                </button>

            </div>

        </form>

    </div>

</div>

<?php } else { ?>


<div class="card">

    <div class="card-body">

        <h4 class="fw-bold text-primary mb-4">

            <i class="bi bi-people-fill"></i>

            Student Attendance

        </h4>


        <?php if (count($students) > 0) { ?>


            <form method="POST">


                <!-- =====================================
                     KEEP SELECTED VALUES
                ====================================== -->

                <input
                    type="hidden"
                    name="course_id"
                    value="<?= htmlspecialchars($course); ?>">


                <input
                    type="hidden"
                    name="stream_id"
                    value="<?= htmlspecialchars($stream); ?>">


                <input
                    type="hidden"
                    name="semester_id"
                    value="<?= htmlspecialchars($sem); ?>">


                <input
                    type="hidden"
                    name="section_id"
                    value="<?= htmlspecialchars($sec); ?>">


                <input
                    type="hidden"
                    name="subject_id"
                    value="<?= htmlspecialchars($subject); ?>">


                <input
                    type="hidden"
                    name="attendance_date"
                    value="<?= htmlspecialchars($attendance_date); ?>">


                <input
                    type="hidden"
                    name="allocation_id"
                    value="<?= htmlspecialchars($allocation_id); ?>">


                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead class="table-primary">

                            <tr>

                                <th>S.No</th>

                                <th>Enrollment No</th>

                                <th>Student Name</th>

                                <th class="text-center">
                                    Attendance
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php

                            $sno = 1;

                            foreach ($students as $student) {

                            ?>

                                <tr>

                                    <td>
                                        <?= $sno; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $student['enrollment_no']
                                        ); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $student['student_name']
                                        ); ?>
                                    </td>

                                    <td class="text-center">

                                        <input
                                            type="checkbox"
                                            class="form-check-input"
                                            name="attendance[<?= $student['student_id']; ?>]"
                                            value="Present"
                                            checked>

                                    </td>

                                </tr>

                            <?php

                                $sno++;

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            <?php if(!$flag){ ?>
                <div class="text-end mt-4">

                    <button
                        type="submit"
                        name="save_attendance"
                        class="btn btn-success">

                        <i class="bi bi-check-circle-fill"></i>

                        Save Attendance

                    </button>

                </div>
            <?php } else { ?>
                   <div class="text-end mt-4">

                    <button
                        type="submit"
                        name="update_attendance"
                        class="btn btn-success">

                        <i class="bi bi-check-circle-fill"></i>

                        Update Attendance

                    </button>

                </div>
            <?php }?>
                 

            </form>


        <?php } else { ?>


            <div class="alert alert-warning">

                No students found for this class.

            </div>


        <?php } ?>

    </div>

</div>


<?php } ?>


<?php if (!isset($_POST['load_students'])) { ?>

<script>

/* =====================================================
   ELEMENTS
===================================================== */

const course_attend =
    document.getElementById('attendance_course');

const stream_attend =
    document.getElementById('attendance_stream');

const semester_attend =
    document.getElementById('attendance_semester');

const section_attend =
    document.getElementById('attendance_section');

const subject_attend =
    document.getElementById('attendance_subject');

const faculty_attend =
    document.getElementById('attendance_faculty');


/* =====================================================
   RESET FUNCTIONS
===================================================== */

function resetStream() {

    stream_attend.innerHTML =
        '<option value="">-- Select Stream --</option>';
}


function resetSemester() {

    semester_attend.innerHTML =
        '<option value="">-- Select Semester --</option>';
}


function resetSection() {

    section_attend.innerHTML =
        '<option value="">-- Select Section --</option>';
}


function resetSubject() {

    subject_attend.innerHTML =
        '<option value="">-- Select Subject --</option>';
}


function resetFaculty() {

    faculty_attend.innerHTML =
        '<option value="">-- Select Faculty --</option>';
}


/* =====================================================
   COURSE CHANGE
   COURSE → STREAM
===================================================== */

course_attend.addEventListener('change', function () {

    let course_id = this.value;


    resetStream();
    resetSemester();
    resetSection();
    resetSubject();
    resetFaculty();


    if (!course_id) {

        return;
    }


    fetch("Attendance/get_stream.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/x-www-form-urlencoded"

        },

        body:
            "course_id=" +
            encodeURIComponent(course_id)

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        stream_attend.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Stream loading error:",
            error
        );

    });

});


/* =====================================================
   STREAM CHANGE
   STREAM → SEMESTER
===================================================== */

stream_attend.addEventListener('change', function () {

    let course_id =
        course_attend.value;

    let stream_id =
        this.value;


    resetSemester();
    resetSection();
    resetSubject();
    resetFaculty();


    if (!course_id || !stream_id) {

        return;
    }


    fetch("Attendance/get_semester.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/x-www-form-urlencoded"

        },

        body:
            "course_id=" +
            encodeURIComponent(course_id) +

            "&stream_id=" +
            encodeURIComponent(stream_id)

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        semester_attend.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Semester loading error:",
            error
        );

    });

});


/* =====================================================
   SEMESTER CHANGE
   SEMESTER → SECTION + SUBJECT
===================================================== */

semester_attend.addEventListener('change', function () {

    let course_id =
        course_attend.value;

    let stream_id =
        stream_attend.value;

    let semester_id =
        this.value;


    resetSection();
    resetSubject();
    resetFaculty();


    if (
        !course_id ||
        !stream_id ||
        !semester_id
    ) {

        return;
    }


    /* ================================================
       LOAD SECTION
    ================================================ */

    fetch("Attendance/get_section.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/x-www-form-urlencoded"

        },

        body:
            "course_id=" +
            encodeURIComponent(course_id) +

            "&stream_id=" +
            encodeURIComponent(stream_id) +

            "&semester_id=" +
            encodeURIComponent(semester_id)

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        section_attend.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Section loading error:",
            error
        );

    });


    /* ================================================
       LOAD SUBJECT
    ================================================ */

    fetch("Attendance/get_subject.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/x-www-form-urlencoded"

        },

        body:
            "course_id=" +
            encodeURIComponent(course_id) +

            "&stream_id=" +
            encodeURIComponent(stream_id) +

            "&semester_id=" +
            encodeURIComponent(semester_id)

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        subject_attend.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Subject loading error:",
            error
        );

    });

});


/* =====================================================
   LOAD FACULTY
===================================================== */

function loadFaculty() {

    let course_id =
        course_attend.value;

    let stream_id =
        stream_attend.value;

    let semester_id =
        semester_attend.value;

    let section_id =
        section_attend.value;

    let subject_id =
        subject_attend.value;


    resetFaculty();


    if (
        !course_id ||
        !stream_id ||
        !semester_id ||
        !section_id ||
        !subject_id
    ) {

        return;
    }


    fetch("Attendance/get_faculty.php", {

        method: "POST",

        headers: {

            "Content-Type":
                "application/x-www-form-urlencoded"

        },

        body:
            "course_id=" +
            encodeURIComponent(course_id) +

            "&stream_id=" +
            encodeURIComponent(stream_id) +

            "&semester_id=" +
            encodeURIComponent(semester_id) +

            "&section_id=" +
            encodeURIComponent(section_id) +

            "&subject_id=" +
            encodeURIComponent(subject_id)

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        faculty_attend.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Faculty loading error:",
            error
        );

    });

}


/* =====================================================
   SECTION CHANGE
===================================================== */

section_attend.addEventListener('change', function () {

    loadFaculty();

});


/* =====================================================
   SUBJECT CHANGE
===================================================== */

subject_attend.addEventListener('change', function () {

    loadFaculty();

});

</script>

<?php } ?>