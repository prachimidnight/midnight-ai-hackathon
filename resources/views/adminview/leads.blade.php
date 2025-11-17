<?php
$page = 'Leads';
$parentname = 'Leads';
$pagename = 'Leads';
$pagetype = 'Leads';
?>
@extends('adminview/layout/master')
@section('body')
<style>
    #filter-sidebar {
        display: none;
    }

    #filter-sidebar.is-active {
        display: block;
    }
</style>

<body>
    <div class="theme-wrapper">
        <div class="theme-content">
            @php
            $userdata = Session::get('userdata');
            @endphp
            <div class="px-5 py-4">
                <div class="is-flex is-gap-4 is-align-items-center is-justify-content-space-between">
                    <div class="card-title">
                        <h1 class="fs-5 fw-600 lh-1">Leads</h1>
                        <ul class="breadcrumbs mt-1">
                            <li>
                                <a href="dashboard">Dashboard</a>
                            </li>
                            <li class="active">Leads</li>
                        </ul>
                    </div>
                    <div class="lead-filter-btn">
                        <div class="is-flex is-align-items-center is-justify-content-end is-gap-3">
                            <div class="form-group mb-0">
                                <input type="text" id="search" name="search" class="form-control"
                                    placeholder="Search">
                            </div>
                            <a class="btn btn-icon btn-outline btn-outline-primary" open-sidebar="filter-sidebar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-filter" width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z"></path>
                                </svg>
                            </a>
                        </div>
                        <div class="dropdown is-flex-shrink-0" id="sortDropdown">
                            <button class="lead-filter" id="sortButton" type="button" style="color: white; font-weight: 700; padding:11px 10px 7px 16px; ">
                                SORT <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-down" width="20" height="20" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M6 9l6 6l6 -6"></path>
                                </svg>
                            </button>
                            <div class="dropdown-menu" id="sortOptions" style="display: none; position: absolute; background: white; box-shadow: 0 8px 16px rgba(0,0,0,0.1);">
                                <a class="dropdown-item" href="#" data-sortby="created_at" data-sorttype="desc">New to Old</a>
                                <a class="dropdown-item" href="#" data-sortby="created_at" data-sorttype="asc">Old to New</a>
                            </div>
                        </div>
                        @if ($userdata && isset($userdata[0]) && isset($userdata[0]['role_id']) && $userdata[0]['role_id'] != 3)
                        <button style="color: #fff; font-weight: 700; padding:12px 18px 11px 18px;" id="exportBtn" class="lead-filter" type="button">EXPORT</button>
                        @endif
                    </div>
                </div>
                {{-- <div class="lead-filter">

                        </div> --}}
            </div>
        </div>
        <div class="px-5 mb-5">
            <div class="card">
                <div class="card-body">
                    {{-- <div class="lead-filter">
                                <div class="column is-2 col-form">
                                    <div class="form-group custom-select">

                                        <select name="project_id" class="form-control select" id="roledata">
                                            <option value="">Project</option>
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
                    <div class="text-nowrap theme-scrollbar-horizontal">
                        <table class="theme-table">
                            <thead>
                                <tr>
                                    <th class="th-with-dropdown active">NO</th>
                                    <th class="th-with-dropdown">NAME</th>
                                    <th class="th-with-dropdown">CONTACT</th>
                                    <th class="th-with-dropdown">LEAD PAGE SOURCE</th>
                                    <th class="th-with-dropdown">TOUCH POINT TYPE</th>
                                    <th class="th-with-dropdown">DEVELOPER NAME</th>
                                    <th class="th-with-dropdown">PROJECT NAME</th>
                                    <th class="th-with-dropdown">USOURCE</th>
                                    <th class="th-with-dropdown">UMEDIUM</th>
                                    <th class="th-with-dropdown">UCAMPAIGN</th>
                                    <th class="th-with-dropdown">TIMESTAMP</th>
                                    <th class="th-with-dropdown">OTHER UTM</th>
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

    <!-- Add City Sidebar -->
    <div id="add-users-sidebar" class="theme-sidebar theme-sidebar-sm">
        <div class="theme-sidebar-card">
            <div class="theme-sidebar-header">
                <h5 class="theme-sidebar-title">Add City</h5>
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
                                    <label class="form-label">First Name<span
                                            class="required-asterisk">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="form-control">
                                </div>
                            </div>
                            <div class="column is-12 col-form">
                                <div class="form-group">
                                    <label class="form-label">Last Name<span
                                            class="required-asterisk">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control">
                                </div>
                            </div>
                            <div class="column is-12 col-form">
                                <div class="form-group">
                                    <label class="form-label">Email<span
                                            class="required-asterisk">*</span></label>
                                    <input type="text" name="email" id="email" class="form-control">
                                </div>
                            </div>
                            <div class="column is-12 col-form">
                                <div class="form-group">
                                    <label class="form-label">Mobile No<span
                                            class="required-asterisk">*</span></label>
                                    <input type="text" name="contact_no" id="contact_no" minlength="8" maxlength="10" class="form-control">
                                </div>
                            </div>
                            <div class="column is-12 col-form">
                                <div class="form-group custom-select">
                                    <label class="form-label">Project<span class="required-asterisk">*</span></label>
                                    <select name="project_id" class="form-control select" id="roledata">
                                        <option value="">Project</option>
                                    </select>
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

    <?php /*/ ?>Sidebar Start<?php /*/ ?>
    <div id="filter-sidebar" class="theme-sidebar theme-sidebar-sm">
        <div class="theme-sidebar-card">
            <div class="theme-sidebar-header">
                <h5 class="theme-sidebar-title">Filter</h5>
                <div class="theme-sidebar-action">
                    <span class="close-sidebar" close-sidebar>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M18 6l-12 12" />
                            <path d="M6 6l12 12" />
                        </svg>
                    </span>
                </div>
            </div>
            <div class="theme-sidebar-detail">
                <form class="form">
                    <div class="theme-sidebar-content theme-scrollbar">
                        <div class="card">
                            <div class="columns is-gapless">
                                <div class="column is-multiline">
                                    <div class="bg-gray-200 px-4 py-2">
                                        <span class="fs-8 fw-500 gray-800">Select Date</span>
                                    </div>
                                    <div class="p-4">
                                        <div class="form-group">
                                            <label class="form-label">From Date</label>
                                            <input type="text" class="form-control flatpickr-date flatpickr-input" placeholder="DD-MM-YYYY" id="from_date" readonly="readonly">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">To Date</label>
                                            <input type="text" class="form-control flatpickr-date" id="to_date" placeholder="DD-MM-YYYY">
                                        </div>

                                    </div>
                                    @if ($userdata && isset($userdata[0]) && isset($userdata[0]['role_id']) && $userdata[0]['role_id'] != 3)
                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group custom-select">
                                            <label class="form-label">Developer <span
                                                    class="required-asterisk">*</span></label>
                                            <select class="form-control select developer_id" id="developer_id"
                                                name="developer_id" required>
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group custom-select">
                                            <label class="form-label">Project <span
                                                    class="required-asterisk">*</span></label>
                                            <select class="form-control select project_id" id="project_id"
                                                name="project_id" required>
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group custom-select">
                                            <label class="form-label">USOURCE <span
                                                    class="required-asterisk">*</span></label>
                                            <select class="form-control select" id="usource" name="usource" required>
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group custom-select">
                                            <label class="form-label">UMEDIUM <span
                                                    class="required-asterisk">*</span></label>
                                            <select class="form-control select" id="umedium" name="umedium" required>
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form p-4">
                                        <div class="form-group custom-select">
                                            <label class="form-label">UCAMPAIGN <span
                                                    class="required-asterisk">*</span></label>
                                            <select class="form-control select" id="ucampaign" name="ucampaign" required>
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="mt-5">
                            <button type="button" class="btn btn-primary w-100">Submit</button>


                            {{-- <a class="btn btn-primary w-100" href="#" onclick="filter()">Submit</a> --}}
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php /*/ ?>Sidebar End<?php /*/ ?>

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
                        <br class="columns is-multiline">
                        <div id="ucontent"></div></br>
                        <div id="uterm"></div><br>
                        <div id="ireferrer"></div><br>
                        <div id="ilandpage"></div><br>
                        <div id="visits"></div><br>
                        <div id="browser_name"></div><br>
                        <div id="browser_version"></div><br>
                        <div id="browser_platform"></div><br>
                        <div id="ip_address"></div>
                        <div class="column is-12 col-form">
                            <input type="hidden" name="guid" id="guid" />
                            {{-- <button type="submit" class="btn btn-danger w-100" id="delete">Delete</button> --}}
                        </div>
                    </div>
            </div>
            </form>
        </div>
    </div>
    </div>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.16.9/xlsx.full.min.js"></script>

<!-- HTML code remains unchanged -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('{{ apipath }}/getUniqueLeadFields', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 200) {
                    const {
                        usources,
                        umediums,
                        ucampaigns
                    } = data.data;

                    populateSelect('usource', usources);
                    populateSelect('umedium', umediums);
                    populateSelect('ucampaign', ucampaigns);
                }
            })
            .catch(error => {
                console.error('Error fetching lead fields:', error);
            });

        function populateSelect(selectId, items) {
            const selectElement = document.getElementById(selectId);
            items.forEach(item => {
                const option = document.createElement('option');
                option.value = item;
                option.textContent = item;
                selectElement.appendChild(option);
            });
        }
    });


    var searchValue = "";
    var sortBy = "";
    var sortType = "";
    var from_date = "";
    var to_date = "";
    var developerId = developer_id;
    var project_id = "";
    let lastSelectedDeveloper = '';
    $(document).ready(function() {
        $(".main-loading").hide();
        getalllist();
        getalldeveloper();
        getallproject()
        $("#search").on('keydown', function(e) {
            if (e.key === 'Enter') {
                var searchValue = $(this).val();
                var filterData = {
                    "search": searchValue
                };
                getalllist(page = 1, offset = 0, limit = pagelimit, filterData, sortBy, sortType, from_date, to_date, developer_id, project_id);
            }
        });


        $('[open-sidebar="filter-sidebar"]').on('click', function() {
            $('#filter-sidebar').addClass('is-active');
        });

        // Close the sidebar when the close button is clicked
        $('.close-sidebar').on('click', function() {
            closeSidebar();
        });

        // Filter function on form submission
        $('#filter-sidebar .btn-primary').on('click', function(e) {
            e.preventDefault(); // Prevent page reload
            filter();
        });

        // Close the sidebar when a filter is applied
        function closeSidebar() {
            $('#filter-sidebar').removeClass('is-active');
        }

        function filter() {
            const from_date = $('#from_date').val();
            const to_date = $('#to_date').val();
            const developer_id = $('#developer_id').val();
            const project_id = $('#project_id').val();
            const usource = $('#usource').val();
            const umedium = $('#umedium').val();
            const ucampaign = $('#ucampaign').val();


            getalllist(page = 1, offset = 0, limit = pagelimit, {
                "search": searchValue
            }, sortBy, sortType, from_date, to_date, developer_id, project_id, usource, umedium, ucampaign);
            closeSidebar();
        }

        //sorting logic
        $('#sortOptions .dropdown-item').on('click', function(e) {
            e.preventDefault();

            sortBy = $(this).data('sortby');
            sortType = $(this).data('sorttype');

            $('#sortOptions .dropdown-item').removeClass('is-active');
            $(this).addClass('is-active');

            getalllist(1, 0, pagelimit, {
                "search": searchValue
            }, sortBy, sortType, from_date, to_date, developer_id, project_id);

            $('#sortOptions').hide();
        });

    });

    document.addEventListener('DOMContentLoaded', function() {
        const exportBtn = document.getElementById('exportBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function() {
                exportDataToExcel();
            });
        }
    });

    function exportDataToExcel() {
        notifyuser('success', 'Data export successful');

        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "{{ apipath }}/getallleads",
            success: function(result) {
                if (result.status == 200 && result.count != 0) {

                    var data = result.data.map(item => {

                        var name = item.first_name + " " + item.last_name;
                        return {
                            'NAME': name || '-',
                            'EMAIL': item.email || '-',
                            'CONTACT NO': item.contact_no || '-',
                            'LEAD SOURCE': item.page_name || '-',
                            'USOURCE': item.usource || '-',
                            'UMEDIUM': item.umedium || '-',
                            'UCAMPAIGN': item.ucampaign || '-',
                            'UCONTENT': item.ucontent || '-',
                            'UTERM': item.uterm || '-',
                            'IREFERRER': item.ireferrer || '-',
                            'ILANDPAGE': item.ilandpage || '-',
                            'VISITS': item.visits || '-',
                            'BROWSER NAME': item.browser_name || '-',
                            'BROWSER VERSION': item.browser_version || '-',
                            'BROWSER PLATFORM': item.browser_platform || '-',
                            'IP ADDRESS': item.ip_address || '-',
                            'TIMESTAMP': item.created_at || '-',
                        };
                    });

                    var ws = XLSX.utils.json_to_sheet(data);
                    var wb = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(wb, ws, "Leads List");

                    XLSX.writeFile(wb, "Leads List.xlsx");
                } else {
                    notifyuser('error', 'No data available to export.');
                }
            },
            error: function() {
                notifyuser('error', 'An error occurred while fetching data.');
            }
        });
    }


    var developerId = developer_id;
    var roleId = parseInt(role_id, 10);

    function getalllist(page = 1, offset = 0, limit = pagelimit, filterData = "", sortby = "", sorttype = "", from_date = "", to_date = "", developer_id = "", project_id = "", usource = "", umedium = "", ucampaign = "") {
        $(".main-loading").show();

        var formdata = {
            offset: offset,
            limit: limit,
            sortby: sortby || sortBy,
            sorttype: sorttype || sortType,
            limit: limit,
            from_date: from_date,
            to_date: to_date,
            developer_id: developer_id,
            project_id: project_id,
            usource: usource,
            umedium: umedium,
            ucampaign: ucampaign,
        };

        const urlParams = new URLSearchParams(window.location.search);
        const created_at = urlParams.get('leads');
        if (created_at) formdata['created_at'] = created_at;
        // const usource = urlParams.get('usource || Unknown');
        // const umedium = urlParams.get('umedium || Unknown');
        // const ucampaign = urlParams.get('ucampaign || Unknown');
        const project = urlParams.get('project');
        const commercial = urlParams.get('commercial');
        if (commercial) formdata['commercial_id'] = commercial;
        const plot = urlParams.get('plot');
        if (plot) formdata['plot_id'] = plot;
        const weekend = urlParams.get('weekend');
        if (weekend) formdata['weekend_id'] = weekend;

        if (roleId === 3) {
            formdata.developer_id = developerId;
        }

        if (sortby && sorttype) {
            formdata['sortby'] = sortby;
            formdata['sorttype'] = sorttype;
        }
        if (filterData && filterData.search !== undefined && filterData.search !== "") {
            formdata['search'] = filterData.search;
        }

        if (created_at != '' && created_at != null && created_at != undefined) {
            formdata['created_at'] = created_at;
        }

        if (umedium != '' && umedium != null && umedium != undefined) {
            formdata['umedium'] = umedium;
        }

        if (ucampaign != '' && ucampaign != null && ucampaign != undefined) {
            formdata['ucampaign'] = ucampaign;
        }

        if (usource != '' && usource != null && usource != undefined) {
            formdata['usource'] = usource;
        }

        if (project != '' && project != null && project != undefined) {
            formdata['project_id'] = project;
        }

        if (plot != '' && plot != null && plot != undefined) {
            formdata['plot_id'] = plot;
        }

        if (commercial != '' && commercial != null && commercial != undefined) {
            formdata['commercial_id'] = commercial;
        }

        if (weekend != '' && weekend != null && weekend != undefined) {
            formdata['weekend_id'] = weekend;
        }
        if (from_date && new Date(from_date).getTime()) {
            formdata['from_date'] = from_date;
        }

        if (to_date && new Date(to_date).getTime()) {
            formdata['to_date'] = to_date;
        }

        if (project_id != '' && project_id != null && project_id != undefined) {
            formdata['project_id'] = project_id;
        }

        if (developer_id != '' && developer_id != null && developer_id != undefined) {
            formdata['developer_id'] = developer_id;
        }

        if (umedium != '' && umedium != null && umedium != undefined) {
            formdata['umedium'] = umedium;
        }

        if (ucampaign != '' && ucampaign != null && ucampaign != undefined) {
            formdata['ucampaign'] = ucampaign;
        }

        if (usource != '' && usource != null && usource != undefined) {
            formdata['usource'] = usource;
        }

        $.ajax({
            url: '{{ apipath }}/getallleads',
            type: 'POST',
            data: formdata,
            dataType: 'json',
            success: function(response) {
                $('#handle-list-1').empty();

                if (response.status === 200 && response.count > 0) {
                    var totaldata = response.count;
                    fetchedData = response.data;

                    $.each(response.data, function(index, item) {

                        var row = `<tr>
                            <td>
                                <div class="is-flex is-align-items-center is-gap-3">
                                    ${index + offset + 1}
                                </div>
                            </td>

                            <td>
                                    <div class="tag-rounded-wrapper">
                                        <div class="tag-rounded tag-rounded-gray">
                                            <span class="avatar avatar-md mw-unset">
                                                <span class="avatar avatar-md ">${getNameAvtarSingle(item?.first_name || '-')}</span>
                                            </span>
                                            <div>
                                                <b>${capitalizeFirstLetter(item.first_name)? capitalizeFirstLetter(item.first_name) : '-'} ${capitalizeFirstLetter(item.last_name) ? capitalizeFirstLetter(item.last_name) : '-'}</b>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                            <td>
                                    <div class="tag-list">
                                        <a href="${item.email ? `mailto:${item.email}` : '#'}" class="tag tag-with-icon tag-gray">
                                            <div class="tag-icon mr-2 pr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"></path>
                                                    <path d="M3 7l9 6l9 -6"></path>
                                                </svg>
                                            </div>
                                            ${item.email ? item.email : '-'}
                                        </a>
                                        <a href="${item.contact_no ? `tel:${item.contact_no}` : '#'}" class="tag tag-with-icon tag-gray">
                                            <div class="tag-icon mr-2 pr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-phone" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"></path>
                                                </svg>
                                            </div>
                                            +91 ${item.contact_no ? item.contact_no : '-'}
                                        </a>
                                    </div>
                                </td>

                                <td><span class="tag tag-primary text-capitalize">${item.page_name ? item.page_name : '-'}</span></td>
                                <td>
                                    ${
                                        item.touchpoint_type
                                        ? item.touchpoint_type
                                            .split(',')
                                            .map(tp => `<span class="tag tag-primary text-capitalize me-1 mb-1 d-inline-block">${tp.trim()}</span>`)
                                            .join('')
                                        : '<span class="tag tag-primary">-</span>'
                                    }
                                </td>
                            <td><span class="tag tag-info text-capitalize">${item.developer_name ? item.developer_name : '-'}</span></td>
                                <td><span class="tag tag-success text-capitalize">${item.property_title ? item.property_title : '-'}</span></td>
                                <td>${item.usource ? item.usource : '-'}</td>
                                <td>${item.umedium ? item.umedium : '-'}</td>
                                <td>${item.ucampaign ? item.ucampaign : '-'}</td>
                                <td>
                                    <div class="theme-date-list">
                                        ${getDateTab(item.created_at, 'Created At', extra = "")}
                                        ${getDateTab(item.updated_at, 'Updated At', extra = "")}
                                    </div>
                                </td>

                                <td class="table-actions-wrapper">
                                    <div class="table-actions">
                                        <a open-sidebar="delete-sidebar" class="opendelete" data-ucontent="${item.ucontent}" data-uterm="${item.uterm}" data-ireferrer="${item.ireferrer}" data-ilandpage="${item.ilandpage}" data-visits="${item.visits}" data-browser_name="${item.browser_name}" data-browser_version="${item.browser_version}" data-browser_platform="${item.browser_platform}" data-ip_address="${item.ip_address}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"
                                                viewBox="0 0 24 24"  fill="none"  stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round"  stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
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
                            <td colspan="10" style="text-align: center; class="text-center">No Data Found</td>
                        </tr>
                    `);
                }
            },
            complete: function() {
                $(".main-loading").hide();
            },
            error: function(error) {
                console.log("Error fetching designation data:", error);
            }
        });
    }

    $(document).on('click', '.opendelete', function(e) {
        e.preventDefault();

        // Get data attributes
        var ucontent = $(this).data('ucontent') || 'NA';
        var uterm = $(this).data('uterm') || 'NA';
        var ireferrer = $(this).data('ireferrer') || 'NA';
        var ilandpage = $(this).data('ilandpage') || 'NA';
        var visits = $(this).data('visits') || 'NA';
        var browser_name = $(this).data('browser_name') || 'NA';
        var browser_version = $(this).data('browser_version') || 'NA';
        var browser_platform = $(this).data('browser_platform') || 'NA';
        var ip_address = $(this).data('ip_address') || 'NA';

        // Append the values after the existing text (the labels)
        $('#ucontent').html('<strong>ucontent:</strong> ' + ucontent);
        $('#uterm').html('<strong>uterm:</strong> ' + uterm);
        $('#ireferrer').html('<strong>ireferrer:</strong> ' + ireferrer);
        $('#ilandpage').html('<strong>ilandpage:</strong> ' + ilandpage);
        $('#visits').html('<strong>visits:</strong> ' + visits);
        $('#browser_name').html('<strong>browser name:</strong> ' + browser_name);
        $('#browser_version').html('<strong>browser version:</strong> ' + browser_version);
        $('#browser_platform').html('<strong>browser platform:</strong> ' + browser_platform);
        $('#ip_address').html('<strong>ip address:</strong> ' + ip_address);

        // Set the sidebar title
        $('.theme-sidebar-title').html("Other UTM");

        // Activate the sidebar
        $('#delete-sidebar').addClass('active');
    });

    $(document).on("click", ".custpagination", function() {
        var page = $(this).data('page');
        var offset = $(this).data('offset');
        var limit = $(this).data('limit');
        isloadmore = true;
        getalllist(page, offset, limit, {
            "search": searchValue
        }, sortBy, sortType, from_date, to_date, developer_id, project_id);
        $("#kt_scrolltop").trigger("click");
    });

    $(document).on("click", ".btn_pagination_prev, .btn_pagination_next", function() {
        var page = $("ul.pagination li.active a").data("page");
        var offset = $("ul.pagination li.active a").data("offset");
        var limit = $("ul.pagination li.active a").data("limit");
        isloadmore = true;
        getalllist(page, offset, limit, {
            "search": searchValue
        }, sortBy, sortType, from_date, to_date, developer_id, project_id);
        $("#kt_scrolltop").trigger("click");
    });



    function getalldeveloper() {
        $.ajax({
            type: "POST",
            url: "{{ apipath }}/getalldeveloper",
            data: {},
            dataType: "json",
            success: function(result) {
                if (result.status === 200) {
                    let options = "<option value=''>Select Developer</option>";
                    $.each(result.data, function(i, item) {
                        options += `<option value="${item.developer_id}">${capitalizeFirstLetter(item.developer_name)}</option>`;
                    });
                    $("#developer_id").html(options);

                    $('#developer_id').select2({
                        placeholder: "Search Developer",
                        allowClear: true,
                        width: '100%'
                    });
                } else {
                    console.error("Error: " + result.message);
                }
            }
        });
    }

    function getallproject() {
        var formdata = {
            "developer_id": developerId
        };
        $.ajax({
            type: "POST",
            url: "{{ apipath }}/getallprojectlist",
            data: formdata,
            dataType: "json",
            success: function(result) {
                if (result.status === 200) {
                    let options = "<option value=''>Select Project</option>";
                    $.each(result.data, function(i, item) {
                        options += `<option value="${item.project_id}">${capitalizeFirstLetter(item.project_title)}</option>`;
                    });
                    $("#project_id").html(options);

                    $('#project_id').select2({
                        placeholder: "Search Project",
                        allowClear: true,
                        width: '100%'
                    });
                } else {
                    console.error("Error: " + result.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + error);
            }
        });
    }

    function capitalizeFirstLetter(string) {
        if (!string) return ''; // Handle empty strings
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
</script>
@endsection