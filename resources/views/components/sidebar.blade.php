<nav class="navbar navbar-vertical navbar-expand-lg" style="display:none;">
        <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
          <!-- scrollbar removed-->
          <div class="navbar-vertical-content">
            <ul class="navbar-nav flex-column" id="navbarVerticalNav">
              <li class="nav-item">
                <!-- parent pages-->
                <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.dashboard')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="compass"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Dashboard</span></span></div>
                  </a></div>
              </li>
              <li class="nav-item">
                <!-- label-->
                <p class="navbar-vertical-label">Apps</p>
                <hr class="navbar-vertical-line" /><!-- parent pages-->
              @can('admin_browse_users')
                <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.users')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fa fa-users"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Users</span></span></div>
                  </a></div>
              @endcan
               @can('admin_browse_setting')
                <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.tasks')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="far fa-folder-open"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Tasks</span></span></div>
                  </a></div>
                @endcan
                  @can('admin_browse_deposits')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.pending.deposits')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><i class="fa-solid fa-sack-dollar"></i></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Deposits</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_investment')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.pending.investments')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><i class="fa-solid fa-sack-dollar"></i></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Investments</span></span></div>
                  </a></div>
                  @endcan

                  @can('admin_browse_spins')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.pending.spins')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><i class="fa-solid fa-sack-dollar"></i></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Spins</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_withdrawals')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.withdraw')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-comment-dollar"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Withdrawals</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_kyc')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.kyc')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-comment-dollar"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Kyc</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_cards')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.manage.cards')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-comment-dollar"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Cards</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_merchant')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.merchant')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-comment-dollar"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Merchant Accounts</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_gift_cards')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.gift.cards')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><i class="fa-solid fa-gift"></i></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Manage Gift Cards</span></span></div>
                  </a></div>
                  @endcan
                  
                  @can('admin_browse_reports')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.reports')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-credit-card"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Reports</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_task_verfication')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.task.verification')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-credit-card"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Task Verification</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_setting')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.pioneer.achiever')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fa fa-user"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Pioneer Achievers</span></span></div>
                  </a></div>
                  @endcan
                  @can('admin_browse_setting')
                  <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.role')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="monitor"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Roles & Permission</span></span></div>
                  </a></div>
                @endcan
                 @can('admin_browse_setting')
                <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{route('admin.setting')}}" role="button" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-cogs"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Setting</span></span></div>
                  </a></div>
                  @endcan
              </li>
            </ul>
          </div>
        </div>
        <div class="navbar-vertical-footer"><button class="btn navbar-vertical-toggle border-0 fw-semibold w-100 white-space-nowrap d-flex align-items-center"><span class="uil uil-left-arrow-to-left fs-8"></span><span class="uil uil-arrow-from-right fs-8"></span><span class="navbar-vertical-footer-text ms-2">Collapsed View</span></button></div>
      </nav>