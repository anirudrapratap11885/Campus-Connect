<?php
include "database_conn.php";
$stmt = $conn->prepare("
SELECT
    u.user_id,
    u.full_name,
    u.email,
    u.mobile,
    u.role,
    s.stream_name,
    u.qualification,
    u.status,
    u.created_at
FROM users u
LEFT JOIN streams s
ON u.stream_id = s.stream_id
ORDER BY u.user_id DESC
");

$stmt->execute();



/* adding data */




if(isset($_POST['add_user'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $role = $_POST['role'];
    $stream_id = $_POST['stream_id'] ?? null;
    $qualification = trim($_POST['qualification'] ?? "");
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $status = $_POST['status'];

 

    if(
        empty($full_name) ||
        empty($email) ||
        empty($mobile) ||
        empty($role) ||
        empty($password) ||
        empty($confirm_password) ||
        empty($status)
    ){

        echo "<script>alert('All fields are required.');</script>";

    }



    elseif($role=="Faculty" && (empty($stream_id) || empty($qualification))){

        echo "<script>alert('Department and Qualification are required for Faculty.');</script>";

    }

  

    elseif($password != $confirm_password){

        echo "<script>alert('Passwords do not match.');</script>";

    }

    else{

       

        $stmtCheck = $conn->prepare("
            SELECT user_id
            FROM users
            WHERE email=?
            OR mobile=?
        ");

        $stmtCheck->execute([
            $email,
            $mobile
        ]);

        if($stmtCheck->rowCount()>0){

            echo "<script>

                alert('Email or Mobile already exists.');

                window.location.href='dashboard.php?page=view_user';

            </script>";

            exit();

        }

       

        $hashPassword = password_hash($password,PASSWORD_DEFAULT);

    

        if($role=="Admin"){

            $stream_id = NULL;
            $qualification = NULL;

        }

       

        $stmt = $conn->prepare("
            INSERT INTO users
            (
                full_name,
                email,
                mobile,
                password,
                role,
                stream_id,
                qualification,
                status
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?
            )
        ");

        if($stmt->execute([

            $full_name,
            $email,
            $mobile,
            $hashPassword,
            $role,
            $stream_id,
            $qualification,
            $status

        ])){

            echo "<script>

                alert('User Added Successfully.');

                window.location.href='dashboard.php?page=view_user';

            </script>";

            exit();

        }

    }

}


/* fetching user for edit */


$editData = null;

if(isset($_GET['edit'])){

    $user_id = $_GET['edit'];

    $stmtEdit = $conn->prepare("
        SELECT *
        FROM users
        WHERE user_id = ?
    ");

    $stmtEdit->execute([$user_id]);

    $editData = $stmtEdit->fetch(PDO::FETCH_ASSOC);

}

/* updating data */

if(isset($_POST['update_user'])){

    $user_id = $_POST['user_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $role = $_POST['role'];
    $stream_id = $_POST['stream_id'] ?? NULL;
    $qualification = trim($_POST['qualification'] ?? "");
    $status = $_POST['status'];

   

    if(
        empty($full_name) ||
        empty($email) ||
        empty($mobile) ||
        empty($role) ||
        empty($status)
    ){

        echo "<script>alert('All fields are required.');</script>";

    }

  

    elseif($role=="Faculty" && (empty($stream_id) || empty($qualification))){

        echo "<script>
                alert('Department and Qualification are required for Faculty.');
              </script>";

    }

    else{

      

        $stmtCheck = $conn->prepare("
            SELECT user_id
            FROM users
            WHERE
            (
                email = ?
                OR mobile = ?
            )
            AND user_id <> ?
        ");

        $stmtCheck->execute([
            $email,
            $mobile,
            $user_id
        ]);

        if($stmtCheck->rowCount()>0){

            echo "<script>

                    alert('Email or Mobile already exists.');

                    window.location.href='dashboard.php?page=view_user';

                  </script>";

            exit();

        }


        if($role=="Admin"){

            $stream_id = NULL;
            $qualification = NULL;

        }


        $stmt = $conn->prepare("
            UPDATE users
            SET
                full_name = ?,
                email = ?,
                mobile = ?,
                role = ?,
                stream_id = ?,
                qualification = ?,
                status = ?
            WHERE user_id = ?
        ");

        if($stmt->execute([

            $full_name,
            $email,
            $mobile,
            $role,
            $stream_id,
            $qualification,
            $status,
            $user_id

        ])){

            echo "<script>

                    alert('User Updated Successfully.');

                    window.location.href='dashboard.php?page=view_user';

                  </script>";

            exit();

        }

    }

}


?>

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold text-primary">

                    <i class="bi bi-people-fill"></i>

                    Users Management

                </h2>

                <p class="text-muted mb-0">

                    Manage Admin and Faculty Accounts.

                </p>
            </div>
          <?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>
            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addUserModal">

                <i class="bi bi-plus-circle-fill"></i>

                Add User

            </button>

        <?php } ?>
         </div>

        <?php if($stmt->rowCount()>0){ ?>

<div class="table-responsive">

<table
id="userTable"
class="table table-hover align-middle">

<thead class="table-primary">

<tr>

<th width="80">S.No</th>

<th>Name</th>

<th>Email</th>

<th>Mobile</th>

<th>Role</th>

<th>Department</th>

<th>Qualification</th>

<th>Status</th>

<th>Created At</th>

<?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>

<th width="150" class="text-center">

Action

</th>
<?php }?>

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

<?= htmlspecialchars($row['full_name']); ?>

</td>

<td>

<?= htmlspecialchars($row['email']); ?>

</td>

<td>

<?= htmlspecialchars($row['mobile']); ?>

</td>

<td>

<?= htmlspecialchars($row['role']); ?>

</td>

<td>

<?= htmlspecialchars($row['stream_name']); ?>

</td>

<td>

<?= htmlspecialchars($row['qualification']); ?>

</td>

<?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>

    <td>

        <?php if($row['status']=="Active"){ ?>

         <a
         href="UserModule/toggleA_status.php?id=<?= $row['user_id']; ?>"
         class="badge bg-success text-decoration-none px-3 py-2 fs-6 rounded-pill">

         Active

         </a>

        <?php }else{ ?>

           <a
           href="UserModule/toggleA_status.php?id=<?= $row['user_id']; ?>"
           class="badge bg-danger text-decoration-none px-3 py-2 fs-6 rounded-pill">

           Inactive

           </a>

        <?php } ?>

    </td>

<?php } else{?>

       <td>

           <?php echo $row['status'];?>

       </td>


<?php }?>



<td>

     <?= date("d M Y",strtotime($row['created_at'])); ?>

</td>

<?php if(isset($_SESSION['role'])&&($_SESSION['role']=='admin'|| $_SESSION['role']=='super_admin')){?>

         <td class="text-center">

              <a

              href="dashboard.php?page=view_user&edit=<?= $row['user_id']; ?>"

              class="btn btn-warning btn-sm me-1">

              <i class="bi bi-pencil-fill"></i>

              </a>

              <a

              href="UserModule/delete_user.php?id=<?= $row['user_id']; ?>"

              class="btn btn-danger btn-sm"

              onclick="return confirm('Delete this user?')">

              <i class="bi bi-trash-fill"></i>

              </a>

        </td> 
<?php } ?>


</tr>

<?php

$sno++;

}

?>

</tbody>

</table>

</div>
<?php } else { ?>

<div class="text-center py-5">

<i class="bi bi-people display-1 text-secondary"></i>

<h4 class="mt-3">

No Users Found

</h4>

<p class="text-muted">

Add your first user to get started.

</p>

</div>

<?php } ?>

</div>

</div>

<!-- ==========================================
            ADD USER MODAL
=========================================== -->

<div class="modal fade" id="addUserModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-person-plus-fill"></i>

                    Add User

                </h5>

                <button
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST">

                <div class="modal-body">

                    <!-- Full Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            Full Name

                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            placeholder="Enter Full Name"
                            required>

                    </div>

                    <!-- Email -->

                    <div class="mb-3">

                        <label class="form-label">

                            Email Address

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter Email"
                            required>

                    </div>

                    <!-- Mobile -->

                    <div class="mb-3">

                        <label class="form-label">

                            Mobile Number

                        </label>

                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            maxlength="10"
                            placeholder="Enter Mobile Number"
                            required>

                    </div>

                    <!-- Role -->

                    <div class="mb-3">

                        <label class="form-label d-block">

                            Role

                        </label>

                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="role"
                                id="admin"
                                value="Admin"
                                checked>

                            <label
                                class="form-check-label"
                                for="admin">

                                Admin

                            </label>

                        </div>

                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="role"
                                id="faculty"
                                value="Faculty">

                            <label
                                class="form-check-label"
                                for="faculty">

                                Faculty

                            </label>

                        </div>

                    </div>

                    <!-- Department -->

                    <div
                        class="mb-3"
                        id="facultyFields">

                        <label class="form-label">

                            Department

                        </label>

                        <select
                            name="stream_id"
                            class="form-select">

                            <option value="">

                                -- Select Department --

                            </option>

                            <?php

                            $streamStmt = $conn->query("
                                SELECT *
                                FROM streams
                                ORDER BY stream_name
                            ");

                            while($stream = $streamStmt->fetch(PDO::FETCH_ASSOC)){

                            ?>

                            <option value="<?= $stream['stream_id']; ?>">

                                <?= htmlspecialchars($stream['stream_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Qualification -->

                    <div
                        class="mb-3"
                        id="qualificationField">

                        <label class="form-label">

                            Qualification

                        </label>

                        <select
                            name="qualification"
                            class="form-select">

                            <option value="">

                                -- Select Qualification --

                            </option>

                            <option>B.Tech</option>
                            <option>M.Tech</option>
                            <option>BCA</option>
                            <option>MCA</option>
                            <option>MBA</option>
                            <option>Ph.D.</option>
                            <option>Other</option>

                        </select>

                    </div>

                    <!-- Password -->

                    <div class="mb-3">

                        <label class="form-label">

                            Password

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter Password"
                            required>

                    </div>

                    <!-- Confirm Password -->

                    <div class="mb-3">

                        <label class="form-label">

                            Confirm Password

                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            placeholder="Confirm Password"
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
                        name="add_user"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle-fill"></i>

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade" id="editUserModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-warning">

                <h5 class="modal-title">

                    <i class="bi bi-pencil-fill"></i>

                    Edit User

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
                        name="user_id"
                        value="<?= $editData['user_id'] ?? ''; ?>">

                    <!-- Full Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            Full Name

                        </label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['full_name'] ?? ''); ?>"
                            required>

                    </div>

                    <!-- Email -->

                    <div class="mb-3">

                        <label class="form-label">

                            Email Address

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['email'] ?? ''); ?>"
                            required>

                    </div>

                    <!-- Mobile -->

                    <div class="mb-3">

                        <label class="form-label">

                            Mobile Number

                        </label>

                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            value="<?= htmlspecialchars($editData['mobile'] ?? ''); ?>"
                            required>

                    </div>

                    <!-- Role -->

                    <div class="mb-3">

                        <label class="form-label d-block">

                            Role

                        </label>

                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="role"
                                value="Admin"

                                <?= (isset($editData) && $editData['role']=="Admin") ? "checked" : ""; ?>>

                            <label class="form-check-label">

                                Admin

                            </label>

                        </div>

                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="role"
                                value="Faculty"

                                <?= (isset($editData) && $editData['role']=="Faculty") ? "checked" : ""; ?>>

                            <label class="form-check-label">

                                Faculty

                            </label>

                        </div>

                    </div>

                    <!-- Department -->

                    <div class="mb-3">

                        <label class="form-label">

                            Department

                        </label>

                        <select
                            name="stream_id"
                            class="form-select">

                            <option value="">-- Select Department --</option>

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

                                <?= ($editData['stream_id'] == $stream['stream_id']) ? "selected" : ""; ?>>

                                <?= htmlspecialchars($stream['stream_name']); ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- Qualification -->

                    <div class="mb-3">

                        <label class="form-label">

                            Qualification

                        </label>

                        <select
                            name="qualification"
                            class="form-select">

                            <?php

                            $qualifications=[
                                "B.Tech",
                                "M.Tech",
                                "BCA",
                                "MCA",
                                "MBA",
                                "Ph.D.",
                                "Other"
                            ];

                            foreach($qualifications as $q){

                            ?>

                            <option
                                value="<?= $q; ?>"

                                <?= ($editData['qualification']==$q) ? "selected" : ""; ?>>

                                <?= $q; ?>

                            </option>

                            <?php } ?>

                        </select>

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
                                value="Active"

                                <?= ($editData['status']=="Active") ? "checked" : ""; ?>>

                            <label class="form-check-label">

                                Active

                            </label>

                        </div>

                        <div class="form-check form-check-inline">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="status"
                                value="Inactive"

                                <?= ($editData['status']=="Inactive") ? "checked" : ""; ?>>

                            <label class="form-check-label">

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
                        name="update_user"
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
        document.getElementById("editUserModal")
    );

    modal.show();

}

</script>

<?php } ?>