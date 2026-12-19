<?php

include "database_conn.php";


/* =====================================================
   ADD ALLOCATION
===================================================== */

if(isset($_POST['add_allocation'])){

    $course_id   = $_POST['course_id'];
    $stream_id   = $_POST['stream_id'];
    $semester_id = $_POST['semester_id'];
    $section_id  = $_POST['section_id'];
    $subject_id  = $_POST['subject_id'];
    $user_id= $_POST['user_id'];
    $session_id=$_POST['session_id'];


    if(
        empty($course_id) ||
        empty($stream_id) ||
        empty($semester_id) ||
        empty($section_id) ||
        empty($subject_id) ||
        empty($user_id)||
        empty($session_id)
    ){

        echo "<script>
                alert('All fields are required.');
              </script>";

    }
    else{

        $stmtCheck = $conn->prepare("
            SELECT allocation_id
            FROM subject_allocation
            WHERE course_id = ?
            AND stream_id = ?
            AND semester_id = ?
            AND section_id = ?
            AND subject_id = ?

        ");

        $stmtCheck->execute([
            $course_id,
            $stream_id,
            $semester_id,
            $section_id,
            $subject_id,
     
        ]);


        if($stmtCheck->rowCount() > 0){

            echo "<script>
                    alert('This subject is already allocated.');
                  </script>";

        }
        else{

            $stmt = $conn->prepare("
                INSERT INTO subject_allocation
                (
                    course_id,
                    stream_id,
                    semester_id,
                    section_id,
                    subject_id,
                    user_id,
                    session_id
                )
                VALUES (?, ?, ?, ?, ?, ?,?)
            ");


            if($stmt->execute([
                $course_id,
                $stream_id,
                $semester_id,
                $section_id,
                $subject_id,
                $user_id,
                $session_id
            ])){

                echo "<script>

                    alert('Faculty Allocated Successfully');

                    window.location.href =
                    'dashboard.php?page=subject_allocation';

                </script>";

                exit();

            }

        }

    }

}


/* =====================================================
   COURSES
===================================================== */

$course_stmt = $conn->query("
    SELECT course_id, course_name
    FROM courses
    ORDER BY course_name
");


/* =====================================================
   SESSIONS
===================================================== */
$session_data=$conn->prepare('select * from sessions');




/* =====================================================
   ALLOCATION TABLE
===================================================== */

$stmt = $conn->prepare("

    SELECT

        sa.allocation_id,

        c.course_name,

        st.stream_name,

        sem.semester_name,

        sec.section_name,

        sub.subject_name,

        u.full_name,

        se.session_name

    FROM subject_allocation sa
    inner join sessions se
    on sa.session_id=se.session_id
    INNER JOIN courses c
        ON sa.course_id = c.course_id

    INNER JOIN streams st
        ON sa.stream_id = st.stream_id

    INNER JOIN semesters sem
        ON sa.semester_id = sem.semester_id

    INNER JOIN sections sec
        ON sa.section_id = sec.section_id

    INNER JOIN subjects sub
        ON sa.subject_id = sub.subject_id

    INNER JOIN users u
        ON sa.user_id = u.user_id

    ORDER BY sa.allocation_id DESC

");

$stmt->execute();

?>


<!-- =====================================================
     PAGE
===================================================== -->

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">


        <!-- HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold text-primary">

                    <i class="bi bi-person-workspace"></i>

                    Subject Allocation

                </h2>

                <p class="text-muted mb-0">

                    Allocate faculty to subjects.

                </p>

            </div>


            <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addAllocationModal">

                <i class="bi bi-plus-circle-fill"></i>

                Allocate Faculty

            </button>

        </div>


        <!-- =================================================
             TABLE
        ================================================== -->

        <div class="table-responsive">

            <table
                id="allocationTable"
                class="table table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th>S.No</th>

                        <th>Course</th>

                        <th>Stream</th>

                        <th>Semester</th>

                        <th>Section</th>

                        <th>Subject</th>

                        <th>Faculty</th>

                        <th>Session</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    $sno = 1;

                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

                    ?>

                    <tr>

                        <td>
                            <?= $sno; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['course_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['stream_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['semester_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['section_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['subject_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['full_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['session_name']); ?>
                        </td>

                        <td>

                            <a
                                href="dashboard.php?page=subject_allocation&edit=<?= $row['allocation_id']; ?>"
                                class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-fill"></i>

                            </a>


                            <a
                                href="Academics/Subject_alloc/delete_allocation.php?id=<?= $row['allocation_id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this allocation?')">

                                <i class="bi bi-trash-fill"></i>

                            </a>

                        </td>

                    </tr>

                    <?php

                    $sno++;

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- =====================================================
     ADD ALLOCATION MODAL
===================================================== -->

<div
    class="modal fade"
    id="addAllocationModal"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <!-- HEADER -->

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-person-workspace"></i>

                    Allocate Faculty

                </h5>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <!-- FORM -->

            <form method="POST">

                <div class="modal-body">


                    <!-- COURSE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Course
                        </label>

                        <select
                            name="course_id"
                            id="course"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Course --
                            </option>

                            <?php

                            while(
                                $course = $course_stmt->fetch(PDO::FETCH_ASSOC)
                            ){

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
                            id="stream"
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
                            id="sem"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Semester --
                            </option>

                        </select>

                    </div>
                    
                    <!-- SESSIONS -->


                    <div class="mb-3">

                        <label class="form-label">
                            Session
                        </label>

                        <select
                            name="session_id"
                            id="session"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Session --
                            </option>

                            <?php
                               $session_data->execute();
                            while(
                                $result_session=$session_data->fetch(PDO::FETCH_ASSOC)
                            ){

                            ?>

                            <option
                                value="<?= $result_session['session_id']; ?>">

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
                            id="section"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Section --
                            </option>

                        </select>

                    </div>


                    <!-- SUBJECT -->

                    <div class="mb-3">

                        <label class="form-label">
                            Subject
                        </label>

                        <select
                            name="subject_id"
                            id="subject"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Subject --
                            </option>

                        </select>

                    </div>


                    <!-- FACULTY -->

                    <div class="mb-3">

                        <label class="form-label">
                            Faculty
                        </label>

                        <select
                            name="user_id"
                            id="faculty"
                            class="form-select"
                            required>

                            <option value="">
                                -- Select Faculty --
                            </option>

                        </select>

                    </div>

                </div>


                <!-- FOOTER -->

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        name="add_allocation"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle-fill"></i>

                        Allocate

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- =====================================================
     ONE JAVASCRIPT
===================================================== -->

<script>


const course   = document.getElementById("course");

const stream   = document.getElementById("stream");

const semester = document.getElementById("sem");

const section  = document.getElementById("section");

const subject  = document.getElementById("subject");

const faculty  = document.getElementById("faculty");


/* =====================================================
   COURSE CHANGE
===================================================== */

course.addEventListener("change", function(){

    let course_id = this.value;


    stream.innerHTML =
        '<option value="">-- Select Stream --</option>';

    semester.innerHTML =
        '<option value="">-- Select Semester --</option>';

    section.innerHTML =
        '<option value="">-- Select Section --</option>';

    subject.innerHTML =
        '<option value="">-- Select Subject --</option>';

    faculty.innerHTML =
        '<option value="">-- Select Faculty --</option>';


    if(course_id == ""){

        return;

    }


    /* STREAM */

    fetch(
        "Academics/Subject_alloc/get_stream.php",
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

    .then(function(response){

        return response.text();

    })

    .then(function(data){

        stream.innerHTML = data;

    });


    /* SEMESTER */

    fetch(
        "Academics/Subject_alloc/get_semester.php",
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

    .then(function(response){

        return response.text();

    })

    .then(function(data){

        semester.innerHTML = data;

    });

});


/* =====================================================
   STREAM CHANGE
===================================================== */

stream.addEventListener("change", function(){

    section.innerHTML =
        '<option value="">-- Select Section --</option>';

    subject.innerHTML =
        '<option value="">-- Select Subject --</option>';

    faculty.innerHTML =
        '<option value="">-- Select Faculty --</option>';

});


/* =====================================================
   SEMESTER CHANGE
===================================================== */

semester.addEventListener("change", function(){

    let course_id = course.value;
    let stream_id = stream.value;
    let semester_id = this.value;


    // Reset dependent fields

    section.innerHTML =
        '<option value="">-- Select Section --</option>';

    subject.innerHTML =
        '<option value="">-- Select Subject --</option>';

    faculty.innerHTML =
        '<option value="">-- Select Faculty --</option>';


    // Check required values

    if(
        course_id == "" ||
        stream_id == "" ||
        semester_id == ""
    ){

        return;

    }


    /* =========================================
       SECTION
    ========================================= */

    fetch(
        "Academics/Subject_alloc/get_sections.php",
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

    .then(function(response){

        return response.text();

    })

    .then(function(data){

        console.log("Section response:", data);

        section.innerHTML = data;

    });


    /* =========================================
       SUBJECT
    ========================================= */

    fetch(
        "Academics/Subject_alloc/get_subject.php",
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

    .then(function(response){

        return response.text();

    })

    .then(function(data){

        subject.innerHTML = data;

    });

});

function loadFaculty(){

    let course_id = course.value;
    let stream_id = stream.value;
    let semester_id = semester.value;
    let section_id = section.value;
    let subject_id = subject.value;


    // Reset Faculty

    faculty.innerHTML =
        '<option value="">-- Select Faculty --</option>';


    // Check all required values

    if(
        course_id == "" ||
        stream_id == "" ||
        semester_id == "" ||
        section_id == "" ||
        subject_id == ""
    ){

        return;

    }


    /* =========================================
       LOAD FACULTY
    ========================================= */

    fetch(
        "Academics/Subject_alloc/get_faculty.php",
        {

            method: "POST",

            headers: {

                "Content-Type":
                "application/x-www-form-urlencoded"

            },

            body:
                "course_id=" + course_id +
                "&stream_id=" + stream_id +
                "&semester_id=" + semester_id +
                "&section_id=" + section_id +
                "&subject_id=" + subject_id

        }
    )

    .then(function(response){

        return response.text();

    })

    .then(function(data){

        console.log("Faculty response:", data);

        faculty.innerHTML = data;

    })

    .catch(function(error){

        console.error(
            "Faculty loading error:",
            error
        );

    });

}

section.addEventListener("change", function(){

    loadFaculty();

});

subject.addEventListener("change", function(){

    loadFaculty();

});




window.onload=function(){

    var modal=new bootstrap.Modal(

        document.getElementById("editStreamModal")

    );

    modal.show();

}


</script>