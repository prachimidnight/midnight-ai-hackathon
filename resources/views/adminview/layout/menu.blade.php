<div id="theme-menu" class="theme-menu-wrapper">
    <a class="theme-menu-toggle" href="javascript:void(0);">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
            class="icon icon-tabler icons-tabler-outline icon-tabler-chevrons-right">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M7 7l5 5l-5 5" />
            <path d="M13 7l5 5l-5 5" />
        </svg>
    </a>
    <a id="theme-menu-close-button" class="theme-menu-close-button" href="javascript:void(0);">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
            class="icon icon-tabler icons-tabler-outline icon-tabler-x">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M18 6l-12 12" />
            <path d="M6 6l12 12" />
        </svg>
    </a>
    <div class="theme-menu-logo">
        <img class="theme-menu-logo-default"
            src="https://themidnight.in/media/images/logo.svg" alt="Logo" />
        <img class="theme-menu-logo-minimize"
            src="{{ URL::asset('resources/views/adminview/assets') }}/images/midnight.png"  alt="Logo" />
    </div>
    <div class="theme-menu-detail theme-scrollbar">
        <div class="menu-item-wrapper">
            @php
                $userdata = Session::get('userdata');
            @endphp
            @if ($userdata)
                <div class="menu-item">
                    <a class="menu-link" href="dashboard">
                        <span class="menu-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icon-tabler-dashboard">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 13m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M13.45 11.55l2.05 -2.05" />
                                <path d="M6.4 20a9 9 0 1 1 11.2 0z" />
                            </svg>
                        </span>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </div>

               
              <div class="menu-item">
                  <a class="menu-link" href="teams">
                      <span class="menu-icon">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                              viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"
                              class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                              <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                              <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                              <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                          </svg>
                      </span>
                      <span class="menu-title">Teams</span>
                      {{-- <span class="tag bg-primary white-text rounded-pill" id="team_count">0</span> --}}
                  </a>
              </div>
              @if ($userdata)
                  <div class="menu-item">
                      <a class="menu-link" href="masters">
                          <span class="menu-icon">
                              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-cube">
                                  <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                  <path d="M21 16.008v-8.018a1.98 1.98 0 0 0 -1 -1.717l-7 -4.008a2.016 2.016 0 0 0 -2 0l-7 4.008c-.619 .355 -1 1.01 -1 1.718v8.018c0 .709 .381 1.363 1 1.717l7 4.008a2.016 2.016 0 0 0 2 0l7 -4.008c.619 -.355 1 -1.01 1 -1.718z">
                                  </path>
                                  <path d="M12 22v-10"></path>
                                  <path d="M12 12l8.73 -5.04"></path>
                                  <path d="M3.27 6.96l8.73 5.04"></path>
                              </svg>
                          </span>
                          <span class="menu-title">Masters</span>
                      </a>
                  </div>
              @endif
            
            @else
                @php
                    header('Location: ' . route('login'));
                    exit();
                @endphp
            @endif
        </div>
    </div>
</div>
