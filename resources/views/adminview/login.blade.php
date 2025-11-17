@php
$page = 'Login';
$parentname = 'Login';
$pagename = 'Login';
$pagetype = 'Login';
@endphp

@include('adminview.layout.head')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

<body class="authentication-page">
    <div class="authentication-bg">
        {{-- Removed the old static image tag here --}}
    </div>

    <div class="authentication-wrapper">
        <div class="authentication-card card">
            
            {{-- Placeholder for a themed logo --}}
            <div class="auth-logo-element">
                {{-- If your original logo is dark, change the image source to a white/light version --}}
                <img src="{{ URL::asset('resources/views/adminview/assets') }}/images/logo.svg" alt="Logo"> 
                {{-- <h3 style="color: var(--color-primary); text-align: center; margin-top: 10px; font-weight: 700;">ADMIN LOGIN</h3> --}}
            </div>
            {{-- End Placeholder --}}

            <form class="form" id="frm-login" novalidate>
                <div id="login" class="auth-item">
                    <div class="columns is-multiline">
                        <div class="column is-12 col-form">
                            <div class="form-group">
                                <label class="form-label">Username <span class="required-asterisk">*</span></label>
                                <input type="text" class="form-control" name="email" id="email" autocomplete="off" />
                            </div>
                        </div>
                          <div class="column is-12 col-form">
                            <div class="form-group">
                                <label class="form-label">Password*</label>
                                <div class="input-group input-group-merge">
                                <input type="password" class="form-control password-field" name="password" id="password">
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
                        <div class="column is-12 col-form">
                            <button id="hoot_login_signin_submit" class="btn btn-primary w-100" type="submit">Login</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.js" integrity="sha512-uE2UhqPZkcKyOjeXjPCmYsW9Sudy5Vbv0XwAVnKBamQeasAVAmH6HR9j5Qpy6Itk1cxk+ypFRPeAZwNnEwNuzQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
      let apipath = "{{ config('app.api_path') }}";
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            var toggleIcon = document.getElementById("togglePasswordIcon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            } else {
                passwordInput.type = "password";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            }
        }

      $(document).ready(function() {
          $("#frm-login").validate({
              submitHandler: function(form) {
                  var formData = {
                      email: $("#email").val(),
                      password: $("#password").val(),
                      dynamicurl: "user/login"
                  };

                  $(".btn-primary").html('Loading...').attr('disabled', true);

                  $.ajax({
                      method: "POST",
                      url: apipath + "/hackathon/login",
                      data: formData,
                      dataType: "json",
                      success: function(response) {

                          if (response.status == 200) {
                              let userdata = response.data;

                              $.ajax({
                                  type: "POST",
                                  headers: {
                                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                  },
                                  url: "{{ URL('set_session') }}",
                                  data: { userdata: JSON.stringify(userdata) },
                                  dataType: 'json',
                                  success: function(data1) {
                                      if (data1.status == 200) {
                                          var finaljson = response.data[0];
                                          $.each(finaljson, function(key, value) {
                                              localStorage.setItem(key, value);
                                          });

                                          notifyuser('success', 'Login successful');
                                          setTimeout(() => {
                                            window.location.href = "{{URL('dashboard')}}";
                                          }, 1000);
                                      }
                                  },
                                  complete: function() {
                                      $('.main-loading').hide();
                                      $(".btn-primary").html('LOGIN').removeAttr("disabled");
                                  },
                                  error: function() {
                                      notifyuser('error', 'An error occurred while processing your request.');
                                  }
                              });
                          } else {
                              notifyuser('error', response.message || 'Invalid credentials, please try again.');
                              $(".btn-primary").html('LOGIN').removeAttr("disabled");
                          }
                      },
                      error: function(xhr) {
                          notifyuser('error', xhr.responseJSON?.message || 'Something went wrong.');
                          $(".btn-primary").html('LOGIN').removeAttr("disabled");
                      }
                  });
                  return false;
              }
          });
      });

       function togglePassword(span) {
            var passwordField = span.previousElementSibling;
            var icon = span.querySelector('svg');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('icon-tabler-eye-off');
                icon.classList.add('icon-tabler-eye');
                icon.innerHTML = `
                <path stroke="none" d="M0 0h24v24H0z" />
                <circle cx="12" cy="12" r="2" />
                <path d="M22 12c-2.667-4-5.667-6-10-6s-7.333 2-10 6c2.667 4 5.667 6 10 6s7.333-2 10-6" />
                `;
            } else {
                passwordField.type = 'password';
                icon.classList.remove('icon-tabler-eye');
                icon.classList.add('icon-tabler-eye-off');
                icon.innerHTML = `
                <path stroke="none" d="M0 0h24v24H0z" />
                <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                <path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87" />
                <path d="M3 3l18 18" />
                `;
            }
	    }

      function notifyuser(type, message) {
            $.notify(message, type);
        }
    </script>
</body>
</html>