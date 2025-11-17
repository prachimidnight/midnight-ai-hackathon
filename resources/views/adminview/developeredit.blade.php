<?php
$page = 'Edit Developer';
$parentname = 'Edit Developer';
$pagename = 'Edit Developer';
$pagetype = 'Edit Developer';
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
                        <h1 class="fs-5 fw-600 lh-1">Developer Details</h1>
                        <ul class="breadcrumbs mt-1">
                            <li>
                                <a href="developers">Developers</a>
                            </li>
                            <li class="active highlight">Developer Details</li>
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

                                    {{-- <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                            <div class="form-group custom-file">
                                                <label for="developer_logo" class="form-label">Developer Logo
                                                </label>
                                                <div class="input-group file-upload"
                                                    onclick="document.getElementById('developer_logo').click()">
                                                    <span class="form-control file-upload-name">Upload</span>
                                                    <input type="file" name="developer_logo" id="developer_logo"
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
                                        </div> --}}

                                    <div class="column is-12-mobile is-12-tablet is-2-desktop is-2-widescreen col-form">
                                        <div class="form-group custom-file">
                                            <label for="developer_logo" class="form-label">Developer Logo<span class="required-asterisk">*</span>
                                            </label>
                                            <div class="upload-main">
                                                <div class="slim slims" id="mySlim"
                                                    data-label="Drop Your Developer Logo"
                                                    data-size="1024,1024"
                                                    data-ratio="4:3"
                                                    style="width: 100%; height: 100%; overflow: hidden; border-radius: 0%; margin-left: 10px;">
                                                    <input type="file" name="developer_logo[]" id="developer_logo" required />
                                                </div>
                                                <span id="developer_logo_error" class="error" style="display: none; margin-left: 10px;">Developer logo is required.</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer Name <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="developer_name"
                                                id="developer_name" required>
                                        </div>
                                    </div>
                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer Slug <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="developer_slug"
                                                id="developer_slug" required readonly>
                                        </div>
                                    </div>


                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer Email <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="developer_email"
                                                id="developer_email" required>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer Mobile No <span
                                                    class="required-asterisk"></span></label>
                                            <input type="intger" class="form-control" name="developer_mobile"
                                                id="developer_mobile" minlength="10" maxlength="10" oninput="validateInput(this)">
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer WhatsApp No <span
                                                    class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="developer_wp"
                                                id="developer_wp" minlength="10" maxlength="10" oninput="validateInput(this)">
                                        </div>
                                    </div>


                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="field mt-5">
                                            <label class="checkbox">
                                                <input type="checkbox" id="is_whatsapp" name="is_whatsapp"> Same as WhatsApp
                                                Number
                                            </label>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group custom-select">
                                            <label class="form-label">Featured Developer <span class="required-asterisk"></span></label>
                                            <select class="form-control select is_developer" id="is_developer" name="is_developer">
                                                <option value="">Select</option> <!-- Default option -->
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">No Of Project Delivered <span
                                                    class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="no_of_project_delivered"
                                                id="no_of_project_delivered">
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Establishment Year<span
                                                    class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="establishment_year"
                                                id="establishment_year">
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer Website <span
                                                    class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="developer_website"
                                                id="developer_website" required>
                                        </div>
                                    </div>


                                    <div class="column is-12-mobile is-12-tablet is-4-desktop is-4-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Pincode <span class="required-asterisk"></span></label>
                                            <select class="form-control select pincode_id" id="pincode_id" name="pincode_id">
                                                <option value="">Select Pincode</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="column is-12-mobile is-12-tablet is-4-desktop is-4-widescreen col-form">
                                        <div class="form-group custom-select">
                                            <label class="form-label">Area <span class="required-asterisk"></span></label>
                                            <select class="form-control select area_id" id="area_id" name="area_id">
                                                <option value="">Select Area</option> <!-- Default option -->
                                            </select>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-4-desktop is-4-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">City <span class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="city" id="city" readonly>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">State <span class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="state" id="state" readonly>
                                        </div>
                                    </div>

                                    <div class="column is-12-mobile is-12-tablet is-6-desktop is-6-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Country <span class="required-asterisk"></span></label>
                                            <input type="text" class="form-control" name="country" id="country" readonly>
                                        </div>
                                    </div>


                                    <div class="column is-12-mobile is-12-tablet is-12-desktop is-12-widescreen col-form">
                                        <div class="form-group">
                                            <label class="form-label">Developer Address <span class="required-asterisk"></span></label>
                                            <textarea class="form-control" name="developer_address" id="developer_address" rows="4"></textarea>
                                        </div>
                                    </div>


                                    <div class="is-flex is-flex-wrap-wrap is-gap-3 pt-5 pl-3">
                                        <input type="hidden" name="guid" id="guid" />
                                        <button id="btn-add-project" class="btn btn-primary">Save Changes </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
</body>

<script src="https://cdn.ckeditor.com/4.24.0-lts/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/notyf/notyf.min.js"></script>

<script type="text/javascript">
    function initMap() {
        var latitude = 21.7645;
        (".form-control").val("");
        var longitude = 72.1519;
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                latitude = position.coords.latitude;
                longitude = position.coords.longitude;
                createMap(latitude, longitude);
            }, function() {
                createMap(latitude, longitude);
            });
        } else {
            createMap(latitude, longitude);
        }
    }

    let debounceTimer;
    document.addEventListener('DOMContentLoaded', function() {
        const projectTitle = document.getElementById('developer_name');
        const projectSlug = document.getElementById('developer_slug');

        function slugify(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-')
                .replace(/^-+/, '')
                .replace(/-+$/, '');
        }

        projectTitle.addEventListener('input', function() {
            const titleValue = projectTitle.value;
            projectSlug.value = slugify(titleValue);
        });
    });

    document.addEventListener("DOMContentLoaded", function() {

        var isWhatsAppCheckbox = document.getElementById("is_whatsapp");
        var developerMobileInput = document.getElementById("developer_mobile");
        var developerWpInput = document.getElementById("developer_wp");

        isWhatsAppCheckbox.addEventListener("change", function() {
            if (this.checked) {
                // Copy mobile number to WhatsApp number field and make it readonly
                developerWpInput.value = developerMobileInput.value;
                developerWpInput.setAttribute("readonly", true);
            } else {
                // Clear WhatsApp number field and remove readonly
                developerWpInput.value = "";
                developerWpInput.removeAttribute("readonly");
            }
        });

        // Update WhatsApp number when mobile number changes (if checkbox is checked)
        developerMobileInput.addEventListener("input", function() {
            if (isWhatsAppCheckbox.checked) {
                developerWpInput.value = this.value;
            }
        });
    });

    $(document).ready(function() {

        $(".main-loading").hide();
        const urlParams = new URLSearchParams(window.location.search);
        const developer_id = urlParams.get('developer_id');
        const guid = urlParams.get('guid');
        fetchPincodes();
        if (guid) {
            getalllist(guid);
        } else {
            console.error("Developer ID or GUID not found in the URL");
        }

        function removeErrorOnInputChange(className) {
            $(document).on('change', className, function() {
                $(this).siblings('.error').remove();
            });
        }

        removeErrorOnInputChange('.pincode_id');
        removeErrorOnInputChange('.area_id');

        document.getElementById('developer_logo').addEventListener('change', function() {
            const filename = this.files[0] ? this.files[0].name : 'Upload';
            document.querySelector('.file-upload-name').textContent = filename;
        });


    });

    const notyf = new Notyf();
    $("#addproject").submit(function(e) {
        e.preventDefault();
    }).validate({
        submitHandler: function(form) {
            var formData = new FormData(form);

            $("#btn-add-project").html('Saving Changes...').attr("disabled", true);
            const urlParams = new URLSearchParams(window.location.search);
            const guid = urlParams.get('guid');

            if (guid) {
                formData.append('guid', guid);
            } else {
                console.error('GUID missing');
                return false; // Stop execution if guid is missing
            }

            var url = "{{ apipath }}/updatedeveloper";

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.status == 200) {
                        $(".main-loading").hide();
                        getalllist(guid);
                        notifyuser('success', 'Developer Updated Successfully');
                        setTimeout(function() {
                            window.location.replace("{{ URL::asset('developers') }}");
                        }, 500);
                    } else {
                        notifyuser('error', data.error || 'An error occurred');
                    }
                },
                complete: function() {
                    $(".main-loading").show();
                    $("#btn-add-project").text('Save Changes').attr('disabled', false);
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    $(".main-loading").hide();
                    console.error('Error occurred: ', thrownError);
                }
            });

            return false;
        }
    });


    function getFilenameFromUrl(url) {
        return url.split('/').pop(); // Extracts the file name from the URL
    }

    function getalllist(guid) {
        var formdata = {};

        if (guid != undefined && guid != null) {
            formdata['guid'] = guid;
        }

        if (developer_id != undefined && developer_id != null) {
            formdata['developer_id'] = developer_id;
        }

        $(".main-loading").show();

        $.ajax({
            type: "POST",
            url: "{{ apipath }}/getalldeveloper",
            data: formdata,
            dataType: "json",
            success: function(result) {
                $(".main-loading").hide();
                if (result.status == 200) {
                    $(".theme-table tbody").html("");
                    $.each(result.data, function(i, item) {
                        // if (item.developer_logo) {
                        //     const filename = getFilenameFromUrl(item.developer_logo);
                        //     $(".file-upload-name").text(filename); // Show file name
                        // }

                        var imageUrl = item.developer_logo;

                        if (imageUrl) {
                            var cropper = Slim.find(document.getElementById('mySlim')); // Find existing Slim instance

                            if (cropper) {
                                // Load image into Slim cropper
                                cropper.load(imageUrl, function(error, data) {
                                    if (error) {
                                        console.error("Error loading image: ", error);
                                    } else {
                                        console.log("Image loaded successfully.");
                                    }
                                });
                            } else {
                                console.error("Slim instance not found.");
                            }
                        } else {
                            console.error("No image URL provided.");
                        }

                        if (item.developer_name != undefined && item.developer_name != "") {
                            $("#developer_name").val(item.developer_name);
                        }

                        if (item.developer_slug != undefined && item.developer_slug != "") {
                            $("#developer_slug").val(item.developer_slug);
                        }

                        if (item.developer_email != undefined && item.developer_email != "") {
                            $("#developer_email").val(item.developer_email);
                        }

                        if (item.developer_mobile != undefined && item.developer_mobile != "") {
                            $("#developer_mobile").val(item.developer_mobile);
                        }

                        if (item.developer_wp != undefined && item.developer_wp != "") {
                            $("#developer_wp").val(item.developer_wp);
                        }

                        if (item.is_whatsapp != undefined && item.is_whatsapp != "") {
                            $("#is_whatsapp").val(item.is_whatsapp);
                        }

                        if (item.developer_website != undefined && item.developer_website != "") {
                            $("#developer_website").val(item.developer_website);
                        }

                        if (item.no_of_project_delivered != undefined && item.no_of_project_delivered != "") {
                            $("#no_of_project_delivered").val(item.no_of_project_delivered);
                        }

                        if (item.establishment_year != undefined && item.establishment_year != "") {
                            $("#establishment_year").val(item.establishment_year);
                        }

                        setTimeout(() => {
                            if (item.pincode_id != undefined && item.pincode_id != "") {
                                $("#pincode_id").val(item.pincode_id).trigger('change');
                            }
                            if (item.is_developer !== undefined && item.is_developer !== null && item.is_developer !== "") {
                                $("#is_developer").val(item.is_developer.toString()).trigger('change');
                            }

                        }, 1000);

                        // setTimeout(() => {
                        //     if (item.area_id != undefined && item.area_id != "") {
                        //         $("#area_id").val(item.area_id).trigger('change');
                        //     }
                        // }, 3000);

                        setTimeout(() => {
                            var areaDropdown = $("#area_id");
                            var areaInterval = setInterval(function() {
                                if (areaDropdown.find('option').length > 1) {
                                    clearInterval(areaInterval);
                                    if (item.area_id != undefined && item.area_id != "") {
                                        areaDropdown.val(item.area_id).trigger('change');
                                    }
                                }
                            }, 500);
                        }, 1500);

                        if (item.city != undefined && item.city != "") {
                            $("#city").val(item.city);
                        }

                        if (item.state != undefined && item.state != "") {
                            $("#state").val(item.state);
                        }

                        if (item.country != undefined && item.country != "") {
                            $("#country").val(item.country);
                        }

                        if (item.developer_address != undefined && item.developer_address != "") {
                            $("#developer_address").val(item.developer_address);
                        }

                        // Add these fields
                        if (item.created_at != undefined && item.created_at != "") {
                            $("#created_at").text(item.created_at);
                        }

                        if (item.updated_at != undefined && item.updated_at != "") {
                            $("#updated_at").text(item.updated_at);
                        }

                        if (item.created_by != undefined && item.created_by != "") {
                            $("#created_by").val(item.created_by);
                        }

                        if (item.updated_by != undefined && item.updated_by != "") {
                            $("#updated_by").val(item.updated_by);
                        }

                        if (item.guid != undefined && item.guid != "") {
                            $("#guid").val(item.guid);
                        }

                    });
                }
            },
            complete: function() {
                $(".main-loading").hide();
            }
        });
    }


    function fetchPincodes(selectedPincodeId = null, seletedAreaId = null) {
        $(".main-loading").show();
        $.ajax({
            url: '{{ apipath }}/getallpin',
            type: 'POST',
            data: {},
            dataType: 'json',
            success: function(response) {
                if (response.status === 200) {
                    var pincodeSelect = $('#pincode_id');
                    pincodeSelect.empty().append(new Option('Select Pincode', ''));

                    response.data.forEach(function(pincode) {
                        pincodeSelect.append(new Option(pincode.pincode, pincode.id));
                    });

                    $('#pincode_id').select2({
                        placeholder: 'Search for Pincode',
                        allowClear: true
                    });
                    // If a pincode ID is provided, set it after populating
                    if (selectedPincodeId) {
                        pincodeSelect.val(selectedPincodeId).trigger('change');
                    }
                    if (seletedAreaId) {
                        pincodeSelect.val(seletedAreaId).trigger('change');
                    }
                    // Attach event listener to fetch areas based on pincode selection
                    pincodeSelect.on('change', function() {
                        const selectedPincodeId = $(this).val();
                        const selectedPincode = response.data.find(item => item.id == selectedPincodeId);
                        if (selectedPincodeId) {
                            $('#city').val(selectedPincode.city);
                            $('#state').val(selectedPincode.state);
                            $('#country').val(selectedPincode.country);
                            fetchAreas(selectedPincodeId);
                        } else {
                            $('#area_id').empty().append(new Option('Select Area', '')); // Clear areas dropdown
                        }
                    });
                } else {
                    console.error('Failed to fetch pincodes:', response.error);
                }
            },
            complete: function() {
                $(".main-loading").hide();
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
    }


    function fetchAreas(pincodeId, areaId) {
        // $(".main-loading").show();
        $.ajax({
            url: '{{ apipath }}/getallarea',
            type: 'POST',
            data: {
                pincode_id: pincodeId,
                area_id: areaId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 200) {
                    var areaSelect = $('#area_id');
                    areaSelect.empty().append(new Option('Select Area', ''));

                    response.data.forEach(function(area) {
                        if (area.pincode_id == pincodeId) {
                            areaSelect.append(new Option(area.areas, area.id));
                        }
                    });
                } else {
                    console.error('Failed to fetch areas:', response.error);
                }
            },
            complete: function() {
                // $(".main-loading").hide();
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
    }
</script>
@endsection