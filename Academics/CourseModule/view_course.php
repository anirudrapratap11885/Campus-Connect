<?php
   include "database_conn.php";

/* course for edit */

$editData = null;

if(isset($_GET['edit'])){

    $course_id = $_GET['edit'];

    $stmtEdit = $conn->prepare("
        SELECT *
        FROM courses
        WHERE course_id = ?
    ");

    $stmtEdit->execute([$course_id]);

    $editData = $stmtEdit->fetch(PDO::FETCH_ASSOC);

}

/* updating the data */




if(isset($_POST['update_course'])){

    $course_id = $_POST['course_id'];
    $course_name = trim($_POST['course_name']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE courses
        SET
            course_name=?,
            status=?
        WHERE course_id=?
    ");

    if($stmt->execute([
        $course_name,
        $status,
        $course_id
    ])){

        echo "<script>

        alert('Course Updated Successfully');

        window.location.href='dashboard.php?page=view_course';

        </script>";

        exit();

    }

}







/* for adding the data */

if(isset($_POST['add_course'])){
       $course=trim($_POST['course_name']);
       $status=$_POST['status'];
       $stmt=$conn->prepare("INSERT INTO courses(course_name,status)VALUES(:co,:st)");
       $result= $stmt->execute(['co'=>$course,'st'=>$status]);
       if($result){

    echo "<script>

    alert('Course Added Successfully');

    window.location.href='dashboard.php?page=view_course';

    </script>";

    exit();

}
}

/* view data*/

$stmt = $conn->prepare("SELECT * FROM courses ORDER BY course_id DESC");
$stmt->execute();
?>



<div class="card shadow-sm border-0 rounded-4">

       <div class="d-flex justify-content-between align-items-center mb-4">
            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
               data-bs-target="#addCourseModal">

            <i class="bi bi-plus-circle-fill"></i>

            Add Course

            </button>
        </div>
    

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            <i class="bi bi-book-fill"></i>
            View Courses
        </h4>

        <span class="badge bg-light text-primary fs-6">
            <?= $stmt->rowCount(); ?> Courses
        </span>

    </div>

    <div class="card-body">

        <?php if($stmt->rowCount()>0){ ?>

        <div class="table-responsive">

            <table id=courseTable class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th width="100">S.NO</th>

                        <th>Course Name</th>
                        <th>Status</th>
                        <th>Created At</th>

                        <th width="140" class="text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php $sno=1;
                while($row=$stmt->fetch(PDO::FETCH_ASSOC)){ ?>

                    <tr>

                        <td>
                            <?php echo $sno; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['course_name']); ?>
                        </td>

                        <td>

                                  <?php if($row['status']=="Active"){ ?>

                                  <a
                                     href="Academics/CourseModule/toggle_status.php?id=<?= $row['course_id']; ?>"
                                     class="badge bg-success text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                     Active
                                  </a>
                                  <?php }else{ ?>
                                  <a
                                  href="Academics/CourseModule/toggle_status.php?id=<?= $row['course_id']; ?>"
                                  class="badge bg-danger text-decoration-none px-3 py-2 fs-6 rounded-pill">
                                  Inactive
                                 </a>
                                 
                                 <?php } ?>
                        </td>

                         <td>
                            <?= htmlspecialchars($row['created_at']); ?>
                        </td>

                       <td class="text-center">

                               <div class="d-flex justify-content-center gap-2">

                                         <a href="dashboard.php?page=view_course&edit=<?= $row['course_id']; ?>"
   class="btn btn-warning btn-sm">

    <i class="bi bi-pencil-fill"></i>

    Edit

</a>

                                         <a href="Academics/CourseModule/delete_course.php?id=<?= $row['course_id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this course?')">

                                             <i class="bi bi-trash-fill"></i>

                                             Delete

                                         </a>

                                </div>

                         </td>

                  </tr>

                <?php $sno++; } ?>

                </tbody>

 
        </div>

        <?php } else { ?>

        <div class="text-center py-5">

            <i class="bi bi-journal-x display-1 text-secondary"></i>

            <h4 class="mt-3">No Courses Found</h4>

            <p class="text-muted">
                Add your first course to get started.
            </p>

        </div>

        <?php } ?>

    </div>

               </table>
 <div class="modal fade" id="addCourseModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle-fill"></i>

                    Add Course

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Course Name

                        </label>

                        <input
                            type="text"
                            name="course_name"
                            class="form-control"
                            placeholder="Enter Course Name"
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



                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        name="add_course"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle-fill"></i>

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


</div>
 


<!-- ====================================
        EDIT  MODAL
==================================== -->

<div class="modal fade" id="editCourseModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-warning">

                <h5 class="modal-title">

                    <i class="bi bi-pencil-fill"></i>

                    Edit Course

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">

                    <!-- Hidden Section ID -->

                    <input
                        type="hidden"
                        name="course_id"
                        value="<?= $editData['course_id'] ?? ''; ?>">

                    <!-- Section Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            Course Name

                        </label>

                        <input
                            type="text"
                            name="course_name"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['course_name'] ?? ''); ?>"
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
                        name="update_course"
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
        document.getElementById("editCourseModal")
    );

    modal.show();

}

</script>

<?php } ?>

<?php
if(isset($_GET['msg']) && $_GET['msg']=="deleted"){
    echo "<div class='alert alert-success'>
            Course deleted successfully.
          </div>";
}
?>
