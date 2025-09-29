<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.23.0/sweetalert2.all.js" integrity="sha512-kEG1e68iTZ6mp4hawzUG6LqyzSdDY+wXV2OJ2OjU5tfg6daEbVUYKMxYutmnUN7iwKO2BPICXNE7yh2qtS5YHw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- jQuery Validation Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <!-- (Optional) Extra validation methods (for digits, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>

    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
    <title>Crud Operation</title>
</head>

<body class="container mt-5">
    <h2 class="mb-4">Student_Ajax_Crud</h2>
    <form id="addForm">
        <input type="text" placeholder="Stuent Name" class="form-control mb-2" name="sname">
        <input type="number" placeholder="Contact Number" class="form-control mb-2" name="contact">
        <input type="email" placeholder="Email ID" class="form-control mb-2" name="mail">
        <input type="password" placeholder="Secure Code" class="form-control mb-2" name="pass">
        <button type="submit" class="btn btn-success"> + Add</button>
    </form>
    <table class="table table-striped text-center">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Contact Number</th>
                <th>Email ID</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="tBody"></tbody>
    </table>

    <script>
        $(document).ready(function() {
            let API_URL = "/api/apidata";

            $("#addForm").validate({
                rules: {
                    sname: {
                        required: true,
                        minlength: 3
                    },
                    contact: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    mail: {
                        required: true,
                        email: true
                    },
                    pass: {
                        required: true,
                        minlength: 6
                    }
                },
                messages: {
                    sname: {
                        required: "Please enter student name",
                        minlength: "Name must be at least 3 characters"
                    },
                    contact: {
                        required: "Please enter contact number",
                        digits: "Only digits allowed",
                        minlength: "Contact must be 10 digits",
                        maxlength: "Contact must be 10 digits"
                    },
                    mail: {
                        required: "Please enter email",
                        email: "Enter a valid email"
                    },
                    pass: {
                        required: "Please enter password",
                        minlength: "Password must be at least 6 characters"
                    }
                },
                submitHandler: function(form) {

                    $.ajax({
                        url: API_URL,
                        method: "POST",
                        data: $(form).serialize(),
                        success: function(response) {
                            Swal.fire({
                                title: "Inserted",
                                text: "Student Added Successfully!...",
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#addForm')[0].reset();
                            loadApidata();
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error",
                                text: "Fail to Insert Data",
                                icon: 'error',
                                showConfirmButton: true
                            });
                        }
                    });
                    return false; // Prevent default submit
                }
            });

            function loadApidata() {
                $.ajax({
                    url: API_URL,
                    method: 'GET',
                    success: function(response) {
                        let rows = '';
                        response.forEach(function(student, index) {
                            rows += `
                            <tr>
                            <td>${student.sid}</td>
                            <td>${student.sname}</td>
                            <td>${student.contact}</td>
                            <td>${student.mail}</td>
                            <td>
                            <button class="btn btn-danger btn-sm btn-delete" data-id=${student.sid}>Delete</button>
                            <button class="btn btn-warning btn-sm btn-update" data-id="${student.sid}" data-name="${student.sname}" data-contact="${student.contact}" data-mail="${student.mail}">Update</button>
                            </td>
                            </tr>
                            `;
                        });
                        $('#tBody').html(rows);
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error',
                            text: "failed to load data",
                            icon: 'error'
                        });
                    }
                });
            }
            loadApidata();

            $(document).on('click', '.btn-delete', function() {
                let studentId = $(this).data('id');
                Swal.fire({
                    title: "Are You Sure?",
                    text: "This record will delete permanently!.",
                    icon: 'warning',
                    confimButtonText: 'Yes, Delete it!',
                    showCancelButton: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: API_URL + '/' + studentId,
                            method: 'DELETE',
                            success: function(response) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'Data Deleted',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    icon: 'success'
                                });
                                loadApidata();
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: 'error',
                                    text: 'Data Not daleted!..',
                                    icon: 'error'
                                });
                            }
                        });
                    }
                })
            });
            $(document).on('click', '.btn-update', function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let contact = $(this).data('contact');
                let mail = $(this).data('mail');

                Swal.fire({
                    title: "Edit Student",
                    html: `
            <input id="editName" class="swal2-input" value="${name}" placeholder="Name">
            <div id="errorName" class="text-danger" style="font-size:14px"></div>
            <input id="editContact" class="swal2-input" value="${contact}" placeholder="Contact">
            <div id="errorContact" class="text-danger" style="font-size:14px"></div>
            <input id="editMail" class="swal2-input" value="${mail}" placeholder="Email">
            <div id="errorMail" class="text-danger" style="font-size:14px"></div>
            <input id="editPass" type="password" class="swal2-input" placeholder="New Password (optional)">
            <div id="errorPass" class="text-danger" style="font-size:14px"></div>
        `,
                    showCancelButton: true,
                    confirmButtonText: "Update",
                    preConfirm: () => {
                        // Clear previous errors
                        $('#errorName, #errorContact, #errorMail, #errorPass').text('');

                        // Get values
                        let sname = $('#editName').val().trim();
                        let contactVal = $('#editContact').val().trim();
                        let mailVal = $('#editMail').val().trim();
                        let passVal = $('#editPass').val().trim();

                        let isValid = true;

                        // Name validation
                        if (sname.length < 3) {
                            $('#errorName').text('Name must be at least 3 characters');
                            isValid = false;
                        }

                        // Contact validation
                        if (!/^\d{10}$/.test(contactVal)) {
                            $('#errorContact').text('Contact must be 10 digits');
                            isValid = false;
                        }

                        // Email validation
                        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(mailVal)) {
                            $('#errorMail').text('Enter a valid email');
                            isValid = false;
                        }

                        // Password validation (optional)
                        if (passVal && passVal.length < 6) {
                            $('#errorPass').text('Password must be at least 6 characters');
                            isValid = false;
                        }

                        if (!isValid) return false; // prevents Swal from closing
                        return {
                            sname,
                            contactVal,
                            mailVal,
                            passVal
                        }; // send data to AJAX
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        let data = result.value;
                        $.ajax({
                            url: API_URL + '/' + id,
                            method: 'PUT',
                            data: {
                                sname: data.sname,
                                contact: data.contactVal,
                                mail: data.mailVal,
                                pass: data.passVal,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire("Updated!", response.message, "success");
                                loadApidata();
                            },
                            error: function(xhr) {
                                // Optional: show server-side validation errors
                                if (xhr.status === 422) {
                                    let errors = xhr.responseJSON.errors;
                                    if (errors.sname) $('#errorName').text(errors.sname[0]);
                                    if (errors.contact) $('#errorContact').text(errors.contact[0]);
                                    if (errors.mail) $('#errorMail').text(errors.mail[0]);
                                    if (errors.pass) $('#errorPass').text(errors.pass[0]);
                                } else {
                                    Swal.fire("Error!", "Failed to update student", "error");
                                }
                            }
                        });
                    }
                });
            });


        });
    </script>
    <style>
        label.error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }
    </style>

</body>

</html>