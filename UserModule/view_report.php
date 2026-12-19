

<style>
/* =====================================================
   STUDENT REPORT PAGE
===================================================== */

.student-report-page {
    width: 100%;
    padding: 5px 0 25px;
}


/* =====================================================
   PAGE HEADER
===================================================== */

.student-report-header {
    margin-bottom: 22px;
}

.student-report-header h2 {
    display: flex;
    align-items: center;
    gap: 9px;

    margin: 0;

    font-size: 24px;
    font-weight: 600;

    color: #1f2937;
}

.student-report-header h2 i {
    font-size: 22px;
}

.student-report-header p {
    margin: 6px 0 0;

    font-size: 14px;

    color: #6b7280;
}


/* =====================================================
   FILTER CARD
===================================================== */

.student-report-filter-card {
    background: #ffffff;

    border: 1px solid #e5e7eb;

    border-radius: 10px;

    padding: 22px;

    margin-bottom: 22px;
}


/* =====================================================
   FILTER HEADER
===================================================== */

.filter-card-header {
    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 20px;

    padding-bottom: 16px;

    border-bottom: 1px solid #eef0f2;
}

.filter-card-header h5 {
    margin: 0;

    font-size: 16px;

    font-weight: 600;

    color: #1f2937;
}

.filter-card-header p {
    margin: 4px 0 0;

    font-size: 13px;

    color: #6b7280;
}


/* =====================================================
   FILTER GRID
===================================================== */

.student-filter-grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 18px 20px;
}


/* =====================================================
   FILTER GROUP
===================================================== */

.student-filter-group {
    display: flex;

    flex-direction: column;
}

.student-filter-group label {
    margin-bottom: 7px;

    font-size: 13px;

    font-weight: 500;

    color: #374151;
}


/* =====================================================
   SELECT
===================================================== */

.student-filter-select {
    width: 100%;

    height: 42px;

    padding: 0 12px;

    border: 1px solid #d1d5db;

    border-radius: 7px;

    background: #ffffff;

    color: #374151;

    font-size: 14px;

    outline: none;

    cursor: pointer;

    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease,
        background 0.2s ease;
}

.student-filter-select:hover {
    border-color: #9ca3af;
}

.student-filter-select:focus {
    border-color: #4f46e5;

    box-shadow:
        0 0 0 3px
        rgba(79, 70, 229, 0.08);
}


/* Disabled state for dependent
   dropdowns when you implement AJAX */

.student-filter-select:disabled {
    background: #f5f6f7;

    color: #9ca3af;

    cursor: not-allowed;
}


/* =====================================================
   RESET BUTTON
===================================================== */

.btn-reset-filter {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    height: 36px;

    padding: 0 13px;

    border: 1px solid #d1d5db;

    border-radius: 7px;

    background: #ffffff;

    color: #4b5563;

    font-size: 13px;

    font-weight: 500;

    cursor: pointer;

    transition: 0.2s ease;
}

.btn-reset-filter:hover {
    background: #f9fafb;

    border-color: #9ca3af;
}


/* =====================================================
   RESULT CARD
===================================================== */

.student-report-result-card {
    overflow: hidden;

    background: #ffffff;

    border: 1px solid #e5e7eb;

    border-radius: 10px;
}


/* =====================================================
   RESULT HEADER
===================================================== */

.student-result-header {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding: 18px 20px;

    border-bottom: 1px solid #e5e7eb;
}

.student-result-header h5 {
    margin: 0;

    font-size: 17px;

    font-weight: 600;

    color: #1f2937;
}

.student-result-header p {
    margin: 4px 0 0;

    font-size: 13px;

    color: #6b7280;
}


/* =====================================================
   STUDENT COUNT
===================================================== */

.student-count {
    padding: 6px 11px;

    border-radius: 6px;

    background: #f3f4f6;

    color: #4b5563;

    font-size: 12px;

    font-weight: 500;

    white-space: nowrap;
}


/* =====================================================
   TABLE WRAPPER
===================================================== */

.student-table-wrapper {
    width: 100%;

    overflow-x: auto;
}


/* =====================================================
   TABLE
===================================================== */

.student-report-table {
    width: 100%;

    min-width: 900px;

    border-collapse: collapse;
}

.student-report-table th {
    padding: 13px 16px;

    background: #f8fafc;

    border-bottom: 1px solid #e5e7eb;

    color: #4b5563;

    font-size: 12px;

    font-weight: 600;

    text-align: left;

    white-space: nowrap;
}

.student-report-table td {
    padding: 14px 16px;

    border-bottom: 1px solid #f0f0f0;

    color: #374151;

    font-size: 13px;

    vertical-align: middle;
}

.student-report-table tbody tr:hover {
    background: #fafafa;
}

.student-report-table tbody tr:last-child td {
    border-bottom: none;
}


/* =====================================================
   EMPTY STATE
===================================================== */

.student-empty-row td {
    height: 230px;

    text-align: center;
}

.student-empty-content {
    display: flex;

    align-items: center;

    justify-content: center;

    flex-direction: column;
}

.student-empty-content i {
    margin-bottom: 10px;

    font-size: 34px;

    color: #9ca3af;
}

.student-empty-content h6 {
    margin: 0 0 5px;

    font-size: 15px;

    font-weight: 600;

    color: #4b5563;
}

.student-empty-content p {
    margin: 0;

    font-size: 13px;

    color: #9ca3af;
}

/* =====================================================
   ENROLLMENT / STUDENT NAME FILTERS
===================================================== */
/* Third column split into two equal parts */

.student-search-column{
    display:grid;

    grid-template-columns:1fr 1fr;

    gap:10px;

    width:100%;

    min-width:0;
}

.student-search-half{
    display:flex;

    flex-direction:column;

    min-width:0;
}

.student-search-half label{
    margin-bottom:7px;

    font-size:13px;

    font-weight:500;

    color:#374151;
}

/* =====================================================
   SEARCH INPUTS
===================================================== */

.student-filter-input {
    width: 100%;
    height: 42px;

    padding: 0 12px;

    box-sizing: border-box;

    border: 1px solid #d1d5db;
    border-radius: 7px;

    background: #ffffff;
    color: #374151;

    font-size: 14px;

    outline: none;

    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease,
        background 0.2s ease;
}


/* Placeholder */

.student-filter-input::placeholder {
    color: #9ca3af;
}


/* Hover */

.student-filter-input:hover {
    border-color: #9ca3af;
}


/* Focus */

.student-filter-input:focus {
    border-color: #4f46e5;

    box-shadow:
        0 0 0 3px
        rgba(79, 70, 229, 0.08);
}





/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 650px) {

    .student-group2 {
        grid-template-columns: 1fr;
    }

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1000px) {

    .student-filter-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

}


@media (max-width: 650px) {

    .student-filter-grid {
        grid-template-columns: 1fr;
    }

    .filter-card-header {
        align-items: flex-start;

        gap: 12px;

        flex-direction: column;
    }

    .btn-reset-filter {
        width: 100%;

        justify-content: center;
    }

    .student-result-header {
        align-items: flex-start;

        flex-direction: column;
    }

}

</style>


<!-- =====================================================
     STUDENT REPORT
===================================================== -->

<div class="student-report-page">

    <!-- PAGE HEADER -->
    <div class="student-report-header">
        <div>
            <h2>
                <i class="bi bi-file-earmark-person"></i>
                User Report
            </h2>

            <p>
                View users using academic filters
            </p>
        </div>
    </div>


    <!-- FILTER CARD -->
    <div class="student-report-filter-card">

        <div class="filter-card-header">

            <div>
                <h5>Filter Users</h5>
                <p>
                    Select any combination of filters
                </p>
            </div>

            <button
                type="button"
                id="reset_student_filters"
                class="btn-reset-filter">

                <i class="bi bi-arrow-counterclockwise"></i>
                Reset

            </button>

        </div>


        <!-- FILTER GRID -->
        <div class="student-filter-grid">


            <!-- COURSE -->
            <div class="student-filter-group">

                <label for="report_department">
                    Department
                </label>
                 
                <select
                    id="report_department"
                    name="department_id"
                    class="student-filter-select">

                    <option value="">
                        All Departments
                    </option>
               

                </select>

            </div>


            <!-- STREAM -->
            <div class="student-filter-group">

                <label for="report_role">
                    Role
                </label>

                <select
                    id="report_role"
                    name="roles"
                    class="student-filter-select">

                    <option value="">
                        All Role
                    </option>

                    <!-- PHP / AJAX will load streams -->

                </select>

            </div>


      

             <div class="student-search-column">

    <div class="student-search-half">

        <label for="report_email">
            Email
        </label>

        <input
            type="email"
            id="report_email"
            name="email"
            class="student-filter-input"
            placeholder="Email id">

    </div>


    <div class="student-search-half">

        <label for="report_name">
            User Name
        </label>

        <input
            type="text"
            id="report_name"
            name="user_name"
            class="student-filter-input"
            placeholder="User Name">

    </div>

</div>


                      

        </div>

    </div>



   


    <!-- =================================================
         RESULT CARD
    ================================================== -->

    <div class="student-report-result-card">

        <!-- RESULT HEADER -->
        <div class="student-result-header">

            <div>
                <h5>User Information</h5>

                <p id="report_filter_summary">
                    Showing all available Users
                </p>
            </div>

            <span
                class="student-count"
                id="student_count">

                0 Students

            </span>

        </div>


        <!-- TABLE -->
        <div class="student-table-wrapper">

            <table class="student-report-table">

                <thead>

                    <tr>

                        <th>S.No</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Mobile</th>

                        <th>Role</th>

                        <th>Department</th>

                        <th>Qualification</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody id="student_report_body">
                     
                   

                </tbody>

            </table>

        </div>

    </div>

</div>
<script>
const reset_button=document.getElementById('reset_student_filters');
const streams=document.getElementById('report_department');
const role=document.getElementById('report_role');
const email=document.getElementById('report_email');
const name=document.getElementById('report_name');
const table=document.getElementById('student_report_body');

console.log(streams);
console.log(role);
console.log(email);
console.log(name);

function load_department(){
      fetch('UserModule/get_stream.php')
      .then(function(response){
        return response.text();
      })
      .then(function(data){
          streams.innerHTML=data;
      })
}
load_department();

console.log(role);

function load_roles(){
      fetch('UserModule/get_role.php')
      .then(function(response){
        return response.text();
      })
      .then(function(data){
          role.innerHTML=data;
      })
}
load_roles();

function load_table_data(){
    let stream_id=streams.value;
    let role_name=role.value;
    let user_email=email.value;
    let user_name=name.value;
    fetch('UserModule/get_report_data.php',{
        method:"POST",
        headers:{
            "Content-Type":
                "application/x-www-form-urlencoded"
        },
        body:"stream_id=" +stream_id+
             "&role_name=" +role_name+
             "&user_email="+user_email+
             "&user_name=" +user_name
            
            
    }).then(function(response){
        return response.json();
    })
    .then(function(data){
        if(!data.success){
            alert(data.message);
            return;
        }
        table.innerHTML="";
        let sno=1;
        data.user_data.forEach(function(user){
            table.innerHTML+=`
                <tr>
                   <td>${sno++}</td>
                   <td>${user['full_name']}</td>
                   <td>${user['email']}</td>
                   <td>${user['mobile']}</td>
                   <td>${user['role']}</td>
                   <td>${user['stream_name']}</td>
                   <td>${user['qualification']}</td>
                   <td>${user['status']}</td>
                </tr>`;
        });
    });
}
streams.addEventListener('change', function () {
    load_table_data();
});
role.addEventListener('change', function () {

    load_table_data();
});
email.addEventListener('input', function () {

    load_table_data();
});
name.addEventListener('input', function () {

    load_table_data();
});
reset_button.addEventListener('click',function(){
    streams.innerHTML="";
    role.innerHTML="";
    email.value="";
    name.value="";
    load_department();
    load_roles();
    load_table_data();
})
load_table_data();
</script>

