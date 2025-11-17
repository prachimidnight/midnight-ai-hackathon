<?php
$page = 'Add Developer';
$parentname = 'Add Developer';
$pagename = 'Add Developer';
$pagetype = 'Add Developer';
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
</style>

<body>
    <div class="theme-wrapper">
        <div class="theme-content">
            <div class="px-5 py-4">
                <div class="is-flex is-gap-4 is-align-items-center is-justify-content-space-between">
                    <div class="card-title">
                        <h1 class="fs-5 fw-600 lh-1">Add Developer</h1>
                        <ul class="breadcrumbs mt-1">
                            <li>
                                <a href="developers">Developer Details</a>
                            </li>
                            <li class="active highlight">Add Developer</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="px-5 mb-5">
                <div class="card">
                    <div class="card-body p-5">
                        <form id="addproject" class="form" novalidate>
                            <div class="mb-4">
                                <div class="columns is-multiline">

                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="columns is-multiline">
                                  
                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Collage Name <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="college_name"
                                                id="college_name" required>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">First Name(Team Leader) <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="first_name"
                                                id="first_name" required>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Last Name (Team Leader)<span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="last_name"
                                                id="last_name" required>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Team Name<span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="team_name"
                                                id="team_name" required readonly>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label"> Email <span
                                                class="required-asterisk">*</span></label>
                                            <input type="email" class="form-control" name="email"
                                                id="email" required >
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Mobile No <span
                                                    class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="phone_no"
                                                id="phone_no" minlength="10" maxlength="15" oninput="validateInput(this)" >
                                        </div>
                                    </div>


                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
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

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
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
                                    </div>

                                    <div class="is-flex is-flex-wrap-wrap is-gap-3 pt-5 pl-3">
                                        <button id="btn-add-project" class="btn btn-primary">Add </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/notyf/notyf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

 <script>
      $(document).ready(function() {
          $(".main-loading").hide();
      });
    </script>
@endsection
