<?php
include "database_conn.php";

/*=====================================================
        ADD STREAM
=====================================================*/

if(isset($_POST['add_stream'])){

    $course_id  = $_POST['course_id'];
    $stream_name = trim($_POST['stream_name']);
    $st=$_POST['status'];

    if(!empty($course_id) && !empty($stream_name)){

        $stmt = $conn->prepare("
            INSERT INTO streams(course_id, stream_name,status)
            VALUES(?,?,?)
        ");

        if($stmt->execute([$course_id,$stream_name,$st])){

            echo "<script>alert('Stream Added Successfully');</script>";

            echo "<script>
                    window.location.href='dashboard.php?page=view_streams';
                  </script>";

            exit();
        }

    }

}

/*=====================================================
        UPDATE STREAM
=====================================================*/

if(isset($_POST['update'])){

    $stream_id   = $_POST['stream_id'];
    $course_id   = $_POST['course_id'];
    $stream_name = trim($_POST['stream_name']);
    $st=$_POST['status'];

    $stmt=$conn->prepare("
        UPDATE streams
        SET
            course_id=?,
            stream_name=?,
            status=?
        WHERE stream_id=?
    ");

    if($stmt->execute([
        $course_id,
        $stream_name,
        $st,
        $stream_id
    ])){

        echo "<script>alert('Stream Updated Successfully');</script>";

        echo "<script>
                window.location.href='dashboard.php?page=view_streams';
              </script>";

        exit();

    }

}

/*=====================================================
        FETCH STREAM FOR EDIT
=====================================================*/

$editData=null;

if(isset($_GET['edit'])){

    $stream_id=$_GET['edit'];

    $stmtEdit=$conn->prepare("
        SELECT *
        FROM streams
        WHERE stream_id=?
    ");

    $stmtEdit->execute([$stream_id]);

    $editData=$stmtEdit->fetch(PDO::FETCH_ASSOC);

}

/*=====================================================
        FETCH COURSES
=====================================================*/

$stmtCourse=$conn->prepare("
    SELECT *
    FROM courses
    ORDER BY course_name
");

$stmtCourse->execute();

/*=====================================================
        FETCH STREAM LIST
=====================================================*/

$stmt=$conn->prepare("
SELECT

st.stream_id,
st.stream_name,
st.status,
st.created_at,
cs.course_id,
cs.course_name

FROM streams st

INNER JOIN courses cs

ON st.course_id=cs.course_id

ORDER BY st.stream_id 
");

$stmt->execute();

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

                    Stream Management

                </h2>

                <p class="text-muted mb-0">

                    Manage streams for every course.

                </p>

            </div>

            <button

                class="btn btn-primary"

                data-bs-toggle="modal"

                data-bs-target="#addStreamModal">

                <i class="bi bi-plus-circle-fill"></i>

                Add Stream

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

<th width="80">S.No</th>

<th>Course</th>

<th>Stream</th>
<th>Status</th>

<th width="180">Created At</th>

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

                     <?php if($row['status']=="Active"){ ?>

                                  <a
                                     href="Academics/streams/toggle1_status.php?id=<?= $row['stream_id']; ?>"
                                     class="badge bg-success text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                     Active
                                  </a>
                        <?php }else{ ?>
                                  <a
                                  href="Academics/streams/toggle1_status.php?id=<?= $row['stream_id']; ?>"
                                  class="badge bg-danger text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                  Inactive
                                 </a>
                                 
                    <?php } ?>
     

    <td>

        <?= date("d M Y",strtotime($row['created_at'])); ?>

    </td>

    <td class="text-center">

        <a
        href="dashboard.php?page=view_streams&edit=<?= $row['stream_id']; ?>"
        class="btn btn-warning btn-sm me-1">

            <i class="bi bi-pencil-fill"></i>

        </a>

        <a
        href="Academics/streams/delete_stream.php?id=<?= $row['stream_id']; ?>"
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

        No Streams Found

    </h4>

    <p class="text-muted">

        Add your first stream to get started.

    </p>

</div>

<?php } ?>

</div>

</div>

<!-- ==========================================
            ADD STREAM MODAL
=========================================== -->

<div class="modal fade" id="addStreamModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle-fill"></i>

                    Add Stream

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
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Course --

                            </option>

                            <?php

                            $stmtCourse->execute();

                            while($course=$stmtCourse->fetch(PDO::FETCH_ASSOC)){

                            ?>

                            <option value="<?= $course['course_id']; ?>">

                                <?= htmlspecialchars($course['course_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Stream Name

                        </label>

                        <input
                            type="text"
                            name="stream_name"
                            class="form-control"
                            placeholder="Enter Stream Name"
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
                        name="add_stream"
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
            EDIT STREAM MODAL
=========================================== -->

<div class="modal fade" id="editStreamModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-warning">

                <h5 class="modal-title">

                    <i class="bi bi-pencil-fill"></i>

                    Edit Stream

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
                        name="stream_id"
                        value="<?= $editData['stream_id'] ?? ''; ?>">

                    <div class="mb-3">

                        <label class="form-label">

                            Course

                        </label>

                        <select
                            name="course_id"
                            class="form-select"
                            required>

                            <?php

                            $stmtCourse->execute();

                            while($course=$stmtCourse->fetch(PDO::FETCH_ASSOC)){

                            ?>

                            <option
                            value="<?= $course['course_id']; ?>"

                            <?= (isset($editData) && $editData['course_id']==$course['course_id']) ? "selected" : ""; ?>>

                                <?= htmlspecialchars($course['course_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Stream Name

                        </label>

                        <input
                            type="text"
                            name="stream_name"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['stream_name'] ?? ''); ?>"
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
                        name="update"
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

window.onload=function(){

    var modal=new bootstrap.Modal(

        document.getElementById("editStreamModal")

    );

    modal.show();

}

</script>

<?php } ?>

