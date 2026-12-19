<?php
include "database_conn.php";

/*=====================================================
        ADD STREAM
=====================================================*/

if(isset($_POST['add_section'])){

    $co_id=$_POST['course_id'];
    $st_id=$_POST['stream_id'];
    $sem_id=$_POST['semester_id'];
    $section_name = trim($_POST['section_name']);
    $st=$_POST['status'];

    if(!empty($section_name)){

        $stmt = $conn->prepare("
            INSERT INTO sections(course_id,stream_id,semester_id,section_name,status)
            VALUES(?,?,?,?,?)
        ");

        if($stmt->execute([$co_id,$st_id,$sem_id,$section_name,$st])){

            echo "<script>alert('Section Added Successfully');</script>";

            echo "<script>
                    window.location.href='dashboard.php?page=view_sections';
                  </script>";

            exit();
        }

    }

}

/*=====================================================
        UPDATE SECTIONS
=====================================================*/

if(isset($_POST['update_section'])){
    
    $section_id   = $_POST['section_id'];
    $co_id=$_POST['course_id'];
    $st_id=$_POST['stream_id'];
    $sem_id=$_POST['semester_id'];
    $section_name = trim($_POST['section_name']);
    $st=$_POST['status'];

    $stmt = $conn->prepare("
        UPDATE sections
        SET
         course_id=?,
         stream_id=?,
         semester_id=?,
         section_name = ?,
         status=?
        WHERE section_id = ?
    ");

    if($stmt->execute([$co_id,$st_id,$sem_id,$section_name,$st,$section_id])){

       echo "<script>
                window.location.href='dashboard.php?page=view_sections';
              </script>";

        exit();

    }

}
/*=====================================================
        FETCH Data FOR EDIT
=====================================================*/

$editData=null;

if(isset($_GET['edit'])){

    $section_id=$_GET['edit'];

    $stmtEdit=$conn->prepare("
        SELECT *
        FROM sections
        WHERE section_id=?
    ");

    $stmtEdit->execute([$section_id]);

    $editData=$stmtEdit->fetch(PDO::FETCH_ASSOC);

}
/*=====================================================
        FETCH SECTION LIST
=====================================================*/

$stmt = $conn->query("
    SELECT
        s.section_id,
        c.course_name,
        st.stream_name,
        sem.semester_name,
        s.section_name,
        s.status,
        s.created_at

    FROM sections s

    INNER JOIN courses c
        ON s.course_id = c.course_id

    INNER JOIN streams st
        ON s.stream_id = st.stream_id

    INNER JOIN semesters sem
        ON s.semester_id = sem.semester_id

    ORDER BY
        c.course_name,
        st.stream_name,
        sem.semester_id,
        s.section_name
");

?>

<!-- ==========================================
            PAGE START
=========================================== -->

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold text-primary">

                    <i class="bi bi-diagram-3-fill"></i>

                    Section Management

                </h2>

                <p class="text-muted mb-0">

                    Manage Sections

                </p>

            </div>

            <button

                class="btn btn-primary"

                data-bs-toggle="modal"

                data-bs-target="#addSectionModal">

                <i class="bi bi-plus-circle-fill"></i>

                Add Section

            </button>

        </div>

        <hr>

<?php

if($stmt->rowCount()>0){

?>

<div class="table-responsive">

<table
id="streamTable"
class="table table-hover align-middle">

<thead class="table-primary">

<tr>

<th >S.No</th>
<th>COURSE NAME</th>
<th>STREAM NAME</th>
<th>SEMESTER NAME</th>
<th>SECTION NAME</th>
<th>STATUS</th>
<th>CREATED AT</th>
<th width="150" class="text-center">

Action

</th>

</tr>

</thead>

<tbody>

<?php

$sno=1;

while($row=$stmt->fetch(PDO::FETCH_ASSOC)){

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

    </td>

    <td>

        <?= htmlspecialchars($row['section_name']); ?>

    </td>
    <td>

                     <?php if($row['status']=="Active"){ ?>

                                  <a
                                     href="Academics/sections/toggle2_status.php?id=<?= $row['section_id']; ?>"
                                     class="badge bg-success text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                     Active
                                  </a>
                        <?php }else{ ?>
                                  <a
                                  href="Academics/sections/toggle2_status.php?id=<?= $row['section_id']; ?>"
                                  class="badge bg-danger text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                  Inactive
                                 </a>
                                 
                    <?php } ?>
     

   </td>

    <td>

        <?= Date('d M Y',strtotime($row['created_at'])); ?>

    </td>

    <td class="text-center">

        <a
        href="dashboard.php?page=view_sections&edit=<?= $row['section_id']; ?>"
        class="btn btn-warning btn-sm me-1">

            <i class="bi bi-pencil-fill"></i>

        </a>

        <a
        href="Academics/sections/delete_section.php?id=<?= $row['section_id']; ?>"
        class="btn btn-danger btn-sm"
        onclick="return confirm('Delete this stream?')">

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

<?php

}else{

?>

<div class="text-center py-5">

    <i class="bi bi-diagram-3 display-1 text-secondary"></i>

    <h4 class="mt-3">

        No Section Found

    </h4>

    <p class="text-muted">

        Add your first section to get started.

    </p>

</div>

<?php } ?>

</div>

</div>



<!-- ==========================================
            ADD SECTION MODAL
=========================================== -->

<div class="modal fade" id="addSectionModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <!-- Header -->

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle-fill"></i>

                    Add Section

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <!-- Form -->

            <form method="POST">

                <div class="modal-body">


                    <!-- =========================
                            COURSE
                    ========================== -->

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

                            $courseStmt = $conn->query("
                                SELECT course_id, course_name
                                FROM courses
                                WHERE status = 'Active'
                                ORDER BY course_name
                            ");

                            while(
                                $course =
                                $courseStmt->fetch(PDO::FETCH_ASSOC)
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


                    <!-- =========================
                            STREAM
                    ========================== -->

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


                    <!-- =========================
                            SEMESTER
                    ========================== -->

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


                    <!-- =========================
                            SECTION
                    ========================== -->

                    <div class="mb-3">

                        <label class="form-label">

                            Section Name

                        </label>

                        <input
                            type="text"
                            name="section_name"
                            class="form-control"
                            placeholder="Enter Section Name"
                            maxlength="50"
                            required>

                    </div>


                    <!-- =========================
                            STATUS
                    ========================== -->

                    <div class="mb-3">

                        <label class="form-label d-block">

                            Status

                        </label>


                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="status"
                                id="active"
                                value="Active"
                                checked>

                            <label
                                class="form-check-label"
                                for="active">

                                Active

                            </label>

                        </div>


                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="status"
                                id="inactive"
                                value="Inactive">

                            <label
                                class="form-check-label"
                                for="inactive">

                                Inactive

                            </label>

                        </div>

                    </div>

                </div>


                <!-- Footer -->

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>


                    <button
                        type="submit"
                        name="add_section"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle-fill"></i>

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ==========================================
            EDIT SECTION MODAL
=========================================== -->
<div class="modal fade" id="editSectionModal">

<div class="modal-dialog modal-dialog-centered">

    <div class="modal-content">

        <div class="modal-header bg-warning">

            <h5 class="modal-title">

                <i class="bi bi-pencil-fill"></i>

                Edit Section

            </h5>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal">
            </button>

        </div>


        <form method="POST">

            <div class="modal-body">

                <!-- Section ID -->

                <input
                    type="hidden"
                    name="section_id"
                    value="<?= $editData['section_id'] ?? ''; ?>">


                <!-- =========================
                        COURSE
                ========================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Course

                    </label>

                    <select
                        name="course_id"
                        id="edit_course"
                        class="form-select"
                        required>

                        <option value="">

                            -- Select Course --

                        </option>

                        <?php

                        $courseEdit = $conn->query("
                            SELECT course_id, course_name
                            FROM courses
                            WHERE status = 'Active'
                            ORDER BY course_name
                        ");

                        while(
                            $course =
                            $courseEdit->fetch(PDO::FETCH_ASSOC)
                        ){

                        ?>

                        <option
                            value="<?= $course['course_id']; ?>"

                            <?= (
                                isset($editData) &&
                                $editData['course_id']
                                == $course['course_id']
                            ) ? "selected" : ""; ?>>

                            <?= htmlspecialchars(
                                $course['course_name']
                            ); ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- =========================
                        STREAM
                ========================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Stream

                    </label>

                    <select
                        name="stream_id"
                        id="edit_stream"
                        class="form-select"
                        required>

                        <option value="">

                            -- Select Stream --

                        </option>

                    </select>

                </div>


                <!-- =========================
                        SEMESTER
                ========================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Semester

                    </label>

                    <select
                        name="semester_id"
                        id="edit_sem"
                        class="form-select"
                        required>

                        <option value="">

                            -- Select Semester --

                        </option>

                    </select>

                </div>


                <!-- =========================
                        SECTION NAME
                ========================== -->

                <div class="mb-3">

                    <label class="form-label">

                        Section Name

                    </label>

                    <input
                        type="text"
                        name="section_name"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $editData['section_name'] ?? ''
                        ); ?>"
                        required>

                </div>


                <!-- =========================
                        STATUS
                ========================== -->

                <div class="mb-3">

                    <label class="form-label d-block">

                        Status

                    </label>


                    <div class="form-check form-check-inline">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="status"
                            id="edit_active"
                            value="Active"

                            <?= (
                                isset($editData) &&
                                $editData['status'] == "Active"
                            ) ? "checked" : ""; ?>>

                        <label
                            class="form-check-label"
                            for="edit_active">

                            Active

                        </label>

                    </div>


                    <div class="form-check form-check-inline">

                        <input
                            class="form-check-input"
                            type="radio"
                            name="status"
                            id="edit_inactive"
                            value="Inactive"

                            <?= (
                                isset($editData) &&
                                $editData['status'] == "Inactive"
                            ) ? "checked" : ""; ?>>

                        <label
                            class="form-check-label"
                            for="edit_inactive">

                            Inactive

                        </label>

                    </div>

                </div>

            </div>


            <!-- Footer -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Cancel

                </button>


                <button
                    type="submit"
                    name="update_section"
                    class="btn btn-warning">

                    <i class="bi bi-pencil-square"></i>

                    Update

                </button>

            </div>

        </form>

    </div>

</div>
</div>

<?php if(isset($_GET['edit'])){ ?>

<script>

window.onload = function(){

    var modal = new bootstrap.Modal(
        document.getElementById("editSectionModal")
    );

    modal.show();
    edit_course.dispatchEvent(new Event('change'));


}

</script>

<?php } ?>



<!-- ==========================================
                AJAX
=========================================== -->

<script>

const course = document.getElementById("course");

const stream = document.getElementById("stream");

const semester = document.getElementById("sem");

const edit_course = document.getElementById("edit_course");
const edit_stream = document.getElementById("edit_stream");
const edit_sem = document.getElementById("edit_sem");




course.addEventListener("change", function () {

    let course_id = this.value;


    /*
    Reset Stream
    */

    stream.innerHTML =
        '<option value="">-- Select Stream --</option>';


    /*
    Reset Semester
    */

    semester.innerHTML =
        '<option value="">-- Select Semester --</option>';


    /*
    ============================================
    COURSE → STREAM
    ============================================
    */

    fetch("Academics/sections/get_section_stream.php", {

        method: "POST",

        headers: {

            "Content-Type":
            "application/x-www-form-urlencoded"

        },

        body: "course_id=" + course_id

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {
        console.log(data);

        stream.innerHTML = data;

    });


    /*
    ============================================
    COURSE → SEMESTER
    ============================================
    */

    fetch("Academics/sections/get_section_semester.php", {

        method: "POST",

        headers: {

            "Content-Type":
            "application/x-www-form-urlencoded"

        },

        body: "course_id=" + course_id

    })

    .then(function (response) {

        return response.text();

    })

    .then(function (data) {

        semester.innerHTML = data;

    });

});




if(edit_course){

    edit_course.addEventListener("change", function(){

        let course_id = this.value;


        // Reset Edit Stream

        edit_stream.innerHTML =
            '<option value="">-- Select Stream --</option>';


        // Reset Edit Semester

        edit_sem.innerHTML =
            '<option value="">-- Select Semester --</option>';


        // ==========================
        // COURSE → SEMESTER
        // ==========================

        fetch("Academics/sections/get_section_semester.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },

            body: "course_id=" + course_id

        })

        .then(function(response){

            return response.text();

        })

        .then(function(data){

            edit_sem.innerHTML = data;

        });


        // ==========================
        // COURSE → STREAM
        // ==========================

        fetch("Academics/sections/get_section_stream.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },

            body: "course_id=" + course_id

        })

        .then(function(response){

            return response.text();

        })

        .then(function(data){

            edit_stream.innerHTML = data;

        });

    });

}


</script>