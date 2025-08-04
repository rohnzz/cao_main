
<style>
    #sidenav-main {
    background-color: #2196F3 !important; /* Light blue */
    
}

#sidenav-scrollbar {
    overflow: hidden !important;
}

.nav-link[data-bs-toggle="collapse"]::after {
    display: none !important;
}

.dropdown-toggle::after {
    display: none !important;
}

.dropdown-toggle::before {
    display: none !important;
}

/* Rotate chevron when expanded */
.dropdown-chevron {
  transition: transform 0.3s ease;
  font-size: 1.25rem;
}

/* Rotate ONLY the chevron when expanded */
[aria-expanded="true"] .dropdown-chevron {
  transform: rotate(180deg);
}

/* Club Directory Link Styling */
.nav-link {
    position: relative;
    padding-right: 3rem !important;
}

.nav-link-content {
    display: flex;
    align-items: center;
    width: 100%;
}


.icon-container {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
}


.nav-link-text {
  flex-grow: 1;
}

/* Dropdown Toggle Button */
.dropdown-toggle {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: inherit;
    cursor: pointer;
    pointer-events: auto;
    z-index: 10;
}

/* Submenu Styling */
.submenu {
  padding-left: 36px;
  list-style: none;
}

.submenu .nav-link {
  padding: 0.5rem 1rem;
  padding-right: 1rem !important;
}

/* Active State */
.nav-link.active,
.submenu .nav-link.active {
  background: linear-gradient(195deg, #2196F3, #1976D2) !important;
  box-shadow: 0 4px 20px 0 rgba(0, 0, 0, 0.14), 
              0 7px 10px -5px rgba(33, 150, 243, 0.4) !important;
}
</style>

<aside
    class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3   bg-gradient-dark"
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0 d-flex text-wrap align-items-center" href=" {{ route('dashboard') }} ">
                <img src="{{ asset('img/cao_logo.jpg') }}" class="navbar-brand-img h-100" alt="main_logo">
                <span class="ms-2 font-weight-bold text-white">Culture and Arts Office</span>
            </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse  w-auto  max-height-vh-100" id="sidenav-collapse-main">
        <ul class="navbar-nav">
           
            
            <li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'dashboard' ? ' active bg-gradient-primary' : '' }} "
                    href="{{ route('dashboard') }}">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">dashboard</i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <!-- Clubs Section Header -->
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">
                    Menu
                </h6>
            </li>

            <!-- Club Directory with Drawer -->
            <li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'clubs.show' || Route::currentRouteName() == 'clubs.index' ? ' active bg-gradient-primary' : '' }}" 
                   href="#" id="clubDirectoryLink">
                    <div class="nav-link-content">
                        <div class="icon-container">
                            <i class="material-icons opacity-10">groups</i>
                        </div>
                        <span class="nav-link-text">Club Directory</span>
                        <div class="dropdown-toggle" 
                             data-bs-toggle="collapse" 
                             data-bs-target="#clubDrawer"
                             aria-expanded="false">
                            <i class="material-icons dropdown-chevron">expand_more</i>
                        </div>
                    </div>
                </a>
                
                <div class="collapse {{ Route::currentRouteName() == 'clubs.show' || Route::currentRouteName() == 'clubs.create' ? 'show' : '' }}" 
                     id="clubDrawer" 
                     data-bs-auto-close="false">
                    <ul class="submenu">
                        <li class="nav-item">
                            <a class="nav-link text-white {{ Route::currentRouteName() == 'clubs.index' ? 'active bg-gradient-primary' : '' }}"
                               href="{{ route('clubs.index') }}">
                                <span class="nav-link-text">View All Clubs</span>
                            </a>
                        </li>
                        @foreach(App\Models\Club::all() as $club)
                        <li class="nav-item">
                            <a class="nav-link text-white {{ Route::currentRouteName() == 'clubs.show' && request()->route('club') && request()->route('club')->id == $club->id ? 'active bg-gradient-primary' : '' }}"
                               href="{{ route('clubs.show', $club->id) }}">
                                <span class="nav-link-text">{{ $club->name }}</span>
                            </a>
                        </li>
                        @endforeach
                        
                    </ul>
                </div>
            </li>

<!-- Documents -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'documents.index' ? ' active bg-gradient-primary' : '' }}"
       href="{{ route('documents.index') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">description</i>
        </div>
        <span class="nav-link-text ms-1">Documents</span>
    </a>
</li>

<!-- Announcements -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'announcements.index' ? ' active bg-gradient-primary' : '' }}"
       href="{{ route('announcements.index') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">campaign</i>
        </div>
        <span class="nav-link-text ms-1">Announcements</span>
    </a>
</li>



<!-- Audition Management -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'audition-registrations.index' || Route::currentRouteName() == 'audition-evaluations.index' || Route::currentRouteName() == 'upcoming-auditions.index' || Route::currentRouteName() == 'audition-final-list.index' ? ' active bg-gradient-primary' : '' }}"
       href="#" id="auditionManagementLink">
        <div class="nav-link-content">
            <div class="icon-container">
                <i class="material-icons opacity-10">music_note</i>
            </div>
            <span class="nav-link-text">Audition Management</span>
            <div class="dropdown-toggle" 
                 data-bs-toggle="collapse" 
                 data-bs-target="#auditionDrawer"
                 aria-expanded="false">
                <i class="material-icons dropdown-chevron">expand_more</i>
            </div>
        </div>
    </a>
    
    <div class="collapse {{ Route::currentRouteName() == 'audition-registrations.index' || Route::currentRouteName() == 'audition-evaluations.index' || Route::currentRouteName() == 'upcoming-auditions.index' || Route::currentRouteName() == 'audition-final-list.index' ? 'show' : '' }}" 
         id="auditionDrawer" 
         data-bs-auto-close="false">
        <ul class="submenu">
            <li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'audition-registrations.index' ? 'active bg-gradient-primary' : '' }}"
                   href="{{ route('audition-registrations.index') }}">
                    <span class="nav-link-text">Auditionees</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'audition-evaluations.index' ? 'active bg-gradient-primary' : '' }}"
                   href="{{ route('audition-evaluations.index') }}">
                    <span class="nav-link-text">Evaluations</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'upcoming-auditions.index' ? 'active bg-gradient-primary' : '' }}"
                   href="{{ route('upcoming-auditions.index') }}">
                    <span class="nav-link-text">Upcoming Auditions</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'auditions.final-lists.index' ? 'active bg-gradient-primary' : '' }}"
                   href="{{ route('superadmin.auditions.final-lists.index') }}">
                    <span class="nav-link-text">Final Lists</span>
                </a>
            </li>
            
        </ul>
    </div>
</li>


<!-- Club Reports -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'club-reports' ? ' active bg-gradient-primary' : '' }}"
        href="#">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">bar_chart</i>
        </div>
        <span class="nav-link-text ms-1">Reports & Analytics</span>
    </a>
</li>


<li class="nav-item mt-3">
    <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">
        Settings
    </h6>
</li>
<!-- User Management -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'manage.users.index' ? ' active bg-gradient-primary' : '' }}"
       href="{{ route('manage.users.index') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">admin_panel_settings</i>
        </div>
        <span class="nav-link-text ms-1">User Management</span>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link text-white bg-transparent w-100 text-start {{ Route::currentRouteName() == 'login' ? 'active bg-gradient-primary' : '' }}"
       href="{{ route('login') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">logout</i>
        </div>
        <span class="nav-link-text ms-1">Log out</span>
    </a>
</li>


        </ul>
    </div>
    
</aside>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle dropdown click to prevent link navigation
    const dropdownBtn = document.querySelector('.dropdown-toggle');
    const clubDirectoryLink = document.getElementById('clubDirectoryLink');
    
    if (dropdownBtn) {
        dropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Manually trigger the collapse
            const clubDrawer = document.getElementById('clubDrawer');
            const bsCollapse = new bootstrap.Collapse(clubDrawer, {
                toggle: true
            });
        });
    }
    
    // Handle audition drawer
    const auditionDropdownBtn = document.querySelector('#auditionDrawer');
    if (auditionDropdownBtn) {
        auditionDropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
        });
    }
});
</script>
@endpush
