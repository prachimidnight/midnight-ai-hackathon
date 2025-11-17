

<?php
$page = 'Teams';
$parentname = 'Teams';
$pagename = 'Teams';
$pagetype = 'Teams';
?>
@extends('adminview/layout/master')
@section('body')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf/notyf.min.css">

    <body>
        <div class="theme-wrapper">
            <div class="theme-content">
                <div class="px-5 py-4">
                    <div class="is-flex is-gap-4 is-align-items-center is-justify-content-space-between">
                        <div class="card-title">
                            <h1 class="fs-5 fw-600 lh-1">Teams</h1>
                            <ul class="breadcrumbs mt-1">
                                <li>
                                    <a href="dashboard">Dashboard</a>
                                </li>
                                <li class="active">Teams</li>
                            </ul>
                        </div>
                        <div class="is-flex is-align-items-center is-justify-content-end is-gap-3">
                            <div class="form-group mb-0">
                                <input type="text" id="search" name="search" class="form-control"
                                    placeholder="Search">
                            </div>
                            {{-- <a class="btn btn-primary btn-add-user" id="btn-add-user" open-sidebar="add-users-sidebar"
                                href="add-team">Add</a> --}}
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
                                            <th class="th-with-dropdown">Collage Name
                                                <div class="table-filter">

                                                </div>
                                            </th>
                                             <th class="th-with-dropdown">Team Name
                                                <div class="table-filter">

                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Team Leader Name
                                                <div class="table-filter">

                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Contact Details
                                                <div class="table-filter">
                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Team Member Names
                                                <div class="table-filter">

                                                </div>
                                            </th>
                                            <th class="th-with-dropdown">Project Idea PDF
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
                                        <tr>
                                            <!--dynamically data -->
                                        </tr>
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

       <!-- Sidebar -->
        <div id="add-users-sidebar" class="theme-sidebar theme-sidebar-sm">
            <div class="theme-sidebar-card">
                <div class="theme-sidebar-header">
                    <h5 class="theme-sidebar-title">Add Country</h5>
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
                                 <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Collage Name <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="college_name"
                                                id="college_name" required>
                                        </div>
                                    </div>


                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">First Name(Team Leader) <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="first_name"
                                                id="first_name" required>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Last Name (Team Leader)<span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="last_name"
                                                id="last_name" required>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Team Name<span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="team_name"
                                                id="team_name" required>
                                        </div>
                                    </div>
                                    
                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Team Members (Max 5)</label>
                                            <div id="team-members-container"></div>
                                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-team-member">+ Add Member</button>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label"> Email <span
                                                class="required-asterisk">*</span></label>
                                            <input type="email" class="form-control" name="email"
                                                id="email" required >
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Mobile No <span
                                                    class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="phone_no"
                                                id="phone_no" minlength="10" maxlength="15" oninput="validateInput(this)" >
                                        </div>
                                    </div>


                                    {{-- <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Password <span class="required-asterisk">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control password-field" name="password" id="password" required >
                                                <span class="input-group-text" onclick="togglePassword(this)">
                                                    <svg class="icon icon-tabler-eye-off toggle-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                        <path stroke="none" d="M0 0h24v24H0z" />
                                                        <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                                        <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                                                        <path d="M3 3l18 18" />
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Confirm Password <span class="required-asterisk">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control password-field" name="confirm_password" id="new_password_confirmation" required>
                                                <span class="input-group-text" onclick="togglePassword(this)">
                                                    <svg class="icon icon-tabler-eye-off toggle-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                                        <path stroke="none" d="M0 0h24v24H0z" />
                                                        <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                                        <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                                                        <path d="M3 3l18 18" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <span class="error" id="password-match-message"></span>
                                        </div>
                                    </div> --}}

                                <div class="column is-12 col-form">
                                   <input type="hidden" name="student_id" id="student_id" />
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
                                        <label class="form-label">Type "DELETE" in Input Box <span style="color: red;"> *
                                            </span></label>

                                        <input type="text" class="form-control" placeholder="DELETE" id="deletedata">
                                    </div>
                                </div>
                                <div class="column is-12 col-form">
                                   <input type="hidden" name="role_id" id="role_id" value="2" />
                                    <input type="hidden" name="student_id" id="student_id" />
                                    <button type="submit" class="btn btn-danger w-100" id="delete">Delete</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </body>
    <!-- HTML code remains unchanged -->
  <script>
      let apipath = "{{ config('app.api_path') }}";
      $("#search").on('keypress', function(e) {
          if (e.which == 13) { 
              e.preventDefault(); 
              var searchValue = $(this).val().trim();
              getalllteams(1, 0, pagelimit, searchValue); 
          }
      });

      $(document).ready(function() {
          $(".main-loading").hide();
          getalllteams();

           $(document).on('click', '#add-team-member', function() {
              const container = $('#team-members-container');
              const currentCount = container.find('.team-member-input').length;

              if (currentCount >= 5) {
                  Swal.fire({
                      icon: 'warning',
                      title: 'Limit Reached',
                      text: 'You can only add up to 5 team members.'
                  });
                  return;
              }

              const newInput = `
                  <div class="input-group mb-2 team-member-input">
                      <input type="text" class="form-control team-member-name" placeholder="Member ${currentCount + 1} name" />
                      <button type="button" class="btn btn-outline-danger remove-member">×</button>
                  </div>`;
              container.append(newInput);
          });

          // Remove team member input
          $(document).on('click', '.remove-member', function() {
                  $(this).closest('.team-member-input').remove();
              });
          });

    $(document).on("click", "#openedit", function() {
        function normalizeMembers(members) {
            try {
                if (!members) return [];

                if (Array.isArray(members)) {
                    return members.flatMap(v => normalizeMembers(v));
                }
                if (typeof members === "string") {
                    let m = members.trim();

                    if (m.startsWith("[") && m.endsWith("]")) {
                        return JSON.parse(m).flatMap(v => normalizeMembers(v));
                    }
                    return m.split(",").map(v => v.trim()).filter(v => v);
                }

            } catch (e) {
                console.error("Normalize error:", e);
            }

            return [];
        }

    let teamMembers = normalizeMembers($(this).data("team_members"));

    // --- Populate form fields ---
    $("#student_id").val($(this).data("student_id"));
    $("#college_name").val($(this).data("college_name"));
    $("#first_name").val($(this).data("first_name"));
    $("#last_name").val($(this).data("last_name"));
    $("#team_name").val($(this).data("team_name"));
    $("#email").val($(this).data("email"));
    $("#phone_no").val($(this).data("phone_no"));

    const container = $('#team-members-container');
    container.html('');
    if (Array.isArray(teamMembers) && teamMembers.length > 0) {
        teamMembers.forEach((member, i) => {
            const newInput = `
                <div class="input-group mb-2 team-member-input">
                    <input type="text" class="form-control team-member-name" value="${member}" placeholder="Member ${i + 1} name" />
                    <button type="button" class="btn btn-outline-danger remove-member">×</button>
                </div>`;
            container.append(newInput);
        });
    } else {
        container.append(`
            <div class="input-group mb-2 team-member-input">
                <input type="text" class="form-control team-member-name" placeholder="Member 1 name" />
                <button type="button" class="btn btn-outline-danger remove-member">×</button>
            </div>`);
    }

    // --- Update modal labels and open sidebar ---
    $('#sbt').html("Save changes");
    $('.theme-sidebar-title').html("Edit Team");
    $('#add-users-sidebar').addClass('active');
    });


      
     
      $(document).on('click', '#sbt', function (e) {
          e.preventDefault();

          var student_id = $('#student_id').val(); 
          var college_name = $('#college_name').val().trim();
          var first_name = $('#first_name').val().trim();
          var last_name = $('#last_name').val().trim();
          var team_name = $('#team_name').val().trim();
          var email = $('#email').val().trim();
          var phone_no = $('#phone_no').val().trim();
          // Collect team members
          var team_members = [];
          $('.team-member-name').each(function() {
              const val = $(this).val().trim();
              if (val) team_members.push(val);
          });

          var project_file = $('#project_file')[0]?.files[0]; 

          if (!student_id) {
              Swal.fire({
                  icon: 'warning',
                  title: 'Missing ID',
                  text: 'Student ID is missing for update operation.',
              });
              return;
          }

          if (!college_name || !first_name || !last_name || !email) {
              Swal.fire({
                  icon: 'warning',
                  title: 'Required Fields Missing',
                  text: 'Please fill all the mandatory fields marked with *',
              });
              return;
          }

          var formData = new FormData();
          formData.append('student_id', student_id);
          formData.append('college_name', college_name);
          formData.append('first_name', first_name);
          formData.append('last_name', last_name);
          formData.append('team_name', team_name);
          formData.append('email', email);
          formData.append('phone_no', phone_no);
          formData.append('team_members', JSON.stringify(team_members));
          if (project_file) formData.append('project_file', project_file);

          $('#sbt').prop('disabled', true).html('Saving...');

          $.ajax({
              type: "POST",
              url: apipath + "/hackathon/updateteam",
              data: formData,
              dataType: "json",
              processData: false,
              contentType: false,
              success: function (response) {
                  if (response.status === 200) {
                      Swal.fire({
                          icon: 'success',
                          title: 'Updated!',
                          text: 'Team details have been updated successfully.',
                          timer: 2000,
                          showConfirmButton: false
                      });

                      $('#add-users-sidebar').removeClass('active');
                      getalllteams(); 
                  } else {
                      Swal.fire({
                          icon: 'error',
                          title: 'Update Failed',
                          text: response.message || 'Something went wrong. Please try again.'
                      });
                  }
              },
              error: function (xhr, status, error) {
                  console.error('Error updating team:', error);
                  Swal.fire({
                      icon: 'error',
                      title: 'Error!',
                      text: 'There was an issue updating the record. Please try again later.'
                  });
              },
              complete: function () {
                  $('#sbt').prop('disabled', false).html('Save changes');
              }
          });
      });

      function getalllteams(page = 1, offset = 0, limit = pagelimit, search = "") {
          $(".theme-loader").show();
          var formdata = {
            role_id: 2
          };

          formdata["offset"] = offset;
          formdata["limit"] = limit;

         if (search != '' && search != null && search != undefined) {
            formdata['search'] = search;
          }
          $.ajax({
              type: "POST",
              dataType: 'json',
              url: apipath + "/hackathon/getallteams", 
              data: formdata,
              success: function(result) {
                  var totaldata = "";
                  const $tbody = $("#handle-list-1"); 

                  if (result.status === 200 && result.data.length > 0 && result.count !== 0) {
                      var totaldata = result.count;
                      let titleElement = document.querySelector(".active");
                      if (titleElement) {
                          titleElement.innerHTML = `Order (${totaldata})`; 
                      }
                    
                      $tbody.html(""); 
                      var srno = (page - 1) * limit + 1;

                      $.each(result.data, function(i, item) {
                        let teamMembersArray = [];

                        if (item.team_members) {
                            try {
                                let members = item.team_members;

                                // Case A: API returns ["[\"a\",\"b\"]"]
                                if (Array.isArray(members) && members.length === 1 && typeof members[0] === "string" && members[0].startsWith("[")) {
                                    members = JSON.parse(members[0]); 
                                }

                                // Case B: API returns proper array ["a","b"]
                                if (Array.isArray(members)) {
                                    teamMembersArray = members.map(v => String(v).trim()).filter(v => v);
                                }

                                // Case C: Stringified array "[\"a\",\"b\"]"
                                else if (typeof members === "string" && members.startsWith("[") && members.endsWith("]")) {
                                    teamMembersArray = JSON.parse(members).map(v => String(v).trim()).filter(v => v);
                                }

                                // Case D: Comma separated "a,b,c"
                                else if (typeof members === "string") {
                                    teamMembersArray = members.split(',')
                                        .map(v => v.trim())
                                        .filter(v => v);
                                }

                            } catch (err) {
                                console.error("Team Member Parse Error:", err);
                                teamMembersArray = [];
                            }
                        }

                          let teamMembersHtml = "";

                          if (Array.isArray(teamMembersArray) && teamMembersArray.length > 0) {
                              teamMembersHtml = teamMembersArray
                                  .map(member => {
                                      const memberString = String(member || '').trim();
                                      const cleanMember = memberString.replace(/\/$/, '');
                                      return `<span class="tag tag-secondary text-capitalize">${cleanMember}</span>`;
                                  })
                                  .join('');
                          } else {
                              teamMembersHtml = `<span class="text-muted">-</span>`;
                          }

                    
                          var row = ` 
                              <tr>
                                  <td><div class="is-flex is-align-items-center is-gap-3">${srno}</div></td>
                                  
                                  <td><span class="tag tag-primary text-capitalize">${item.college_name ? item.college_name : '-'}</span></td>
                                  <td><span class="tag tag-primary text-capitalize">${item.team_name ? item.team_name : '-'}</span></td>
                                  <td><span class="text-capitalize">${item.first_name ? item.first_name : '-'} ${item.last_name ? item.last_name : ''}</span></td>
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
                                    <a href="mailto:${item.email ? item.email : '#'}">${item.email ? item.email : '-'}</a>
                                    </span>

                                        <span class="tag tag-with-icon tag-gray">
                                            <div class="tag-icon mr-2 pr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-phone" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"></path>
                                                </svg>
                                            </div>
                                        ${item.phone_no ? item.phone_no : '-'}
                                        </span>
                                    </div>
                              </td>
                                  
                                  <td><div class="tag-list">${teamMembersHtml}</div></td>
                                  
                                  <td>
                                      ${item.project_file_url ? 
                                          `<a href="${item.project_file_url}" target="_blank" class="tag tag-info">
                                              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                              View PDF
                                          </a>` : '-'
                                      }
                                  </td>
                                  
                                  <td>
                                      <div class="theme-date-list">
                                          ${typeof getDateTab !== 'undefined' ? getDateTab(item.created_at, 'Created At', extra = "") : item.created_at}
                                          ${item.created_at !== item.updated_at && typeof getDateTab !== 'undefined' ? getDateTab(item.updated_at, 'Updated At', extra = "") : ''}
                                      </div>
                                  </td>
                                  
                                  <td class="text-center">
                                      <div class="table-actions">
                                         <a 
                                         open-sidebar="edit-users-sidebar" id="openedit"
                                          data-guid="${item.guid}"
                                          data-student_id="${item.student_id}"
                                          data-college_name="${item.college_name}"
                                          data-first_name="${item.first_name}"
                                          data-last_name="${item.last_name}"
                                          data-team_name="${item.team_name}"
                                          data-email="${item.email}"
                                          data-phone_no="${item.phone_no}"
                                          data-team_members='${JSON.stringify(teamMembersArray)}'>

                                              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                  <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                  <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"></path>
                                                  <path d="M13.5 6.5l4 4"></path>
                                              </svg>
                                          </a>
                                          <a open-sidebar="delete-sidebar" class="opendelete" data-guid="${item.guid}" data-student_id="${item.student_id}">
                                              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                  <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                  <path d="M4 7l16 0"></path>
                                                  <path d="M10 11l0 6"></path>
                                                  <path d="M14 11l0 6"></path>
                                                  <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                                  <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                              </svg>
                                          </a>
                                      </div>
                                  </td>
                              </tr>`;
                          // --- End of Row Generation ---

                          $tbody.append(row);
                          srno++;
                      });
                      $(".box-pagination").removeClass('d-none');
                      setTimeout(function() {
                        
                          if (typeof pagination !== 'undefined') {
                              pagination("pagination", totaldata, page, limit);
                          }
                      }, 50);
                  } else {
                      $tbody.html("");
                     
                      var row = "<tr><td style='text-align:center;' class='fw-500' colspan='8'>No Data Found</td></tr>"; 
                      $tbody.append(row);
                      $(".box-pagination").addClass('d-none');
                  }
              },
              error: function(request, status, error) {
                
              },
              complete: function() {
                  $(".theme-loader").hide();
                  document.querySelectorAll('[data-toggle="dropdown"]').forEach(button => {                
                  });

                  document.addEventListener('click', function(e) {
                  });
              }
          });
      }

      $(document).on('click', '.opendelete', function(e) {
          e.preventDefault();
          var student_id = $(this).data('student_id');
          $('#student_id').val(student_id);
          $('.theme-sidebar-title').html("Delete Developer");
          $('#delete-sidebar').addClass('active');
      });

      $(document).on("click", ".opendelete", function() {
        $(".clear-input").val("");
      });

      $(document).on('click', '#delete', function(e) {
          e.preventDefault();

          var deleteInput = $('#deletedata').val().trim();

          if (deleteInput === "DELETE") {
              var student_id = $('#student_id').val();

              $(this).prop('disabled', true).text('Deleting...');
              
              $.ajax({
                  type: 'POST',
                  url: apipath + "/hackathon/delete", 
                  dataType: 'json',
                  data: {
                      student_id: student_id
                  },
                  success: function(response) {
                      $('#delete-sidebar').removeClass('active');

                      Swal.fire({
                          icon: 'success',
                          title: 'Deleted!',
                          text: 'Developer has been deleted successfully.',
                          timer: 2000,
                          showConfirmButton: false
                      }).then(() => {
                          location.reload();
                      });
                  },
                  error: function(err) {
                      console.error('Error deleting data:', err);
                      Swal.fire({
                          icon: 'error',
                          title: 'Error!',
                          text: 'There was an error deleting the Developer. Please try again.',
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
  </script>
@endsection
