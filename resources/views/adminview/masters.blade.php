<?php
$page = 'Masters';
$parentname = 'Masters';
$pagename = 'Masters';
$pagetype = 'Masters';
?>
@extends('adminview/layout/master')
@section('body')

    <body>
        <div class="theme-wrapper">
            <div class="theme-content">
                <div class="px-5 py-6">
                    <div class="is-flex is-gap-4 is-align-items-center is-justify-content-space-between">
                        <div class="card-title">
                            <h1 class="fs-5 fw-600 lh-1">Masters</h1>
                            <ul class="breadcrumbs mt-1">
                                <li>
                                    <a href="dashboard">Dashboard</a>
                                </li>
                                <li class="active">Masters</li>
                            </ul>
                        </div>

                        <div class="is-flex is-align-items-center is-justify-content-end is-gap-3">
                            <div class="is-flex is-align-items-center is-justify-content-end is-gap-3">
                                <div class="form-group mb-0">
                                  <input type="text" class="form-control" id="search-input" placeholder="Search">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-5 mb-5">
                    <div class="columns is-multiline">
                       
                        <div class="column col-master">
                            <div class="card master-card">
                                <div class="card-body">
                                    <a href="userrole">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                        <span>User Role</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="column col-master">
                            <div class="card master-card">
                                <div class="card-body">
                                    <a href="users">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                        </svg>
                                        <span>Users</span>
                                    </a>
                                </div>
                            </div>
                        </div> --}}

                    </div>
                </div>
            </div>
        </div>
    </body>

    <script>
        $(".main-loading").hide();
        $(document).ready(function () {
    // Search functionality
    $('#search-input').on('keyup', function () {
      var searchTerm = $(this).val().toLowerCase(); // Get the search term and convert it to lowercase

      // Iterate through each card
      $('.col-master').filter(function () {
        // Toggle the visibility based on whether the search term matches the card's text
        $(this).toggle($(this).text().toLowerCase().indexOf(searchTerm) > -1);
      });
    });
  });
    </script>
@endsection
