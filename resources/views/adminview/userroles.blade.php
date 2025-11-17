<?php
$page = 'UserRoles';
$parentname = 'UserRoles';
$pagename = 'UserRoles';
$pagetype = 'UserRoles';
?>
@extends('adminview/layout/master')
@section('body')
    <style>
        .required-asterisk {
            color: red;
        }
    </style>

    <body>
        <div class="theme-wrapper">
            <div class="theme-content">
                <div class="px-5 py-4">
                    <div class="is-flex is-gap-4 is-align-items-center is-justify-content-space-between">
                        <div class="card-title">
                            <h1 class="fs-5 fw-600 lh-1">User Roles</h1>
                            <ul class="breadcrumbs mt-1">
                                <li>
                                    <a href="masters">Masters</a>
                                </li>
                                <li class="active">User Roles</li>
                            </ul>
                        </div>
                        <div class="is-flex is-align-items-center is-justify-content-end is-gap-3">
                            <div class="form-group mb-0">
                                <input type="text" id="search" name="search" class="form-control"
                                    placeholder="Search">
                            </div>
                            <a class="btn btn-primary" id="btn-add-user" open-sidebar="add-users-sidebar"
                                href="#">Add</a>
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
                                                    <a href="#">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-down">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 5l0 14" />
                                                            <path d="M18 13l-6 6" />
                                                            <path d="M6 13l6 6" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">User Roles
                                                <div class="table-filter">
                                                    <a href="#">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-down">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 5l0 14" />
                                                            <path d="M18 13l-6 6" />
                                                            <path d="M6 13l6 6" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Logs
                                                <div class="table-filter">
                                                    <a href="#">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-down">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 5l0 14" />
                                                            <path d="M18 13l-6 6" />
                                                            <path d="M6 13l6 6" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="handle-list-1">
                                        <tr>
                                            <!--dynamically data-->
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div
                            class="card-footer is-align-items-center is-flex is-gap-3 is-justify-content-space-between px-5 pb-5">
                            <span class="fs-7 gray-700">Showing 1 to 5 of 5 Entries</span>
                            <ul class="pagination ml-auto">
                                <li class="page-item">
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-chevrons-left">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M11 7l-5 5l5 5"></path>
                                            <path d="M17 7l-5 5l5 5"></path>
                                        </svg>
                                    </a>
                                </li>
                                <li class="page-item active">
                                    <a href="#">1</a>
                                </li>
                                <li class="page-item">
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-chevrons-right">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M7 7l5 5l-5 5"></path>
                                            <path d="M13 7l5 5l-5 5"></path>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div id="add-users-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">Add User Roles</h5>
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
                                <div class="column is-12 col-form">
                                    <div class="form-group">
                                        <label class="form-label">User Role Name<span
                                                class="required-asterisk">*</span></label>
                                        <input type="text" name="role_name" id="role_name"class="form-control" required>
                                    </div>
                                </div>
                                <div class="column is-12 col-form">
                                    <input type="hidden" name="guid" id="guid" />
                                    <button type="submit" class="btn btn-primary w-100" id="sbt">Add</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Delete Sidebar -->
        <div id="delete-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">Delete</h5>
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
                                <div class="column is-12 col-form">
                                    <div class="form-group">
                                        <label class="form-label">Type "DELETE" in Input Box  <span style="color: red;"> * </span></label>
                                        <input type="text" class="form-control" placeholder="DELETE" id="deletedata">
                                    </div>
                                </div>
                                <div class="column is-12 col-form">
                                    <input type="hidden" name="guid" id="guid" />
                                    <button type="submit" class="btn btn-danger w-100" id="delete">Delete</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>

    <script>
       let apipath = "{{ config('app.api_path') }}";
        var searchValue = ""; 
        $(document).ready(function() {
            $(".main-loading").hide();
            fetchUserroleData(page = 1, offset = 0, limit = pagelimit, filterData = "");
        });

        $("#searchs").on('input', function() {
            searchValue = $(this).val();  
            var filterData = {
               "search": searchValue
            };
            fetchUserroleData(page = 1, offset = 0, limit = pagelimit, filterData);
        });

        $(document).on("click", ".btn-add-user", function(){
            $(".error").html("");
        });

        $(document).on("click", ".opendelete", function() {
            $(".clear-input").val("");
        });

        $(document).on("click", "#btn-add-user", function() {
            $('#guid').val('');
            $(".error").html("");
            $('#role_name').val('');
            $('#add-users-sidebar').addClass('show');
            $('.theme-sidebar-title').html("Add User Role");
            $('#sbt').html("Add");
        });

        //Edit model
        $(document).on("click", "#openedit", function() {
            var guid = $(this).data("guid");
            $("#guid").val(guid);

            $(".error").html("");
            
            var role_name = $(this).data("role_name");
            $("#role_name").val(role_name);

            $('#sbt').html("Save changes");
            $('.theme-sidebar-title').html("Edit User Role");
            $('#add-users-sidebar').addClass('active');
        });


        // Add-Update User Role
        $("#add-users-sidebar form").submit(function (e) {
                  e.preventDefault();
              }).validate({
                  submitHandler: function (form) {

                var formData = new FormData(form);
                var guid = $('#guid').val();
                var url = '';
                var actionMessage = '';

                // Correct URL assignment
                if (guid != null && guid !== '') {
                    url = apipath + "/role/update";
                    actionMessage = 'User Role updated successfully!';
                } else {
                    url = apipath + "/role/create";
                    actionMessage = 'User Role added successfully!';
                }

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    dataType: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,

                    success: function (data) {
                        if (data.status == 200) {
                            $(".form-control").val("");
                            $("#sbt").html('Saving...').attr('disabled', true);
                            $('#add-users-sidebar').removeClass('active');

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: actionMessage,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                location.reload();
                            });

                        } else if (data.status == 409) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Duplicate Entry',
                                text: data.message,
                                showConfirmButton: true
                            });
                        } else {
                            notifyuser('error', 'An error occurred');
                        }
                    },

                    complete: function () {
                        $("#sbt").removeAttr("disabled");
                    },

                    error: function () {
                        notifyuser('error', 'An unexpected error occurred');
                    }
                });

                return false;
            }
        });

        //Get all Users Role
        function fetchUserroleData(page = 1, offset = 0, limit = pagelimit, filterData = "", searchs = "") {
            var formdata = {
                offset: offset,
                limit: limit,
            };

            formdata['offset'] = offset;
            formdata['limit'] = limit;

            if (filterData.searchs !== undefined && filterData.searchs !== "") {
                formdata['searchs'] = filterData.searchs;
            }

            $.ajax({
                type: 'POST',
                url: apipath + "/role/list",
                dataType: 'json',
                data: formdata,
                success: function(response) {
                    $('#handle-list-1').empty();

                    var totaldata = "";
                    if (response.status === 200 && response.count > 0) {
                        totaldata = response.count;
                        fetchedData = response.data;
                        
                        $.each(response.data, function(index, item) {
                            var srno = offset + 1;
                            var row = `<tr>
                            <td>
                                <div class="is-flex is-align-items-center is-gap-3">
                                    ${index + offset + 1}
                                </div>
                            </td>
                            <td><span class="tag tag-primary text-capitalize">${item.role_name ? item.role_name : '-'}</span></td>
                             <td>
                              <div class="theme-date-list">
                              ${getDateTab(item.created_at, 'Created At', extra = "")}
                                ${getDateTab(item.updated_at, 'Updated At', extra = "")} 
                            </div>
                        </td>
                            <td class="table-actions-wrapper">
                                <div class="table-actions">
                                    <a open-sidebar="edit-users-sidebar" id="openedit" data-guid="${item.guid}" data-role_name="${item.role_name}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"></path>
                                            <path d="M13.5 6.5l4 4"></path>
                                        </svg>
                                    </a>
                                    
                                    <a open-sidebar="delete-sidebar" class="opendelete" data-guid="${item.guid}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M4 7l16 0"></path>
                                            <path d="M10 11l0 6"></path>
                                            <path d="M14 11l0 6"></path>
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                            <path d="M9 7l1 -3h4l1 3"></path>
                                        </svg>
                                    </a>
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
                        <td colspan="5" style="text-align: center; class="text-center">No Data Found</td>
                    </tr>
                `);
            }
                },
                complete: function (){
                    $(".main-loading").hide();
                },
                error: function(err) {
                    console.error('Error fetching user data:', err);
                }
            });
        }

        $(document).on('click', '.opendelete', function(e) {
            e.preventDefault();
            var guid = $(this).data('guid');
            $('#guid').val(guid);
            $('.theme-sidebar-title').html("Delete User Role");
            $('#delete-sidebar').addClass('active');
        });


        $(document).on('click', '#delete', function(e) {
            e.preventDefault();
          
            var deleteInput = $('#deletedata').val().trim();

            if (deleteInput === "DELETE") {
                var guid = $('#guid').val();
                $("#delete").html('DELETING...').removeAttr("disabled");
                // AJAX call to delete data
                $.ajax({
                    type: 'POST',
                     url: apipath + "/role/delete", 
                    dataType: 'json',
                    data: {
                        guid: guid
                    },
                    success: function(response) {

                        $('#delete-sidebar').removeClass('active');
                        // setTimeout(() => {
                        //     $("#delete").html('Loading...').attr('disabled', true);
                        // }, 100);

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'User Role has been deleted successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    complete: function () {
                        $("#delete").removeAttr("disabled");
                    },
                    error: function(err) {
                        console.error('Error deleting data:', err);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'There was an error deleting the User. Please try again.',
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Input Required',
                    text: "Please type 'DELETE' in the input box to confirm deletion.",
                });
            }
        });

        $(document).on("click", ".custpagination", function() {
            var page = $(this).data('page');
            var offset = $(this).data('offset');
            var limit = $(this).data('limit');
            var filterData = {
                "search": searchValue
            }
            isloadmore = true;
            fetchUserroleData(page, offset, limit, filterData, "");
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
            fetchUserroleData(page, offset, limit, filterData, "");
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
            fetchUserroleData(page, offset, limit, filterData, "");
            $("#kt_scrolltop").trigger("click");
        });
    </script>
@endsection

