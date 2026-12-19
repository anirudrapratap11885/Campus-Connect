<div class="table-responsive">

<table
id="semTable"
class="table table-hover align-middle">

<thead class="table-primary">

<tr>

<th width="80">S.No</th>

<th>Course</th>

<th>Stream</th>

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
        
        <?= date("d M Y", strtotime($row['created_at'])); ?>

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