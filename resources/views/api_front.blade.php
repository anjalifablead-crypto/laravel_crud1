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
        <label class="form-label">Gender:</label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" value="Male">
            <label class="form-check-label">Male</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" value="Female">
            <label class="form-check-label">Female</label>
        </div><br>
        <label class="form-label mt-3">Hobbies:</label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="hobby[]" value="Reading">
            <label class="form-check-label">Reading</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="hobby[]" value="Sports">
            <label class="form-check-label">Sports</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="hobby[]" value="Music">
            <label class="form-check-label">Music</label>
        </div><br>
        <label class="form-label mt-3">City:</label>
        <select class="form-control mb-3" name="city">
            <option value="">-- Select City --</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Delhi">Delhi</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Pune">Pune</option>
        </select>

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
                <th>Gender</th>
                <th>Hobby</th>
                <th>City</th>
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
                    gender: {
                        required: true
                    },
                    // 'hobby[]': {
                    //     require_from_group: [1, '.hobby-checkbox']
                    // },
                    city: {
                        required: true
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
                    gender: {
                        required: "Plz Select Gender"
                    },
                    // 'hobby[]': {
                    //     require_from_group: "Please select at least one hobby"
                    // },
                    city: {
                        required: "Plz select City"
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
                            <td>${student.gender}</td>
                            <td>${student.hobby}</td>
                            <td>${student.city}</td>
                            <td>
                            <button class="btn btn-danger btn-sm btn-delete" data-id=${student.sid}>Delete</button>
                            <button class="btn btn-warning btn-sm btn-update" data-id="${student.sid}" data-name="${student.sname}" data-contact="${student.contact}" data-mail="${student.mail}"  data-gender="${student.gender}" data-hobby="${student.hobby}" data-city="${student.city}">Update</button>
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
    let gender = $(this).data('gender');
    let hobby = $(this).data('hobby') ? $(this).data('hobby').split(',') : [];
    let city = $(this).data('city');

    Swal.fire({
        title: "Edit Student",
        width: 600,
        html: `
            <input id="editName" class="swal2-input" value="${name}" placeholder="Name">
            <div id="errorName" class="text-danger" style="font-size:14px"></div>

            <input id="editContact" class="swal2-input" value="${contact}" placeholder="Contact">
            <div id="errorContact" class="text-danger" style="font-size:14px"></div>

            <input id="editMail" class="swal2-input" value="${mail}" placeholder="Email">
            <div id="errorMail" class="text-danger" style="font-size:14px"></div>

            <input id="editPass" type="password" class="swal2-input" placeholder="New Password (optional)">
            <div id="errorPass" class="text-danger" style="font-size:14px"></div>

            <label class="form-label">Gender:</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="editGender" value="Male" ${gender === 'Male' ? 'checked' : ''}>
                <label class="form-check-label">Male</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="editGender" value="Female" ${gender === 'Female' ? 'checked' : ''}>
                <label class="form-check-label">Female</label>
            </div>
            <div id="errorGender" class="text-danger" style="font-size:14px"></div>

            <label class="form-label mt-2">Hobbies:</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="editHobby" value="Reading" ${hobby.includes('Reading') ? 'checked' : ''}>
                <label class="form-check-label">Reading</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="editHobby" value="Sports" ${hobby.includes('Sports') ? 'checked' : ''}>
                <label class="form-check-label">Sports</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="editHobby" value="Music" ${hobby.includes('Music') ? 'checked' : ''}>
                <label class="form-check-label">Music</label>
            </div>
            <div id="errorHobby" class="text-danger" style="font-size:14px"></div>

            <label class="form-label mt-2">City:</label>
            <select id="editCity" class="form-control">
                <option value="">-- Select City --</option>
                <option value="Mumbai" ${city === 'Mumbai' ? 'selected' : ''}>Mumbai</option>
                <option value="Delhi" ${city === 'Delhi' ? 'selected' : ''}>Delhi</option>
                <option value="Ahmedabad" ${city === 'Ahmedabad' ? 'selected' : ''}>Ahmedabad</option>
                <option value="Pune" ${city === 'Pune' ? 'selected' : ''}>Pune</option>
            </select>
            <div id="errorCity" class="text-danger" style="font-size:14px"></div>
        `,
        showCancelButton: true,
        confirmButtonText: "Update",
        preConfirm: () => {
            // Clear errors
            $('#errorName, #errorContact, #errorMail, #errorPass, #errorGender, #errorHobby, #errorCity').text('');

            let sname = $('#editName').val().trim();
            let contactVal = $('#editContact').val().trim();
            let mailVal = $('#editMail').val().trim();
            let passVal = $('#editPass').val().trim();
            let genderVal = $('input[name="editGender"]:checked').val();
            let hobbyVals = [];
            $('input[name="editHobby"]:checked').each(function() {
                hobbyVals.push($(this).val());
            });
            let cityVal = $('#editCity').val();

            let isValid = true;

            if (sname.length < 3) {
                $('#errorName').text('Name must be at least 3 characters');
                isValid = false;
            }
            if (!/^\d{10}$/.test(contactVal)) {
                $('#errorContact').text('Contact must be 10 digits');
                isValid = false;
            }
            let emailRegex = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
            // if (!emailRegex.test(mailVal)) {
            //     $('#errorMail').text('Enter a valid email');
            //     isValid = false;
            // }
            if (passVal && passVal.length < 6) {
                $('#errorPass').text('Password must be at least 6 characters');
                isValid = false;
            }
            if (!genderVal) {
                $('#errorGender').text('Please select gender');
                isValid = false;
            }
            if (hobbyVals.length === 0) {
                $('#errorHobby').text('Please select at least one hobby');
                isValid = false;
            }
            if (!cityVal) {
                $('#errorCity').text('Please select city');
                isValid = false;
            }

            if (!isValid) return false;

            return {
                sname,
                contactVal,
                mailVal,
                passVal,
                genderVal,
                hobbyVals: hobbyVals,
                cityVal
            };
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
                    gender: data.genderVal,
                    hobby: data.hobbyVals,
                    city: data.cityVal,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire("Updated!", response.message, "success");
                    loadApidata();
                },
                error: function(xhr) {
                    Swal.fire("Error!", "Failed to update student", "error");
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