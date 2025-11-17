<?php
$page = 'User';
$parentname = 'User';
$pagename = 'User';
$pagetype = 'User';
?>
@extends('adminview/layout/master')
@section('body')
<style>
    .error-message {
        font-size: 10px;
        line-height: 16px;
        padding: 0 8px;
        font-weight: 600;
        background-color: var(--danger-color);
        color: #ffffff;
        display: flex;
        border-radius: 0;
        top: 0;
        width: fit-content;
        border: 0;
    }
    .theme-sidebar-card {
    padding: 0px;
}

.project-card {
    position: relative;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 16px;
}
.project-body-title-list {
    display: flex;
    align-items: center;
}

project-body-logo img {
    width: 50px;
    height: 50px;
    border-radius: 4px;
    padding: 4px;
    border: 1px solid #ddd;
}

.project-body-desc h4,
.project-body-desc h2 {
    font-weight: 700;
    margin: 0;
}

.properties-configuration-wrapper {
    margin-top: 8px;
}

.properties-configuration-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 4px;
}

.properties-configuration-value-title h4 {
    font-weight: 700;
    font-size: 16px;
    text-transform: uppercase;
}

.properties-configuration-label {
    font-weight: 500;
    color: #666;
}

.project-body-detail:first-child {
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 8px;
    margin-bottom: 8px;
}

.property-footer-logo {
    padding-top: 8px;
}

.is-flex {
    display: flex;
}

.is-align-items-center {
    align-items: center;
}

.is-gap-2 {
    gap: 8px;
}

.delete-icon {
  position: absolute;
  top: 10px;
  right: 10px;
  background-color: #fff;
  border-radius: 50%;
  padding: 5px;
  cursor: pointer;
  z-index: 10;
}

.delete-icon i {
  color: #000;
  font-size: 18px;
}

.delete-icon:hover i {
  color: #f44336;
}

</style>
    <body>
        <div class="theme-wrapper">
            <div class="theme-content">
                <div class="px-5 py-4">
                    <div class="is-flex is-gap-4 is-align-items-center is-justify-content-space-between">
                        <div class="card-title">
                            <h1 class="fs-5 fw-600 lh-1">Users</h1>
                            <ul class="breadcrumbs mt-1">
                                <li>
                                    <a href="masters">Masters</a>
                                </li>
                                <li class="active highlight">Users</li>
                            </ul>
                        </div>
                        <div class="is-flex is-align-items-center is-justify-content-end is-gap-3">
                            <div class="form-group mb-0">
                                <input type="text" class="form-control" placeholder="Search" id="search"
                                    name="search">
                            </div>
                            <a class="btn btn-primary btn-add-user" id="btn-add-user"
                                open-sidebar="add-users-sidebar">Add</a>
                        </div>
                    </div>
                </div>
                <div class="px-5 mb-5">
                    <div class="card">
                        <div class="card-body p-5">
                            <div class="text-nowrap theme-scrollbar-horizontal">
                                <table class="theme-table">
                                    <thead>
                                        <tr>
                                            <th class="th-with-dropdown active">Order
                                                <div class="table-filter">
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">User
                                                <div class="table-filter">
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Contact No
                                                <div class="table-filter">
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Role
                                                <div class="table-filter">
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Source
                                                <div class="table-filter">
                                                </div>
                                            </th>

                                            <th class="th-with-dropdown">Logs
                                                <div class="table-filter">
                                                </div>
                                            </th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="handle-list-1">

                                    </tbody>
                                </table>
                            </div>
                            <div class="box mt-2">
                                <ul id="pagination" class="pagination pull-right page-item active"></ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        </div>
        <!--Sidebar-->
        <div id="filter-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">Filter</h5>
                    <div class="theme-sidebar-action">
                        <span class="close-sidebar" close-sidebar>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M18 6l-12 12" />
                                <path d="M6 6l12 12" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <!--Add sidebar-->
        <div id="add-users-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">ADD USER</h5>
                    <div class="theme-sidebar-action">
                        <span class="close-sidebar" close-sidebar>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M18 6l-12 12" />
                                <path d="M6 6l12 12" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="theme-sidebar-detail">
                    <form class="form" action="">
                        <div class="theme-sidebar-content theme-scrollbar">
                            <div class="columns is-multiline">
                                {{-- <div class="column is-12 col-form">
                                    <div class="form-group">
                                        <label class="form-label">Profile Photo<span
                                                class="required-asterisk">*</span></label>
                                        <input type="file" name="user_profile_photo" id="user_profile_photo"
                                            class="form-control" name="profile-photo" accept="image/*" required>
                                    </div>
                                </div> --}}


                                <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form hideimage">
                                    <div class="form-group custom-file">
                                        <label for="user_profile_photo" class="form-label">Profile Photo
                                            <span class="required-asterisk">*</span>
                                        </label>
                                        <div class="input-group file-upload"
                                            onclick="document.getElementById('user_profile_photo').click()">
                                            <span class="form-control file-upload-name">Upload</span>
                                            <input type="file" name="user_profile_photo" id="user_profile_photo"
                                                style="display: none;">
                                            <span class="input-group-text">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-file-upload">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                                                    <path
                                                        d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z">
                                                    </path>
                                                    <path d="M12 11v6"></path>
                                                    <path d="M9.5 13.5l2.5 -2.5l2.5 2.5"></path>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="column is-12 col-form">
                                    <div class="form-group">
                                        <label class="form-label fnames" >First Name <span class="required-asterisk">*</span></label>
                                        <input type="text" name="first_name" id="first_name"
                                            class="form-control first_name"required>
                                    </div>
                                </div>

                                <div class="column is-12 col-form hidelasname">
                                    <div class="form-group">
                                        <label class="form-label">Last Name <span
                                                class="required-asterisk">*</span></label>
                                        <input type="text" name="last_name" id="last_name" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="column is-12 col-form email">
                                    <div class="form-group">
                                        <label class="form-label">Email <span class="required-asterisk">*</span></label>
                                        <input type="email" class="form-control" name="email" id="email"
                                            required>
                                    </div>
                                </div>

                                <div class="column is-12 col-form">
                                    <div class="form-group">
                                        <label class="form-label">Phone <span class="required-asterisk">*</span></label>
                                        <input type="text" name="mobile_number" id="mobile_number" minlength="10" maxlength="15" oninput="validateInput(this)"
                                           class="form-control" required>
                                    </div>
                                </div>

                                <div class="column is-12 col-form">
                                    <div class="form-group custom-select">
                                        <label class="form-label">Role <span class="required-asterisk">*</span></label>
                                        <select name="role_id" class="form-control select user-role" id="roledata"
                                            required>
                                            <option value="">Role</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="column is-12 col-form">
                                    <input type="hidden" name="developer_id" id="developer_id" />
                                    <input type="hidden" name="guid" id="guid" />
                                    <button type="submit" class="btn btn-primary w-100" id="sbt">Add</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!--Delete sidebar-->
        <div id="delete-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">Delete</h5>
                    <div class="theme-sidebar-action" id="close-sidebar">
                        <span class="close-sidebar" close-sidebar>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M18 6l-12 12" />
                                <path d="M6 6l12 12" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="theme-sidebar-detail">
                    <form class="form" action="">
                        <div class="theme-sidebar-content theme-scrollbar">
                            <div class="columns is-multiline">
                                <div class="column is-12 col-form">
                                    <div class="form-group">
                                        <label class="form-label">Type "DELETE" in Input Box <span style="color: red;"> *
                                            </span></label>
                                        <input type="text" class="form-control clear-input" placeholder="DELETE"
                                            id="deletedata">
                                    </div>
                                </div>
                                <div class="column is-12 col-form">
                                    <input type="hidden" name="guid" id="guid" />
                                    <input type="hidden" name="developer_id" id="developer_id" />
                                    <button type="submit" class="btn btn-danger w-100" id="delete">Delete</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--End Sidebar-->

        <!-- Property Sidebar -->
        <div id="property-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">Delete</h5>
                    <div class="theme-sidebar-action" id="close-sidebar">
                        <span class="close-sidebar" close-sidebar>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M18 6l-12 12" />
                                <path d="M6 6l12 12" />
                            </svg>
                        </span>
                    </div>
                </div>
            <div class="theme-sidebar-detail">
                    <form class="form" action="" >
                        <div class="theme-sidebar-content theme-scrollbar" >
                            <div class="columns is-multiline" id="my-property">
                                 <!-- <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen">
                                    <div class="project-card">
                                        <div class="delete-icon opendelete" onclick="deleteProperty('2PTbuDIf6ci7FLzjsxzxXsCbBtKFgV')">
                                            <i class="fa fa-trash-alt" aria-hidden="true"></i>
                                        </div>
                                        <div class="project-car-body">
                                            <div class="project-body-detail theme-line-bottom">
                                                <div class="project-body-title-list is-flex is-align-items-center is-gap-2">
                                                    <div class="project-body-logo">
                                                        <picture>
                                                            <img class="square-img-fixed-ratio border border-radius-4 p-2" loading="lazy" src="http://localhost/sibermond_portal/resources/assets/images/home/property-default-logo.svg" width="433" height="243" alt="Sunrise Parkview Phase I">
                                                        </picture>
                                                    </div>
                                                    <div class="project-body-desc">
                                                        <h4 class="fw-700">prestige</h4>
                                                    </div>
                                                </div>
                                                <div class="properties-configuration-wrapper mb-0">
                                                    <div class="properties-configuration-detail new-property m-0">
                                                        <div class="properties-configuration-item m-0">
                                                            <div class="properties-configuration-value-title uppercase">
                                                                <h4 class="fw-700">1 &amp; 2 BHK</h4>
                                                            </div>
                                                        </div>
                                                        <div class="properties-configuration-item m-0">
                                                            <div class="properties-configuration-value robot-flex-font new-configuration">
                                                                <span class="properties-configuration-label fw-500">Size</span>
                                                                <h5 class="fw-500 robot-flex-font">401 - 460 sqft</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="project-body-detail property-footer-logo">
                                            <div class="project-body-title-list is-flex is-align-items-center is-gap-2">
                                                <div class="project-body-logo project-footer-logo">
                                                    <picture>
                                                        <img class="square-img-fixed-ratio border border-radius-4 p-2" loading="lazy" src="http://localhost/sibermond_portal/resources/assets/images/home/property-default-logo.svg" width="433" height="243" alt="Sunrise Parkview Phase I">
                                                    </picture>
                                                </div>
                                                <div class="project-body-desc">
                                                    <h2 class="fw-700">nikunj sidddhapura</h2>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen">
                                <div class="project-card">
                                    <div class="delete-icon opendelete" onclick="deleteProperty('2PTbuDIf6ci7FLzjsxzxXsCbBtKFgV')">
                                        <i class="fa fa-trash-alt" aria-hidden="true"></i>
                                    </div>
                                    <div class="project-car-body">
                                        <div class="project-body-detail theme-line-bottom">
                                            <div class="project-body-title-list is-flex is-align-items-center is-gap-2">
                                                <div class="project-body-logo">
                                                    <picture>
                                                        <img class="square-img-fixed-ratio border border-radius-4 p-2" loading="lazy" src="http://localhost/sibermond_portal/resources/assets/images/home/property-default-logo.svg" width="433" height="243" alt="Sunrise Parkview Phase I">
                                                    </picture>
                                                </div>
                                                <div class="project-body-desc">
                                                    <h4 class="fw-700">prestige</h4>
                                                </div>
                                            </div>
                                            <div class="properties-configuration-wrapper mb-0">
                                                <div class="properties-configuration-detail new-property m-0">
                                                    <div class="properties-configuration-item m-0">
                                                        <div class="properties-configuration-value-title uppercase">
                                                            <h4 class="fw-700">1 &amp; 2 BHK</h4>
                                                        </div>
                                                    </div>
                                                    <div class="properties-configuration-item m-0">
                                                        <div class="properties-configuration-value robot-flex-font new-configuration">
                                                            <span class="properties-configuration-label fw-500">Size</span>
                                                            <h5 class="fw-500 robot-flex-font">401 - 460 sqft</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="project-body-detail property-footer-logo">
                                        <div class="project-body-title-list is-flex is-align-items-center is-gap-2">
                                            <div class="project-body-logo project-footer-logo">
                                                <picture>
                                                    <img class="square-img-fixed-ratio border border-radius-4 p-2" loading="lazy" src="http://localhost/sibermond_portal/resources/assets/images/home/property-default-logo.svg" width="433" height="243" alt="Sunrise Parkview Phase I">
                                                </picture>
                                            </div>
                                            <div class="project-body-desc">
                                                <h2 class="fw-700">nikunj sidddhapura</h2>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>  -->
                            </div>
                          </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
       <!-- End Property Sidebar -->

        <!--End Sidebar-->

    </body>

    <script>
        var userId = user_id;
        var searchValue = "";
        $(document).ready(function() {
            $(".main-loading").hide();
            getalllist();

            $("#search").on('input', function() {
                var filterData = {
                    "search": $(this).val()
                };
                getalllist(page = 1, offset = 0, limit = pagelimit, filterData);
            });
            getallrolelist();
            removeErrorOnInputChange('#user_profile_photo');
            removeErrorOnInputChange('.user-role');
        });

        $(document).on("click", ".btn-add-user", function() {
            $(".error").html("");
        });

        $(document).on("click", ".opendelete", function() {
            $(".clear-input").val("");
        });

        $("#searchs").on('input', function() {
            searchValue = $(this).val();
            var filterData = {
                "search": searchValue
            };
            getalllist(page = 1, offset = 0, limit = pagelimit, filterData);
        });

        function removeErrorOnInputChange(className) {
            $(document).on('change', className, function() {
                $(this).siblings('.error').remove();
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const projectThumbnail = document.getElementById('user_profile_photo');

            function validateInput(input) {
                const errorMessage = input.closest('.form-group').querySelector('.error-message');
                if (!input.files.length) {
                    if (!errorMessage) {
                        const newErrorMessage = document.createElement('span');
                        newErrorMessage.className = 'error-message';
                        newErrorMessage.innerText = 'This field is required.';
                        input.closest('.form-group').appendChild(newErrorMessage);
                    }
                } else if (errorMessage) {
                    errorMessage.remove();
                }
            }

            projectThumbnail.addEventListener('change', function() {
                validateInput(projectThumbnail);
            });



            document.querySelector('form').addEventListener('submit', function(event) {
                let isValid = true;

                document.querySelectorAll('.error-message').forEach(el => el.remove());

                const projectThumbnail = document.getElementById('user_profile_photo');
                const guid = $('#guid').val();


                if (!guid && !projectThumbnail.files.length) {
                    const errorMessage = document.createElement('span');
                    errorMessage.className = 'error-message';
                    errorMessage.innerText = 'This field is required.';
                    projectThumbnail.closest('.form-group').appendChild(errorMessage);
                    isValid = false;
                }

                if (!isValid) {
                    event.preventDefault();
                }
            });

            });


        $(document).on("click", "#btn-add-user", function() {
            $(".column.is-12.col-form .form-group.custom-select").show();
            $(".hidelasname").show();
            $(".hideimage").show();
            $(".fnames").html("First Name <span class='required-asterisk'>*</span>");
            $(".file-upload-name").text("Upload");
            $('#guid').val('');
            $(".error-message").html("");
            $(".error").html("");
            $('#first_name').val('');
            $('#last_name').val('');
            $('#email').val('');
            $('#mobile_number').val('');
            $("#roledata").val('').trigger('change');
            $('#add-users-sidebar').addClass('show');
            $('.theme-sidebar-title').html("Add User");
            $("#first_name").attr('required', true);
            $("#last_name").attr('required', true);
            $("#email").attr('required', true);
            $("#mobile_number").attr('required', true);
            $("#roledata").attr('required', true);
            $('#sbt').html("Add");
        });

        //Edit model
        $(document).on("click", "#openedit", function() {
            $(".column.is-12.col-form .form-group.custom-select").show();
            $(".hidelasname").show();
            $(".hideimage").show();
            $(".fnames").html("First Name <span class='required-asterisk'>*</span>");
            var guid = $(this).data("guid");
            $("#guid").val(guid);
            $(".error-message").html("");
            $(".error").html("");
            var first_name = $(this).data("first_name");
            $("#first_name").val(first_name);

            var last_name = $(this).data("last_name");
            $("#last_name").val(last_name);

            var email = $(this).data("email");
            $("#email").val(email);

            var mobile_number = $(this).data("mobile_number");
            $("#mobile_number").val(mobile_number);

            var role_id = $(this).data("role_id");
            $("#roledata").val(role_id).change();


            var photoName = $(this).data('photo_name');

            // Set the filename in the file upload name span
            $('.file-upload-name').text(photoName || 'Upload');


            $('#sbt').html("Save changes");
            $('.theme-sidebar-title').html("Edit User");
            $('#add-users-sidebar').addClass('active');
            $("#user_profile_photo").prop('required', false);
            $("#first_name").removeAttr('required');
            $("#last_name").removeAttr('required');
            $("#email").removeAttr('required');
            $("#mobile_number").removeAttr('required');
            $("#roledata").removeAttr('required');
        });

        $(document).on("click", "#openeditdev", function() {
            $(".column.is-12.col-form .form-group.custom-select").hide();
            $(".hideimage").hide();
            $(".hidelasname").hide();
            $(".fnames").html("Developer Name <span class='required-asterisk'>*</span>");
            var guid = $(this).data("guid");
            $("#guid").val(guid);
            $(".error-message").html("");
            $(".error").html("");
            var first_name = $(this).data("first_name");
            $("#first_name").val(first_name);

            var email = $(this).data("email");
            $("#email").val(email);

            var mobile_number = $(this).data("mobile_number");
            $("#mobile_number").val(mobile_number);
            var developer_id = $(this).data("developer_id");
            $("#developer_id").val(developer_id);

            var role_id = $(this).data("role_id");
            $("#roledata").val(role_id).change();

            var photoName = $(this).data('photo_name');

            $('.file-upload-name').text(photoName || 'Upload');
            first_name
            $('#sbt').html("Save changes");
            $('.theme-sidebar-title').html("Edit Developer");
            $('#add-users-sidebar').addClass('active');
            $("#user_profile_photo").prop('required', false);
            $("#first_name").removeAttr('required');
            $("#email").removeAttr('required');
            $("#mobile_number").removeAttr('required');

        });


        //Add-Update users
        $("#add-users-sidebar form").submit(function (e) {
            e.preventDefault();
        }).validate({
            submitHandler: function (form) {
        var formData = new FormData(form);

        // Append the current timestamp to the formData
        var currentTime = new Date().toISOString();
        formData.append('created_at', currentTime);

        // Determine if this is an update or a new user addition
        var guid = $('#guid').val();
                var url = '';
                var actionMessage = '';

                if (guid != null && guid != '') {
                    url = "{{ apipath }}/updateuser";
                    actionMessage = 'User updated successfully!';
                } else {
                    url = "{{ apipath }}/adduser";
                    actionMessage = 'User added successfully!';
                }

        $("#sbt").html('Loading...').attr('disabled', true);

        $.ajax({
            type: "POST",
            url: url,
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function (data) {
                if (data.status === 200) {
                    // Clear the form only when adding a new user
                    if (!guid) {
                        $(".form-control").val("");
                    }

                    // Close the sidebar and show success notification
                    $('#add-users-sidebar').removeClass('show');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: actionMessage, // Dynamic message based on action
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to add/update user!',
                    });
                }
            },
            error: function (xhr) {
                var response = xhr.responseJSON;

                if (response && response.errors) {
                    var errorMessage = '';

                    if (response.errors.email) {
                        errorMessage = response.errors.email[0]; // Capture email-specific error
                    } else {
                        $.each(response.errors, function (key, value) {
                            errorMessage += value[0] + '\n'; // Collect all other errors
                        });
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: errorMessage,
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'This email is already registered. Please try again later.',
                    });
                }
            },
            complete: function () {
                $("#sbt").removeAttr("disabled").html('Submit');
            }
        });

        return false;
    }
});



        //Get all users
        function getalllist(page = 1, offset = 0, limit = pagelimit, filterData = "", search = "") {
            var formdata = {
                offset: offset,
                limit: limit,
            };

            formdata['offset'] = offset;
            formdata['limit'] = limit;

            if (filterData && filterData.search !== undefined && filterData.search !== "") {
                formdata['search'] = filterData.search;
            }

            $.ajax({
                type: 'POST',
                url: '{{ apipath }}/getalluser',
                dataType: 'json',
                data: formdata,
                success: function(response) {
                    $('#handle-list-1').empty();

                    var totaldata = "";
                    if (response.status === 200 && response.count > 0) {
                        totaldata = response.count;
                        fetchedData = response.data;
                        $.each(response.data, function(index, item) {

                            var photoUrl = item.user_profile_photo || 'resources/uploads/1723887504blank-profile-picture-973460_960_720.webp'; // Fallback avatar
                            var photoName = getFileName(photoUrl);
                            var  editData = "";
                            var userName ="";

                            if(item.role_id == 3){

                                 userName = `<b>${capitalizeFirstLetter(item.developer_name) || ''}</b>`;

                                 ediDdata = `<a open-sidebar="edit-users-sidebar"  id="openeditdev" data-guid="${item.guid}"
                                         data-first_name="${item.developer_name}"
                                         data-last_name="${item.last_name}"
                                         data-email="${item.developer_email}"
                                         data-developer_id="${item.developer_id}"
                                         data-mobile_number="${item.developer_mobile}"
                                         data-role_id="${item.role_id}"
                                          data-photo_name="${photoName}" >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"></path>
                                            <path d="M13.5 6.5l4 4"></path>
                                        </svg>
                                    </a>`;
                            }else{
                                userName = `<b>${capitalizeFirstLetter(item.first_name) || ''} ${capitalizeFirstLetter(item.last_name) || ''}</b>`;
                                ediDdata = `<a open-sidebar="edit-users-sidebar"  id="openedit" data-guid="${item.guid}"
                                         data-first_name="${item.first_name}"
                                         data-last_name="${item.last_name}"
                                         data-email="${item.email}"
                                         data-mobile_number="${item.mobile_number}"
                                         data-role_id="${item.role_id}"
                                          data-photo_name="${photoName}" >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"></path>
                                            <path d="M13.5 6.5l4 4"></path>
                                        </svg>
                                    </a>`;
                            }



                            var srno = offset + 1;
                            var row = `<tr>
                            <td>
                                <div class="is-flex is-align-items-center is-gap-3">
                                    ${index + offset + 1}
                                </div>
                            </td>
                          <td>
                            <div class="tag-rounded-wrapper">
                                <div class="tag-rounded tag-rounded-gray">
                                    <a href="${photoUrl}" data-fancybox="user-photo">
                                        <img class="avatar avatar-md" src="${photoUrl}" alt="Avatar" />
                                    </a>
                                    <div>
                                        ${userName}
                                    </div>
                                </div>
                            </div>
                        </td>
                            <td>
                                <div class="tag-list">
                                    <span class="tag tag-with-icon tag-gray">
                                        <div class="tag-icon mr-2 pr-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"></path>
                                                <path d="M3 7l9 6l9 -6"></path>
                                            </svg>
                                        </div>
                                          <a href="mailto:${item.email ? item.email : '-'}">${item.email ? item.email : '-'}</a>
                                    </span>

                                    <span class="tag tag-with-icon tag-gray">
                                        <div class="tag-icon mr-2 pr-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-phone" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        ${item.mobile_number ? item.mobile_number : '-'}
                                    </span>
                                </div>
                            </td>
                            <td><span class="tag tag-primary text-capitalize">${capitalizeFirstLetter(item.role_name) ? capitalizeFirstLetter(item.role_name) : '-'}</span></td>
                            <td><span class="tag tag-primary text-capitalize">${capitalizeFirstLetter(item.usource) ? capitalizeFirstLetter(item.usource) : '-'}</span></td>
                             <td>
                              <div class="theme-date-list">
                               ${getDateTab(item.created_at, 'Created At', extra = "")}
                                ${getDateTab(item.updated_at, 'Updated At', extra = "")}
                            </div>
                        </td>
                            <td class="table-actions-wrapper">
                                <div class="table-actions">
                                        ${ediDdata}

                                    <a open-sidebar="delete-sidebar" class="opendelete" data-guid="${item.guid}" data-developer_id="${item.developer_id}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M4 7l16 0"></path>
                                            <path d="M10 11l0 6"></path>
                                            <path d="M14 11l0 6"></path>
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                            <path d="M9 7l1 -3h4l1 3"></path>
                                        </svg>
                                    </a>
                                      <!-- Conditional Rendering for the property-sidebar button -->
                                        ${item.properties && item.properties.length > 0 ? `
                                            <a open-sidebar="property-sidebar" class="openproperty"
                                            data-user_id="${item.user_id}" data-guid="${item.guid}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-buildings">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M4 21v-15c0 -1 1 -2 2 -2h5c1 0 2 1 2 2v15"/>
                                                    <path d="M16 8h2c1 0 2 1 2 2v11"/>
                                                    <path d="M3 21h18"/>
                                                    <path d="M10 12v0"/>
                                                    <path d="M10 16v0"/>
                                                    <path d="M10 8v0"/>
                                                    <path d="M7 12v0"/>
                                                    <path d="M7 16v0"/>
                                                    <path d="M7 8v0"/>
                                                    <path d="M17 12v0"/>
                                                    <path d="M17 16v0"/>
                                                </svg>
                                            </a>
                                        ` : ''}

                                </div>
                            </td>
                        </tr>`;
                            $('#handle-list-1').append(row);
                        });
                        setTimeout(function() {
                            pagination("pagination", totaldata, page, limit);
                        }, 1000);
                    } else {
                        $('#handle-list-1').append(`
                    <tr>
                        <td colspan="6" style="text-align: center; class="text-center">No Data Found</td>
                    </tr>
                `);
                    }
                },
                complete: function() {},
                error: function(err) {
                    console.error('Error fetching user data:', err);
                }
            });
        }

        $(document).on('click', '.openproperty', function(e) {
            e.preventDefault();
            const userId = $(this).data('user_id');
            $('.theme-sidebar-title').html("User property");
            getallproperty(userId);
            $('#property-sidebar').addClass('active');
        });



        $(document).on('click', '.opendelete', function (e) {
            e.preventDefault();
            var guid = $(this).data('guid');
            var user_id = $(this).data('user_id');
            var developer_id = $(this).data('developer_id'); // Add developer_id

            $('#guid').val(guid);
            $('#user_id').val(user_id);
            $('#developer_id').val(developer_id); // Set developer_id

            $('.theme-sidebar-title').html("Delete User");
            $('#delete-sidebar').addClass('active');
        });

$(document).on('click', '#delete', function (e) {
    e.preventDefault();

    var deleteInput = $('#deletedata').val().trim();

    if (deleteInput === "DELETE") {
        var guid = $('#guid').val();
        var user_id = $('#user_id').val();
        var developer_id = $('#developer_id').val();

        $("#delete").html('DELETING...').attr("disabled", true);

        // AJAX call to delete data
        $.ajax({
            type: 'POST',
            url: '{{ apipath }}/deleteuser',
            dataType: 'json',
            data: {
                guid: guid,
                user_id: user_id,
                developer_id: developer_id, // Pass developer_id
            },
            success: function (response) {
                $('#delete-sidebar').removeClass('active');
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'User and Developer status have been updated successfully.',
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    location.reload();
                });
            },
            complete: function () {
                $("#delete").removeAttr("disabled");
            },
            error: function (err) {
                console.error('Error deleting data:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'There was an error updating the User and Developer. Please try again.',
                });
            },
        });
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Input Required',
            text: "Please type 'DELETE' in the input box to confirm deletion.",
        });
    }
});


        //users role dropdown
        function getallrolelist() {
            var formdata = {};
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: "{{ apipath }}/getalluserrole",
                data: formdata,
                success: function(result) {
                    if (result.status == 200) {
                        $("#roledata").empty();
                        $("#roledata").append('<option value="">Select Role</option>');
                        $.each(result.data, function(index, item) {

                        if (item.role_id != 3) {
                            $("#roledata").append('<option value="' + item.role_id + '" required>' +
                                item.role_name + '</option>');
                        }
                        });

                        $('#roledata').select2();
                    } else {
                        console.error("Failed to fetch user roles:", result.message);
                    }
                },
                error: function(request, status, error) {
                    console.error("Error fetching user roles:", error);
                },
                complete: function() {
                    $(".hoot-loader").hide();
                }
            });
        }

    function getallproperty(userId) {
    $(".theme-loader").show();

    var formdata = { user_id: userId };
    $.ajax({
        url: '{{ apipath }}/getalluser',
        type: 'POST',
        data: formdata,
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
    if (response.status === 200) {
        $('#my-property').empty();

        $.each(response.data, function (index, user) {

            if (user.properties && user.properties.length > 0) {
                $.each(user.properties, function (index, project) {
                    // console.log("guid",project.guid);
                    var Projecthtml = `
                        <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen">
                            <div class="project-card">
                                <div class="delete-icon openproperty" onclick="deleteProperty('${project.guid}')">
                                    <i class="fa fa-trash-alt" aria-hidden="true"></i>
                                </div>
                                <div class="project-car-body">
                                    <div class="project-body-detail theme-line-bottom">
                                        <div class="project-body-title-list is-flex is-align-items-center is-gap-2">
                                            <div class="project-body-logo">
                                                <picture>
                                                    <img class="square-img-fixed-ratio border border-radius-4 p-2"
                                                        loading="lazy"
                                                        src="http://localhost/sibermond_portal/resources/assets/images/home/property-default-logo.svg"
                                                        width="433" height="243"
                                                        alt="${project.property_name}">
                                                </picture>
                                            </div>
                                            <div class="project-body-desc">
                                                <h5 class="fw-700">${capitalizeFirstLetter(project.property_name)}</h5>
                                            </div>
                                        </div>
                                        <div class="properties-configuration-wrapper mb-0">
                                            <div class="properties-configuration-detail new-property m-0">
                                                <div class="properties-configuration-item m-0">
                                                    <div class="properties-configuration-value-title uppercase">
                                                        <h6 class="fw-700">${capitalizeFirstLetter(project.configuration_title)}</h6>
                                                    </div>
                                                </div>
                                                <div class="properties-configuration-item m-0">
                                                    <div class="properties-configuration-value robot-flex-font new-configuration">
                                                        <span class="properties-configuration-label fw-500">Size</span>
                                                        <h6 class="fw-500 robot-flex-font">401 - 460 sqft</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="project-body-detail property-footer-logo">
                                        <div class="project-body-title-list is-flex is-align-items-center is-gap-2">
                                            <div class="project-body-logo project-footer-logo property-logo-admin">
                                                <picture>
                                                    <img class="square-img-fixed-ratio border border-radius-4 p-2"
                                                        loading="lazy"
                                                        src="http://localhost/sibermond_portal/resources/assets/images/home/property-default-logo.svg"
                                                        width="433" height="243"
                                                        alt="${project.property_name}">
                                                </picture>
                                            </div>
                                            <div class="project-body-desc">
                                                <h6 class="fw-700">${capitalizeFirstLetter(project.developer_name) || ''}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    $('#my-property').append(Projecthtml);
                });
            }
        });
    } else {
        console.log('Failed to fetch data');
    }
},
        complete: function() {
            $(".theme-loader").hide();
        },
        error: function () {
            console.log('Error occurred while fetching data');
        }
    });
}


function deleteProperty(guid) {
        Swal.fire({
            title: "Are you sure?",
            text: "Are you sure you want to delete this property?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                // Call the API to delete the property
                $.ajax({
                    type: 'POST',
                    url: "{{ apipath }}/deleteproperty",
                    data: {
                        guid: guid
                    },
                    success: function(response) {
                        if (response.status === 200) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Property has been deleted.",
                                icon: "success"
                            });
                            getallproperty();
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: "Error!",
                            text: "Something went wrong. Please try again.",
                            icon: "error",
                            confirmButtonColor: "#3085d6",
                            confirmButtonText: "OK"
                        });
                    }
                });
            }
        });
    }

        $(document).on("click", ".custpagination", function() {
            var page = $(this).data('page');
            var offset = $(this).data('offset');
            var limit = $(this).data('limit');
            var filterData = {
                "search": searchValue
            }
            isloadmore = true;
            getalllist(page, offset, limit, filterData, "");
            $("#kt_scrolltop").trigger("click");
        });

        $(document).on("click", ".btn_pagination_prev", function() {
            var page = $("ul.pagination li.active a").data("page");
            var offset = $("ul.pagination li.active a").data("offset");
            var limit = $("ul.pagination li.active a").data("limit");
            var filterData = {
                "search": searchValue
            }
            isloadmore = true;
            getalllist(page, offset, limit, filterData, "");
            $("#kt_scrolltop").trigger("click");
        });

        $(document).on("click", ".btn_pagination_next", function() {
            var page = $("ul.pagination li.active a").data("page");
            var offset = $("ul.pagination li.active a").data("offset");
            var limit = $("ul.pagination li.active a").data("limit");
            var filterData = {
                "search": searchValue
            }
            isloadmore = true;
            getalllist(page, offset, limit, filterData, "");
            $("#kt_scrolltop").trigger("click");
        });

        function getFileName(filePath) {
        if (!filePath) return ''; // Return an empty string if no path is provided
        return filePath.substring(filePath.lastIndexOf('/') + 1);
    }


    </script>
@endsection
