<?php

include "database_conn.php";


/* =====================================================
   SESSION CHECK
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
   ROLE CHECK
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

?>


<div class="container-fluid py-4">


    <!-- =================================================
         PAGE HEADER
    ================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-primary mb-1">

                <i class="bi bi-bar-chart-fill me-2"></i>

                View Attendance

            </h2>

            <p class="text-muted mb-0">

                View student attendance records

            </p>

        </div>

    </div>


    <!-- =================================================
         FILTER CARD
    ================================================== -->

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">

                <div
                    class="bg-primary bg-opacity-10 text-primary rounded-3
                           d-flex align-items-center justify-content-center me-3"
                    style="width:45px;height:45px;">

                    <i class="bi bi-funnel-fill fs-5"></i>

                </div>

                <div>

                    <h5 class="fw-bold mb-1">

                        Filter Attendance

                    </h5>

                    <small class="text-muted">

                        Select class details and attendance date

                    </small>

                </div>

            </div>


            <form method="POST">

                <div class="row g-3">


                    <!-- =================================================
                         COURSE
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Course

                        </label>

                        <select
                            name="course"
                            id="attendance_c"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Course --

                            </option>


                            <?php

                            while (
                                $course_row =
                                $stmtCourse->fetch(PDO::FETCH_ASSOC)
                            ) {

                            ?>

                                <option
                                    value="<?= htmlspecialchars(
                                        $course_row['course_id']
                                    ); ?>">

                                    <?= htmlspecialchars(
                                        $course_row['course_name']
                                    ); ?>

                                </option>

                            <?php

                            }

                            ?>

                        </select>

                    </div>


                    <!-- =================================================
                         STREAM
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Stream

                        </label>

                        <select
                            name="stream"
                            id="attendance_s"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Stream --

                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         SEMESTER
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Semester

                        </label>

                        <select
                            name="semester"
                            id="attendance_sem"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Semester --

                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         SECTION
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Section

                        </label>

                        <select
                            name="section"
                            id="attendance_sec"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Section --

                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         SUBJECT
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Subject

                        </label>

                        <select
                            name="subject"
                            id="attendance_sub"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Subject --

                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         FACULTY
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Faculty

                        </label>

                        <select
                            name="faculty"
                            id="attendance_fac"
                            class="form-select"
                            required>

                            <option value="">

                                -- Select Faculty --

                            </option>

                        </select>

                    </div>


                    <!-- =================================================
                         DATE
                    ================================================== -->

                    <div class="col-md-6 col-lg-3">

                        <label class="form-label fw-semibold">

                            Attendance Date

                        </label>

                        <input
                            type="date"
                            name="attendance_d"
                            id="attendance_da"
                            class="form-control"
                            value="<?= date('Y-m-d'); ?>"
                            required>

                    </div>


                    <!-- =================================================
                         BUTTON
                    ================================================== -->

                    <div class="col-md-6 col-lg-3 d-flex align-items-end">

                        <button
                            type="submit"
                            name="view_attendance"
                            id="view_st_attendance"
                            class="btn btn-primary w-100">

                            <i class="bi bi-search me-2"></i>

                            View Attendance

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- =================================================
         SUMMARY
    ================================================== -->

    <div class="row g-3 mb-4">


        <!-- TOTAL -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-primary bg-opacity-10 text-primary
                                   rounded-3 d-flex align-items-center
                                   justify-content-center me-3"
                            style="width:50px;height:50px;">

                            <i class="bi bi-people-fill fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Total Students

                            </small>

                            <h3
                                id="t_student"
                                class="fw-bold mb-0">

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- PRESENT -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-success bg-opacity-10 text-success
                                   rounded-3 d-flex align-items-center
                                   justify-content-center me-3"
                            style="width:50px;height:50px;">

                            <i class="bi bi-person-check-fill fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Present

                            </small>

                            <h3
                                id="t_present"
                                class="fw-bold text-success mb-0">

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ABSENT -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-danger bg-opacity-10 text-danger
                                   rounded-3 d-flex align-items-center
                                   justify-content-center me-3"
                            style="width:50px;height:50px;">

                            <i class="bi bi-person-x-fill fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Absent

                            </small>

                            <h3
                                id="t_absent"
                                class="fw-bold text-danger mb-0">

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- PERCENTAGE -->

        <div class="col-md-6 col-xl-3">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-warning bg-opacity-10 text-warning
                                   rounded-3 d-flex align-items-center
                                   justify-content-center me-3"
                            style="width:50px;height:50px;">

                            <i class="bi bi-graph-up-arrow fs-4"></i>

                        </div>

                        <div>

                            <small class="text-muted">

                                Attendance %

                            </small>

                            <h3
                                id="t_pct"
                                class="fw-bold text-warning mb-0">

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =================================================
         ATTENDANCE TABLE
    ================================================== -->

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between
                        align-items-center mb-4">

                <div>

                    <h5 class="fw-bold mb-1">

                        <i class="bi bi-table text-primary me-2"></i>

                        Attendance Records

                    </h5>

                    <small class="text-muted">

                        Student attendance details

                    </small>

                </div>

                <span
                    class="view-date badge bg-primary rounded-pill px-3 py-2">

                    <?= date('d M Y'); ?>

                </span>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>S.NO</th>

                            <th>Enrollment No</th>

                            <th>Student Name</th>

                            <th>

                                Status

                            </th>

                        </tr>

                    </thead>


                    <tbody id="attendance_table">

                        <tr>

                            <td
                                colspan="4"
                                class="text-center text-muted">

                                Select attendance details
                                and click View Attendance.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<script>

/* =====================================================
   ELEMENTS
===================================================== */

const course_view =
    document.getElementById('attendance_c');

const stream_view =
    document.getElementById('attendance_s');

const sem_view =
    document.getElementById('attendance_sem');

const sec_view =
    document.getElementById('attendance_sec');

const sub_view =
    document.getElementById('attendance_sub');

const faculty_view =
    document.getElementById('attendance_fac');

const view_button =
    document.getElementById('view_st_attendance');

const date_view =
    document.getElementById('attendance_da');

const sum_tstudent =
    document.getElementById('t_student');

const sum_pstudent =
    document.getElementById('t_present');

const sum_astudent =
    document.getElementById('t_absent');

const sum_tpct =
    document.getElementById('t_pct');

const attendance_table =
    document.getElementById('attendance_table');

const view_date =
    document.querySelector('.view-date');


/* =====================================================
   RESET FUNCTIONS
===================================================== */

function resetStream() {

    stream_view.innerHTML =
        '<option value="">-- Select Stream --</option>';
}


function resetSemester() {

    sem_view.innerHTML =
        '<option value="">-- Select Semester --</option>';
}


function resetSection() {

    sec_view.innerHTML =
        '<option value="">-- Select Section --</option>';
}


function resetSubject() {

    sub_view.innerHTML =
        '<option value="">-- Select Subject --</option>';
}


function resetFaculty() {

    faculty_view.innerHTML =
        '<option value="">-- Select Faculty --</option>';
}


/* =====================================================
   COURSE CHANGE
   COURSE → STREAM
===================================================== */

course_view.addEventListener('change', function () {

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

        if (!response.ok) {

            throw new Error(
                "Stream request failed"
            );
        }

        return response.text();

    })

    .then(function (data) {

        stream_view.innerHTML = data;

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

stream_view.addEventListener('change', function () {

    let course_id =
        course_view.value;

    let stream_id =
        this.value;


    resetSemester();
    resetSection();
    resetSubject();
    resetFaculty();


    if (
        !course_id ||
        !stream_id
    ) {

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

        if (!response.ok) {

            throw new Error(
                "Semester request failed"
            );
        }

        return response.text();

    })

    .then(function (data) {

        sem_view.innerHTML = data;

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

sem_view.addEventListener('change', function () {

    let course_id =
        course_view.value;

    let stream_id =
        stream_view.value;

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


    /* =================================================
       LOAD SECTION
    ================================================= */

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

        if (!response.ok) {

            throw new Error(
                "Section request failed"
            );
        }

        return response.text();

    })

    .then(function (data) {

        sec_view.innerHTML = data;

    })

    .catch(function (error) {

        console.error(
            "Section loading error:",
            error
        );

    });


    /* =================================================
       LOAD SUBJECT
    ================================================= */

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

        if (!response.ok) {

            throw new Error(
                "Subject request failed"
            );
        }

        return response.text();

    })

    .then(function (data) {

        sub_view.innerHTML = data;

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
        course_view.value;

    let stream_id =
        stream_view.value;

    let semester_id =
        sem_view.value;

    let section_id =
        sec_view.value;

    let subject_id =
        sub_view.value;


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

        if (!response.ok) {

            throw new Error(
                "Faculty request failed"
            );
        }

        return response.text();

    })

    .then(function (data) {

        faculty_view.innerHTML = data;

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

sec_view.addEventListener('change', function () {

    loadFaculty();

});


/* =====================================================
   SUBJECT CHANGE
===================================================== */

sub_view.addEventListener('change', function () {

    loadFaculty();

});


/* =====================================================
   VIEW ATTENDANCE
===================================================== */

view_button.addEventListener('click', function (event) {

    event.preventDefault();


    let course_id =
        course_view.value;

    let stream_id =
        stream_view.value;

    let semester_id =
        sem_view.value;

    let section_id =
        sec_view.value;

    let subject_id =
        sub_view.value;

    let allocation_id =
        faculty_view.value;

    let attendance_date =
        date_view.value;


    /* =================================================
       VALIDATION
    ================================================= */

    if (
        !course_id ||
        !stream_id ||
        !semester_id ||
        !section_id ||
        !subject_id ||
        !allocation_id ||
        !attendance_date
    ) {

        alert(
            "Please select all attendance details."
        );

        return;
    }


    console.log("View Attendance clicked");

    console.log(
        "Course:",
        course_id
    );

    console.log(
        "Stream:",
        stream_id
    );

    console.log(
        "Semester:",
        semester_id
    );

    console.log(
        "Section:",
        section_id
    );

    console.log(
        "Subject:",
        subject_id
    );

    console.log(
        "Allocation:",
        allocation_id
    );

    console.log(
        "Date:",
        attendance_date
    );


    /* =================================================
       GET ATTENDANCE
    ================================================= */

    fetch("Attendance/get_student.php", {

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

            "&sem_id=" +
            encodeURIComponent(semester_id) +

            "&sec_id=" +
            encodeURIComponent(section_id) +

            "&sub_id=" +
            encodeURIComponent(subject_id) +

            "&allocation_id=" +
            encodeURIComponent(allocation_id) +

            "&attendance_date=" +
            encodeURIComponent(attendance_date)

    })

    .then(function (response) {

        if (!response.ok) {

            throw new Error(
                "Attendance request failed"
            );
        }

        return response.json();

    })

    .then(function (data) {

        console.log(data);


        /* =============================================
           AUTHORIZATION ERROR
        ============================================= */

        if (data.success === false) {

            alert(data.message);

            return;
        }


        /* =============================================
           SUMMARY
        ============================================= */

        sum_tstudent.textContent =
            data.total;

        sum_pstudent.textContent =
            data.present;

        sum_astudent.textContent =
            data.absent;

        sum_tpct.textContent =
            data.pct + "%";


        /* =============================================
           DATE
        ============================================= */

        view_date.textContent =
            new Date(
                attendance_date
            ).toLocaleDateString(
                "en-GB",
                {
                    day: "2-digit",
                    month: "short",
                    year: "numeric"
                }
            );


        /* =============================================
           TABLE
        ============================================= */

        attendance_table.innerHTML = "";


        let sno = 1;


        if (
            data.attendance_record &&
            data.attendance_record.length > 0
        ) {

            data.attendance_record.forEach(
                function (student) {

                    attendance_table.innerHTML += `

                        <tr>

                            <td>
                                ${sno++}
                            </td>

                            <td>
                                ${student.enrollment_no}
                            </td>

                            <td>
                                ${student.student_name}
                            </td>

                            <td>
                                ${student.status}
                            </td>

                        </tr>

                    `;

                }
            );

        } else {

            attendance_table.innerHTML = `

                <tr>

                    <td
                        colspan="4"
                        class="text-center text-muted">

                        No attendance records found.

                    </td>

                </tr>

            `;

        }

    })

    .catch(function (error) {

        console.error(
            "Attendance loading error:",
            error
        );

    });

});

</script>