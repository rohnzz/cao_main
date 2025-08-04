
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

/* Audition Management Link Styling */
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
    right: 0.25rem;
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
        Clubs
    </h6>
</li>

<!-- Manage Clubs 
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'clubs.index' ? ' active bg-gradient-primary' : '' }}"
       href="{{ route('clubs.index') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">groups</i>
        </div>
        <span class="nav-link-text ms-1">Club</span>
    </a>
</li> 
-->

<!-- Club Directory
<li class="nav-item">
<a class="nav-link text-white {{ Route::currentRouteName() == 'Club-directory' ? ' active bg-gradient-primary' : '' }}"
   href="{{ route('Club-directory') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">groups</i>
        </div>
        <span class="nav-link-text ms-1">Club Directory</span>
    </a>
</li> -->

<!-- Auditionee Records -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'admin.auditionees.index' ? ' active bg-gradient-primary' : '' }}"
       href="{{ route('admin.auditionees.index') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">person</i>
        </div>
        <span class="nav-link-text ms-1">Auditionee Records</span>
    </a>
</li>







<!-- Submission Management -->
<li class="nav-item">
    <a class="nav-link text-white {{ Route::currentRouteName() == 'admin.submissions.index' ? ' active bg-gradient-primary' : '' }}"
       href="{{ route('admin.submissions.index') }}">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="material-icons opacity-10">assignment</i>
        </div>
        <span class="nav-link-text ms-1">Submissions</span>
    </a>
</li>

<!-- Qualified Lists -->
<li class="nav-item">
                <a class="nav-link text-white {{ Route::currentRouteName() == 'qualified-lists.index' || Route::currentRouteName() == 'qualified-lists.create' || Route::currentRouteName() == 'qualified-lists.show' || Route::currentRouteName() == 'qualified-lists.edit' ? ' active bg-gradient-primary' : '' }}"
                   href="{{ route('qualified-lists.index') }}">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">list_alt</i>
                    </div>
                    <span class="nav-link-text ms-1">Qualified Lists</span>
                </a>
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
    // Handle audition management dropdown click
    const auditionDropdownBtn = document.querySelector('#auditionDrawer').previousElementSibling.querySelector('.dropdown-toggle');
    const auditionManagementLink = document.getElementById('auditionManagementLink');
    
    if (auditionDropdownBtn) {
        auditionDropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Manually trigger the collapse
            const auditionDrawer = document.getElementById('auditionDrawer');
            const bsCollapse = new bootstrap.Collapse(auditionDrawer, {
                toggle: true
            });
        });
    }
    

    
    // Initialize audition drawer collapse
    const auditionDrawer = document.getElementById('auditionDrawer');
    const auditionBsCollapse = new bootstrap.Collapse(auditionDrawer, {
        toggle: false
    });



    // Persistent state for audition drawer - keep drawer open for all audition-related pages
    if (localStorage.getItem('auditionDrawerExpanded') === 'true' || 
        window.location.pathname.includes('/upcoming-auditions/') ||
        window.location.pathname.includes('/audition-evaluations/') ||
        window.location.pathname.includes('/qualified-lists/') ||
        window.location.pathname.includes('/audition-registrations/')) {
        auditionBsCollapse.show();
        document.querySelector('[data-bs-target="#auditionDrawer"]')
            .setAttribute('aria-expanded', 'true');
        localStorage.setItem('auditionDrawerExpanded', 'true');
    }



    // Event listeners for audition drawer
    auditionDrawer.addEventListener('shown.bs.collapse', function() {
        localStorage.setItem('auditionDrawerExpanded', 'true');
    });

    auditionDrawer.addEventListener('hidden.bs.collapse', function() {
        localStorage.setItem('auditionDrawerExpanded', 'false');
    });



    // Prevent collapse when clicking sub-items and ensure audition drawer stays open
    document.querySelectorAll('#auditionDrawer .nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.stopPropagation();
            // Always keep the drawer open when clicking sub-items
            if (!auditionDrawer.classList.contains('show')) {
                auditionBsCollapse.show();
            }
            // Update localStorage to keep it expanded
            localStorage.setItem('auditionDrawerExpanded', 'true');
            document.querySelector('[data-bs-target="#auditionDrawer"]')
                .setAttribute('aria-expanded', 'true');
        });
    });


});
</script>
@endpush
