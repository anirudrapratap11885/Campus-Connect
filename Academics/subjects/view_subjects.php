
<?php

include "database_conn.php";

/* subject for edit */

$editData = null;

if(isset($_GET['edit'])){

    $subject_id = $_GET['edit'];

    $stmtEdit = $conn->prepare("
        SELECT *
        FROM subjects
        WHERE subject_id = ?
    ");

    $stmtEdit->execute([$subject_id]);

    $editData = $stmtEdit->fetch(PDO::FETCH_ASSOC);

}


/* for updating the subjects */

if(isset($_POST['update_subject'])){

    $subject_id   = $_POST['subject_id'];
    $c1_id         = $_POST['course_id'];
    $stream_id    = $_POST['stream_id'];
    $semester_id  = $_POST['semester_id'];
    $subject_code = trim($_POST['subject_code']);
    $subject_name = trim($_POST['subject_name']);
    $status       = $_POST['status'];

    // Validation
    if(
        empty($c1_id) ||
        empty($stream_id) ||
        empty($semester_id) ||
        empty($subject_code) ||
        empty($subject_name) ||
        empty($status)
    ){

        echo "<script>alert('All fields are required.');</script>";

    }
    else{

        // Duplicate Check (excluding current subject)
        $stmtCheck = $conn->prepare("
            SELECT subject_id
            FROM subjects
            WHERE course_id = ?
              AND stream_id = ?
              AND (
                    subject_code = ?
                 OR subject_name = ?
              )
              AND subject_id <> ?
        ");

        $stmtCheck->execute([
            $c1_id,
            $stream_id,
            $subject_code,
            $subject_name,
            $subject_id
        ]);

        if($stmtCheck->rowCount() > 0){

            echo "<script>
                alert('Subject Code or Subject Name already exists for this course and stream.');
                window.location.href='dashboard.php?page=view_subjects';
            </script>";

            exit();

        }
        else{

            $stmt = $conn->prepare("
                UPDATE subjects
                SET
                    course_id = ?,
                    stream_id = ?,
                    semester_id = ?,
                    subject_code = ?,
                    subject_name = ?,
                    status = ?
                WHERE subject_id = ?
            ");

            if($stmt->execute([
                $c1_id,
                $stream_id,
                $semester_id,
                $subject_code,
                $subject_name,
                $status,
                $subject_id
            ])){

                echo "<script>
                    alert('Subject Updated Successfully');
                    window.location.href='dashboard.php?page=view_subjects';
                </script>";

                exit();

            }

        }

    }

}

        
               
  

/* course for adding subject*/

$course_stmt=$conn->prepare('select * from courses');
$course_stmt->execute();



/* streams for adding subjects */

$streamStmt = $conn->prepare("
    SELECT stream_id, stream_name
    FROM streams
    ORDER BY stream_name
");

$streamStmt->execute();

/* semwesters for adding subjects */

$semesterStmt = $conn->prepare("
    SELECT semester_id, semester_name
    FROM semesters
    ORDER BY semester_id
");

$semesterStmt->execute();


/* Adding subject */

if(isset($_POST['add_subject'])){
    $c_id=$_POST['course_id'];

    $stream_id = $_POST['stream_id'];
    $semester_id = $_POST['semester_id'];
    $subject_code = trim($_POST['subject_code']);
    $subject_name = trim($_POST['subject_name']);
    $st=$_POST['status'];

    if(empty($c_id)||empty($stream_id)||empty($semester_id)||empty($subject_code)||empty($subject_name)||empty($st)){
        echo "<script>alert('all fields are required');</script>";
    }
    else{
        $stmtCheck = $conn->prepare("
        SELECT subject_id
        FROM subjects
        WHERE course_id = ?
        AND stream_id = ?
        AND (
            subject_code = ?
           OR subject_name = ?
          )");

$stmtCheck->execute([
    $c_id,
    $stream_id,
    $subject_code,
    $subject_name
]);
        if($stmtCheck->rowCount()>0){
            echo "<script>
    alert('Subject already exists for this stream and semester.');
    window.location.href='dashboard.php?page=view_subjects';
</script>";
exit();
        }
        else{
            $stmt = $conn->prepare("
        INSERT INTO subjects
        (   
            course_id,
            stream_id,
            semester_id,
            subject_code,
            subject_name,
            status
        )
        VALUES
        (
            ?, ?, ?, ?,?,?
        )
    ");

    if($stmt->execute([
        $c_id,
        $stream_id,
        $semester_id,
        $subject_code,
        $subject_name,
        $st
    ])){

        echo "<script>
            alert('Subject Added Successfully');
            window.location.href='dashboard.php?page=view_subjects';
        </script>";

        exit();
    }
        }

    }

}

/* Details for view table */

$stmt = $conn->prepare("

SELECT

sub.subject_id,
sub.subject_code,
sub.subject_name,
sub.status,
sub.created_at,

cs.course_name,

st.stream_name,

sem.semester_name

FROM subjects sub

INNER JOIN streams st
ON sub.stream_id = st.stream_id

INNER JOIN courses cs
ON st.course_id = cs.course_id

INNER JOIN semesters sem
ON sub.semester_id = sem.semester_id

ORDER BY sub.subject_id");

$stmt->execute();


?>

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold text-primary">

                    <i class="bi bi-diagram-3-fill"></i>

                    Subjects Management

                </h2>

                <p class="text-muted mb-0">

                    Manage Subjects for course on the basis of streams and semesters.

                </p>

            </div>

            <button

                class="btn btn-primary"

                data-bs-toggle="modal"

                data-bs-target="#addSubjectModal">

                <i class="bi bi-plus-circle-fill"></i>

                Add Subject

            </button>

        </div>

        

<?php

if($stmt->rowCount()>0){

?>

<div class="table-responsive">

<table
id="subjectTable"
class="table table-hover align-middle">

<thead class="table-primary">

<tr>

<th width="80">S.No</th>

<th>COURSE_NAME</th>

<th>STREAM</th>

<th>SEMESTER</th>

<th>SUBJECT CODE</th>

<th width="180">SUBJECT NAME</th>

<th>STATUS</th>

<th>CREATED AT</th>

<th width="150" class="text-center">

ACTION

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


    <td>

        <?= htmlspecialchars($row['subject_code']); ?>

    </td>

    
    <td>
 
       <?= htmlspecialchars($row['subject_name']); ?>

    </td>

    <td>
         
              <?php if($row['status']=="Active"){ ?>

                                  <a
                                     href="Academics/subjects/toggle3_status.php?id=<?= $row['subject_id']; ?>"
                                     class="badge bg-success text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                     Active
                                  </a>
                        <?php }else{ ?>
                                  <a
                                  href="Academics/subjects/toggle3_status.php?id=<?= $row['subject_id']; ?>"
                                  class="badge bg-danger text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                  Inactive
                                 </a>
                                 
                <?php } ?>


    </td>

    <td>

        <?= date("d M Y",strtotime($row['created_at'])); ?>

    </td>

    <td class="text-center">

        <a
        href="dashboard.php?page=view_subjects&edit=<?= $row['subject_id']; ?>"
        class="btn btn-warning btn-sm me-1">

            <i class="bi bi-pencil-fill"></i>

        </a>

        <a
        href="Academics/subjects/delete_subject.php?id=<?= $row['subject_id']; ?>"
        class="btn btn-danger btn-sm"
        onclick="return confirm('Delete this subject?')">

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

        No Subject Found

    </h4>

    <p class="text-muted">

        Add your first subject to get started.

    </p>

</div>

<?php } ?>

</div>

</div>

<div class="modal fade" id="addSubjectModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle-fill"></i>

                    Add Subject

                </h5>

                <button
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">


                     <div class="mb-3">

                        <label class="form-label">

                            Course

                        </label>

                        <select
                            name="course_id"
                            id="course"
                            class="form-select"
                            required
                            >

                            <option value="">

                                -- Select Course --

                            </option>

                            <?php
                            while($course=$course_stmt->fetch(PDO::FETCH_ASSOC)){
                            ?>

                            <option value="<?= $course['course_id']; ?>">

                                <?= htmlspecialchars($course['course_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Stream -->

                    <div class="mb-3">

                        <label class="form-label">

                            Stream

                        </label>

                        <select
                            name="stream_id"
                            class="form-select"
                            id='stream'
                            required>

                            <option value="">

                                -- Select Stream --

                            </option>

                            <?php
                            while($stream=$streamStmt->fetch(PDO::FETCH_ASSOC)){
                            ?>

                            <option value="<?= $stream['stream_id']; ?>">

                                <?= htmlspecialchars($stream['stream_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Semester -->

                    <div class="mb-3">

                        <label class="form-label">

                            Semester

                        </label>

                        <select
                            id="sem"
                            name="semester_id"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Semester --

                            </option>

                            <?php
                            while($semester=$semesterStmt->fetch(PDO::FETCH_ASSOC)){
                            ?>

                            <option value="<?= $semester['semester_id']; ?>">

                                <?= htmlspecialchars($semester['semester_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Subject Code -->

                    <div class="mb-3">

                        <label class="form-label">

                            Subject Code

                        </label>

                        <input
                            type="text"
                            name="subject_code"
                            class="form-control"
                            placeholder="Enter Subject Code"
                            required>

                    </div>

                    <!-- Subject Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            Subject Name

                        </label>

                        <input
                            type="text"
                            name="subject_name"
                            class="form-control"
                            placeholder="Enter Subject Name"
                            required>

                    </div>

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

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        name="add_subject"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle-fill"></i>

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- subject modal for updation -->

<div class="modal fade" id="editSubjectModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-warning">

                <h5 class="modal-title">

                    <i class="bi bi-pencil-fill"></i>

                    Edit Subject

                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="subject_id"
                        value="<?= $editData['subject_id'] ?? ''; ?>">


                    <div class="mb-3">

                        <label class="form-label">

                            Course

                        </label>

                        <select
                            name="course_id"
                            id="course"
                            class="form-select"
                            required>

                            <?php

                            $courseEdit = $conn->query("
                                SELECT *
                                FROM courses
                                ORDER BY course_name
                            ");

                            while($course= $courseEdit->fetch(PDO::FETCH_ASSOC)){

                            ?>

                            <option
                            value="<?= $course['course_id']; ?>"

                            <?= (isset($editData) && $editData['course_id']==$course['course_id']) ? "selected" : ""; ?>>

                                <?= htmlspecialchars($course['course_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Stream -->

                    <div class="mb-3">

                        <label class="form-label">

                            Stream

                        </label>

                        <select
                            name="stream_id"
                            id="stream"
                            class="form-select"
                            required>

                            <?php

                            $streamEdit = $conn->query("
                                SELECT *
                                FROM streams
                                ORDER BY stream_name
                            ");

                            while($stream = $streamEdit->fetch(PDO::FETCH_ASSOC)){

                            ?>

                            <option
                            value="<?= $stream['stream_id']; ?>"

                            <?= (isset($editData) && $editData['stream_id']==$stream['stream_id']) ? "selected" : ""; ?>>

                                <?= htmlspecialchars($stream['stream_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Semester -->

                    <div class="mb-3">

                        <label class="form-label">

                            Semester

                        </label>

                        <select
                            id="sem"
                            name="semester_id"
                            class="form-select"
                            required>

                            <?php

                            $semesterEdit = $conn->query("
                                SELECT *
                                FROM semesters
                                ORDER BY semester_id
                            ");

                            while($semester = $semesterEdit->fetch(PDO::FETCH_ASSOC)){

                            ?>

                            <option
                            value="<?= $semester['semester_id']; ?>"

                            <?= (isset($editData) && $editData['semester_id']==$semester['semester_id']) ? "selected" : ""; ?>>

                                <?= htmlspecialchars($semester['semester_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Subject Code -->

                    <div class="mb-3">

                        <label class="form-label">

                            Subject Code

                        </label>

                        <input
                            type="text"
                            name="subject_code"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['subject_code'] ?? ''); ?>"
                            required>

                    </div>

                    <!-- Subject Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            Subject Name

                        </label>

                        <input
                            type="text"
                            name="subject_name"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['subject_name'] ?? ''); ?>"
                            required>

                    </div>



                    <!-- Status -->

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

                                         <?= (isset($editData) && $editData['status']=="Active") ? "checked" : ""; ?>>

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

                                         <?= (isset($editData) && $editData['status']=="Inactive") ? "checked" : ""; ?>>

                                     <label
                                         class="form-check-label"
                                         for="edit_inactive">

                                         Inactive

                                     </label>

                                 </div>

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
                        name="update_subject"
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
        document.getElementById("editSubjectModal")
    );

    modal.show();
    edit_course.dispatchEvent(new Event('change'));

}

</script>

<?php } ?>

<script>

const course = document.getElementById("course");
const stream = document.getElementById("stream");

const edit_course=document.querySelector("#editSubjectModal #course");
const edit_stream=document.querySelector("#editSubjectModal #stream");

const semester=document.getElementById("sem");
const edit_sem=document.querySelector("#editSubjectModal #sem");

course.addEventListener("change", function () {

    let course_id = this.value;

    fetch("Academics/subjects/get_semester.php",{
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:"course_id="+course_id

    })
    .then(function(response){
        return response.text();
    })
    .then(function(data){
        semester.innerHTML=data;
    });


    fetch("Academics/subjects/get_stream.php", {

        method: "POST",

        headers: {

            "Content-Type": "application/x-www-form-urlencoded"

        },

        body: "course_id=" + course_id

    })

    .then(response => response.text())

    .then(data => {

        stream.innerHTML = data;

    });

});


if(edit_course){
 edit_course.addEventListener('change',function(){
    let course_id=this.value;

    fetch("Academics/subjects/get_semester.php",{
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:"course_id="+course_id

    })
    .then(function(response){
        return response.text();
    })
    .then(function(data){
        edit_sem.innerHTML=data;
    });






    fetch('Academics/subjects/get_stream.php',{
        method:"POST",
        headers:{
                 "Content-Type": "application/x-www-form-urlencoded"

        },
        body: "course_id="+course_id
    })
    .then(function(response){
        return response.text();
    })
    .then(function(data){
        edit_stream.innerHTML=data;
    });
   
});
}
</script>