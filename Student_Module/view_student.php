<?php

include "database_conn.php";

// fetching sessions
$session_data=$conn->prepare('Select * from sessions');




if (isset($_POST['add_student'])) {

    $enrollment_no = trim($_POST['enrollment_no']);
    $student_name  = trim($_POST['student_name']);
    $course_id     = $_POST['course_id'];
    $stream_id     = $_POST['stream_id'];
    $semester_id   = $_POST['semester_id'];
    $section_id    = $_POST['section_id'];
    $email         = trim($_POST['email']);
    $mobile        = trim($_POST['mobile']);
    $session_id=trim($_POST['session_id']);


    if (
        empty($enrollment_no) ||
        empty($student_name) ||
        empty($course_id) ||
        empty($stream_id) ||
        empty($semester_id) ||
        empty($section_id) ||
        empty($email) ||
        empty($mobile)||
        empty($session_id)
    ) {

        echo "<script>
            alert('All fields are required');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }


   

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "<script>
            alert('Please enter a valid email address');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }


    /*
    -------------------------------
    CHECK ENROLLMENT NUMBER
    -------------------------------
    */

    $checkEnrollment = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE enrollment_no = ?
    ");

    $checkEnrollment->execute([
        $enrollment_no
    ]);


    if ($checkEnrollment->rowCount() > 0) {

        echo "<script>
            alert('Enrollment number already exists');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }


    /*
    -------------------------------
    CHECK EMAIL
    -------------------------------
    */

    $checkEmail = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE email = ?
    ");

    $checkEmail->execute([
        $email
    ]);


    if ($checkEmail->rowCount() > 0) {

        echo "<script>
            alert('Email already exists');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }


    /*
    -------------------------------
    INSERT STUDENT
    -------------------------------
    */

    $stmtAdd = $conn->prepare("
        INSERT INTO students
        (
            enrollment_no,
            student_name,
            course_id,
            stream_id,
            semester_id,
            section_id,
            email,
            mobile,
            session_id
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?,?
        )
    ");


    if ($stmtAdd->execute([
        $enrollment_no,
        $student_name,
        $course_id,
        $stream_id,
        $semester_id,
        $section_id,
        $email,
        $mobile,
        $session_id
    ])) {

        echo "<script>
            alert('Student Added Successfully');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }
}




if (isset($_POST['update_student'])) {

    $student_id    = $_POST['student_id'];
    $enrollment_no = trim($_POST['enrollment_no']);
    $student_name  = trim($_POST['student_name']);
    $course_id     = $_POST['course_id'];
    $stream_id     = $_POST['stream_id'];
    $semester_id   = $_POST['semester_id'];
    $section_id    = $_POST['section_id'];
    $email         = trim($_POST['email']);
    $mobile        = trim($_POST['mobile']);
    $session_id=trim($_POST['session_id']);


    if (
        empty($student_id) ||
        empty($enrollment_no) ||
        empty($student_name) ||
        empty($course_id) ||
        empty($stream_id) ||
        empty($semester_id) ||
        empty($section_id) ||
        empty($email) ||
        empty($mobile)||
        empty($session_id)
    ) {

        echo "<script>
            alert('All fields are required');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "<script>
            alert('Please enter a valid email address');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }


    /*
    -------------------------------
    CHECK ENROLLMENT
    EXCEPT CURRENT STUDENT
    -------------------------------
    */

    $checkEnrollment = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE enrollment_no = ?
        AND student_id != ?
    ");

    $checkEnrollment->execute([
        $enrollment_no,
        $student_id
    ]);


    if ($checkEnrollment->rowCount() > 0) {

        echo "<script>
            alert('Enrollment number already exists');
            window.location.href='dashboard.php?page=view_student&edit=' + " . (int)$student_id . ";
        </script>";

        exit();
    }


    /*
    -------------------------------
    CHECK EMAIL
    EXCEPT CURRENT STUDENT
    -------------------------------
    */

    $checkEmail = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE email = ?
        AND student_id != ?
    ");

    $checkEmail->execute([
        $email,
        $student_id
    ]);


    if ($checkEmail->rowCount() > 0) {

        echo "<script>
            alert('Email already exists');
            window.location.href='dashboard.php?page=view_student&edit=' + " . (int)$student_id . ";
        </script>";

        exit();
    }


    /*
    -------------------------------
    UPDATE
    -------------------------------
    */

    $stmtUpdate = $conn->prepare("
        UPDATE students
        SET
            enrollment_no = ?,
            student_name = ?,
            course_id = ?,
            stream_id = ?,
            semester_id = ?,
            section_id = ?,
            email = ?,
            mobile = ?
            session=?
        WHERE student_id = ?
    ");


    if ($stmtUpdate->execute([
        $enrollment_no,
        $student_name,
        $course_id,
        $stream_id,
        $semester_id,
        $section_id,
        $email,
        $mobile,
        $session_id,
        $student_id
    ])) {

        echo "<script>
            alert('Student Updated Successfully');
            window.location.href='dashboard.php?page=view_student';
        </script>";

        exit();
    }
}


/*
===========================================================
FETCH STUDENT FOR EDIT
===========================================================
*/

$editData = null;

if (isset($_GET['edit'])) {

    $student_id = $_GET['edit'];

    $stmtEdit = $conn->prepare("
        SELECT *
        FROM students st
        inner join sessions s
        on st.session_id=s.session_id
        WHERE student_id = ?
    ");

    $stmtEdit->execute([
        $student_id
    ]);

    $editData = $stmtEdit->fetch(PDO::FETCH_ASSOC);
}


/*
===========================================================
FETCH COURSES
===========================================================
*/

$stmtCourse = $conn->prepare("
    SELECT course_id, course_name
    FROM courses
    WHERE status = 'Active'
    ORDER BY course_name
");

$stmtCourse->execute();


/*
===========================================================
FETCH STUDENTS
===========================================================
*/

$stmt = $conn->prepare("
    SELECT

        s.student_id,
        s.enrollment_no,
        s.student_name,

        c.course_name,

        st.stream_name,

        sem.semester_name,

        sec.section_name,

        s.email,
        s.mobile,
        s.created_at,
        se.session_name

    FROM students s
    inner join 
    sessions se
      on s.session_id=se.session_id
    INNER JOIN courses c
        ON s.course_id = c.course_id

    INNER JOIN streams st
        ON s.stream_id = st.stream_id

    INNER JOIN semesters sem
        ON s.semester_id = sem.semester_id

    INNER JOIN sections sec
        ON s.section_id = sec.section_id

    ORDER BY s.student_id DESC
");

$stmt->execute();

?>


<!-- =====================================================
     STUDENT MANAGEMENT
===================================================== -->

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">


        <!-- HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold text-primary">

                    <i class="bi bi-people-fill"></i>

                    Student Management

                </h2>

                <p class="text-muted mb-0">

                    Manage students

                </p>

            </div>

        <?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>
            <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addStudentModal">

                <i class="bi bi-plus-circle-fill"></i>

                Add Student

            </button>
        <?php }?>

        </div>


        <hr>


        <!-- =================================================
             STUDENT TABLE
        ================================================== -->

        <?php if ($stmt->rowCount() > 0) { ?>

            <div class="table-responsive">

                <table
                    id="studentTable"
                    class="table table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th>S.No</th>

                            <th>Enrollment No</th>

                            <th>Student Name</th>

                            <th>Course</th>

                            <th>Stream</th>

                            <th>Semester</th>

                            <th>Section</th>

                            <th>Email</th>

                            <th>Mobile</th>

                            <th>Session</th>

                            <?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>

                                <th class="text-center">Action</th>
                            <?php } ?>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        $sno = 1;

                        while (
                            $row =
                            $stmt->fetch(PDO::FETCH_ASSOC)
                        ) {

                        ?>

                        <tr>

                            <td>
                                <?= $sno++; ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['enrollment_no']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['student_name']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['course_name']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['stream_name']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['semester_name']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['section_name']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['email']
                                ); ?>
                            </td>


                            <td>
                                <?= htmlspecialchars(
                                    $row['mobile']
                                ); ?>
                            </td>


                            <td>

                                <?=htmlspecialchars($row['session_name']);?>

                            </td>

                    <?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>
                            <td class="text-center">

                                <a
                                    href="dashboard.php?page=view_student&edit=<?= $row['student_id']; ?>"
                                    class="btn btn-warning btn-sm me-1">

                                    <i class="bi bi-pencil-fill"></i>

                                </a>


                                <a
                                    href="Student_Module/delete_student.php?id=<?= $row['student_id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this student?');">

                                    <i class="bi bi-trash-fill"></i>

                                </a>

                            </td>
                    <?php }?>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>


        <?php } else { ?>


            <!-- EMPTY STATE -->

            <div class="text-center py-5">

                <i
                    class="bi bi-people display-1 text-secondary">
                </i>

                <h4 class="mt-3">

                    No Student Found

                </h4>

                <p class="text-muted">

                    Add your first student to get started.

                </p>

            </div>


        <?php } ?>


    </div>

</div>


<!-- =====================================================
     ADD STUDENT MODAL
===================================================== -->

<div
    class="modal fade"
    id="addStudentModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-person-plus-fill"></i>

                    Add Student

                </h5>  

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <form method="POST">

                <div class="modal-body">


                    <!-- ENROLLMENT -->

                    <div class="mb-3">

                        <label class="form-label">
                            Enrollment No
                        </label>

                        <input
                            type="text"
                            name="enrollment_no"
                            class="form-control"
                            placeholder="Enter Enrollment No"
                            required>

                    </div>


                    <!-- STUDENT NAME -->

                    <div class="mb-3">

                        <label class="form-label">
                            Student Name
                        </label>

                        <input
                            type="text"
                            name="student_name"
                            class="form-control"
                            placeholder="Enter Student Name"
                            required>

                    </div>


                    <!-- EMAIL -->

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter Email"
                            required>

                    </div>


                    <!-- MOBILE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Mobile
                        </label>

                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            placeholder="Enter Mobile Number"
                            maxlength="15"
                            required>

                    </div>


                    <!-- COURSE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course
                        </label>

                        <select
                            name="course_id"
                            id="course_add"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Course --
                            </option>

                            <?php

                            $stmtCourse->execute();

                            while (
                                $course =
                                $stmtCourse->fetch(PDO::FETCH_ASSOC)
                            ) {

                            ?>

                                <option
                                    value="<?= $course['course_id']; ?>">

                                    <?= htmlspecialchars(
                                        $course['course_name']
                                    ); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>


                    <!-- STREAM -->

                    <div class="mb-3">

                        <label class="form-label">
                            Stream
                        </label>

                        <select
                            name="stream_id"
                            id="stream_add"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Stream --
                            </option>

                        </select>

                    </div>


                    <!-- SEMESTER -->

                    <div class="mb-3">

                        <label class="form-label">
                            Semester
                        </label>

                        <select
                            name="semester_id"
                            id="sem_add"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Semester --
                            </option>

                        </select>

                    </div>



                    <div class="mb-3">

                        <label class="form-label">
                            Session
                        </label>

                        <select
                            name="session_id"
                            id="session_add"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Session --
                            </option>

                            <?php
                            $session_data->execute();

                            while (
                                $session_result =
                                $session_data->fetch(PDO::FETCH_ASSOC)
                            ) {

                            ?>

                                <option
                                    value="<?= $session_result['session_id']; ?>">

                                    <?= htmlspecialchars(
                                        $session_result['session_name']
                                    ); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>


                    <!-- SECTION -->

                    <div class="mb-3">

                        <label class="form-label">
                            Section
                        </label>

                        <select
                            name="section_id"
                            id="section_add"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Section --
                            </option>

                        </select>

                    </div>


                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        name="add_student"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle-fill"></i>

                        Save Student

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- =====================================================
     EDIT STUDENT MODAL
===================================================== -->

<?php if ($editData) { ?>


<div
    class="modal fade"
    id="editStudentModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <div class="modal-header bg-warning">

                <h5 class="modal-title">

                    <i class="bi bi-pencil-fill"></i>

                    Edit Student

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <form method="POST">

                <div class="modal-body">


                    <input
                        type="hidden"
                        name="student_id"
                        value="<?= $editData['student_id']; ?>">


                    <!-- ENROLLMENT -->

                    <div class="mb-3">

                        <label class="form-label">
                            Enrollment No
                        </label>

                        <input
                            type="text"
                            name="enrollment_no"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $editData['enrollment_no']
                            ); ?>"
                            required>

                    </div>


                    <!-- NAME -->

                    <div class="mb-3">

                        <label class="form-label">
                            Student Name
                        </label>

                        <input
                            type="text"
                            name="student_name"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $editData['student_name']
                            ); ?>"
                            required>

                    </div>


                    <!-- EMAIL -->

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $editData['email']
                            ); ?>"
                            required>

                    </div>


                    <!-- MOBILE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Mobile
                        </label>

                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            value="<?= htmlspecialchars(
                                $editData['mobile']
                            ); ?>"
                            maxlength="15"
                            required>

                    </div>


                    <!-- COURSE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course
                        </label>

                        <select
                            name="course_id"
                            id="course_edit"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Course --
                            </option>

                            <?php

                            $stmtCourse->execute();

                            while (
                                $course =
                                $stmtCourse->fetch(PDO::FETCH_ASSOC)
                            ) {

                            ?>

                                <option
                                    value="<?= $course['course_id']; ?>"
                                    <?= (
                                        $editData['course_id']
                                        == $course['course_id']
                                    )
                                    ? 'selected'
                                    : ''; ?>>

                                    <?= htmlspecialchars(
                                        $course['course_name']
                                    ); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>


                    <!-- STREAM -->

                    <div class="mb-3">

                        <label class="form-label">
                            Stream
                        </label>

                        <select
                            name="stream_id"
                            id="stream_edit"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Stream --
                            </option>

                        </select>

                    </div>


                    <!-- SEMESTER -->

                    <div class="mb-3">

                        <label class="form-label">
                            Semester
                        </label>

                        <select
                            name="semester_id"
                            id="sem_edit"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Semester --
                            </option>

                        </select>

                    </div>


                     <div class="mb-3">

                        <label class="form-label">
                            Session
                        </label>

                        <select
                            name="session_id"
                            id="session_edit"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Session --
                            </option>

                            <?php
                            $session_data->execute();
                            while (
                                $result_session =
                                $session_data->fetch(PDO::FETCH_ASSOC)
                            ) {

                            ?>

                                <option
                                    value="<?= $result_session['session_id']; ?>"
                                    <?= (
                                        $editData['session_id']
                                        == $result_session['session_id']
                                    )
                                    ? 'selected'
                                    : ''; ?>>

                                    <?= htmlspecialchars(
                                        $result_session['session_name']
                                    ); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>




                    <!-- SECTION -->

                    <div class="mb-3">

                        <label class="form-label">
                            Section
                        </label>

                        <select
                            name="section_id"
                            id="section_edit"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Section --
                            </option>

                        </select>

                    </div>


                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        name="update_student"
                        class="btn btn-warning">

                        <i class="bi bi-pencil-square"></i>

                        Update Student

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<?php } ?>



<script>


/*
===========================================================
ADD STUDENT
===========================================================
*/


const courseAdd =
    document.getElementById("course_add");

const streamAdd =
    document.getElementById("stream_add");

const semesterAdd =
    document.getElementById("sem_add");

const sectionAdd =
    document.getElementById("section_add");


/*
===========================================================
COURSE CHANGE - ADD STUDENT
Course → Stream
Course → Semester
===========================================================
*/

courseAdd.addEventListener("change", function () {

    let course_id = this.value;


    /*
    Reset Stream
    */

    streamAdd.innerHTML =
        '<option value="">-- Select Stream --</option>';


    /*
    Reset Semester
    */

    semesterAdd.innerHTML =
        '<option value="">-- Select Semester --</option>';


    /*
    Reset Section
    */

    sectionAdd.innerHTML =
        '<option value="">-- Select Section --</option>';


    /*
    If Course is empty
    */

    if (!course_id) {

        return;

    }


    /*
    =======================================================
    COURSE → STREAM
    =======================================================
    */

    fetch(
        "Student_Module/get_stream.php",
        {

            method: "POST",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body:
                "course_id=" + course_id

        }
    )

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        streamAdd.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Stream Error:",
            error
        );

    });


    /*
    =======================================================
    COURSE → SEMESTER
    =======================================================
    */

    fetch(
        "Student_Module/get_semester.php",
        {

            method: "POST",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body:
                "course_id=" + course_id

        }
    )

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        semesterAdd.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Semester Error:",
            error
        );

    });

});


/*
===========================================================
LOAD ADD SECTION
===========================================================
*/

function loadAddSections() {


    let course_id =
        courseAdd.value;


    let stream_id =
        streamAdd.value;


    let semester_id =
        semesterAdd.value;


    /*
    Reset Section
    */

    sectionAdd.innerHTML =
        '<option value="">-- Select Section --</option>';


    /*
    Section requires:

    Course
    +
    Stream
    +
    Semester
    */

    if (
        !course_id ||
        !stream_id ||
        !semester_id
    ) {

        return;

    }


    /*
    =======================================================
    COURSE + STREAM + SEMESTER → SECTION
    =======================================================
    */

    fetch(
        "Student_Module/get_section.php",
        {

            method: "POST",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body:
                "course_id=" + course_id +
                "&stream_id=" + stream_id +
                "&semester_id=" + semester_id

        }
    )

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        sectionAdd.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Section Error:",
            error
        );

    });

}


/*
===========================================================
STREAM CHANGE - ADD STUDENT
===========================================================
*/

streamAdd.addEventListener(
    "change",
    loadAddSections
);


/*
===========================================================
SEMESTER CHANGE - ADD STUDENT
===========================================================
*/

semesterAdd.addEventListener(
    "change",
    loadAddSections
);


/*
===========================================================
EDIT STUDENT
===========================================================
*/


<?php if ($editData) { ?>


/*
===========================================================
GET EDIT ELEMENTS
===========================================================
*/

const courseEdit =
    document.getElementById("course_edit");


const streamEdit =
    document.getElementById("stream_edit");


const semesterEdit =
    document.getElementById("sem_edit");


const sectionEdit =
    document.getElementById("section_edit");


/*
===========================================================
COURSE CHANGE - EDIT STUDENT
===========================================================
*/

courseEdit.addEventListener(
    "change",
    function () {


        let course_id =
            this.value;


        /*
        Reset Stream
        */

        streamEdit.innerHTML =
            '<option value="">-- Select Stream --</option>';


        /*
        Reset Semester
        */

        semesterEdit.innerHTML =
            '<option value="">-- Select Semester --</option>';


        /*
        Reset Section
        */

        sectionEdit.innerHTML =
            '<option value="">-- Select Section --</option>';


        /*
        If Course is empty
        */

        if (!course_id) {

            return;

        }


        /*
        ===================================================
        COURSE → STREAM
        ===================================================
        */

        fetch(
            "Student_Module/get_stream.php",
            {

                method: "POST",

                headers: {

                    "Content-Type":
                        "application/x-www-form-urlencoded"

                },

                body:
                    "course_id=" + course_id

            }
        )

        .then(function (response) {

            return response.text();

        })

        .then(function (data) {


            /*
            Put Streams into dropdown
            */

            streamEdit.innerHTML = data;


            /*
            Select existing Stream
            */

            streamEdit.value =
                "<?= $editData['stream_id']; ?>";


            /*
            Trigger Stream change

            This will load Section later.
            */

            streamEdit.dispatchEvent(
                new Event("change")
            );

        })

        .catch(function (error) {

            console.error(
                "Edit Stream Error:",
                error
            );

        });


        /*
        ===================================================
        COURSE → SEMESTER
        ===================================================
        */

        fetch(
            "Student_Module/get_semester.php",
            {

                method: "POST",

                headers: {

                    "Content-Type":
                        "application/x-www-form-urlencoded"

                },

                body:
                    "course_id=" + course_id

            }
        )

        .then(function (response) {

            return response.text();

        })

        .then(function (data) {


            /*
            Put Semesters into dropdown
            */

            semesterEdit.innerHTML = data;


            /*
            Select existing Semester
            */

            semesterEdit.value =
                "<?= $editData['semester_id']; ?>";


            /*
            Load Section
            */

            loadEditSections();

        })

        .catch(function (error) {

            console.error(
                "Edit Semester Error:",
                error
            );

        });

    }
);


/*
===========================================================
LOAD EDIT SECTION
===========================================================
*/

function loadEditSections() {


    let course_id =
        courseEdit.value;


    let stream_id =
        streamEdit.value;


    let semester_id =
        semesterEdit.value;


    /*
    Reset Section
    */

    sectionEdit.innerHTML =
        '<option value="">-- Select Section --</option>';


    /*
    Section requires:

    Course
    +
    Stream
    +
    Semester
    */

    if (
        !course_id ||
        !stream_id ||
        !semester_id
    ) {

        return;

    }


    /*
    =======================================================
    COURSE + STREAM + SEMESTER → SECTION
    =======================================================
    */

    fetch(
        "Student_Module/get_section.php",
        {

            method: "POST",

            headers: {

                "Content-Type":
                    "application/x-www-form-urlencoded"

            },

            body:
                "course_id=" + course_id +
                "&stream_id=" + stream_id +
                "&semester_id=" + semester_id

        }
    )

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {


        /*
        Put Sections into dropdown
        */

        sectionEdit.innerHTML = data;


        /*
        Select existing Section
        */

        sectionEdit.value =
            "<?= $editData['section_id']; ?>";

    })

    .catch(function (error) {

        console.error(
            "Edit Section Error:",
            error
        );

    });

}


/*
===========================================================
STREAM CHANGE - EDIT STUDENT
===========================================================
*/

streamEdit.addEventListener(
    "change",
    function () {

        loadEditSections();

    }
);


/*
===========================================================
SEMESTER CHANGE - EDIT STUDENT
===========================================================
*/

semesterEdit.addEventListener(
    "change",
    function () {

        loadEditSections();

    }
);





<?php } ?>


/*
===========================================================
OPEN EDIT MODAL
===========================================================
*/

<?php if(isset($_GET['edit'])){ ?>

window.addEventListener(
    "load",
    function () {

        let editModal =
            new bootstrap.Modal(
                document.getElementById(
                    "editStudentModal"
                )
            );


        editModal.show();



        courseEdit.dispatchEvent(
            new Event("change")
        );

    }
);

<?php }?>

</script>