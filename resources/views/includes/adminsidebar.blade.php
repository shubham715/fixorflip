 <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="{{ auth()->user()->user_type == 1 ? route('employee.salary-slips.index') : route('admin/dashboard') }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <span class="text-primary">
                  <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid">
                </span>
              </span>
              <span class="app-brand-text demo menu-text fw-bold ms-2"></span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
            </a>
          </div>

          <div class="menu-divider mt-0"></div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">

           
 

            
            <!-- Admin menu -->
            <li class="menu-item {{ request()->is('admin/dashboard')?'active':'' }}">
              <a
                href="{{ route('admin/dashboard') }}"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Email">Dashboard</div>
              </a>
            </li>

         <!--  -->

            <li class="menu-item  {{ request()->is('admin/brands*') ?'active open':'' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-shopping-bag"></i>
                <div class="text-truncate" data-i18n="Dashboards">Sell</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item  {{ !request()->has('category') || request('category') == 'all' ?'active':'' }}">
                  <a href="{{ route('admin.brands.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">All Brands</div>
                  </a>
                </li>
                @php
                  $categories = \Cache::remember('sidebar_categories', now()->addMonth(), function () {
                      return \App\Models\Category::where('status', true)->orderBy('name')->get();
                  });
                @endphp
                @foreach($categories as $category)
                <li class="menu-item  {{ request('category') == $category->id ?'active':'' }}">
                  <a href="{{ route('admin.brands.category', $category->id) }}" class="menu-link">
                    <div class="text-truncate">{{ $category->name }}</div>
                  </a>
                </li>
                @endforeach
              </ul>
            </li>

            <li class="menu-item  {{ request()->is('admin/variations*') ?'active open':'' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div class="text-truncate" data-i18n="Dashboards">Variations</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item  {{ !request()->has('category') || request('category') == 'all' ?'active':'' }}">
                  <a href="{{ route('admin.variations.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">All Variations</div>
                  </a>
                </li>
                @php
                  $categories = \Cache::remember('sidebar_categories_variations', now()->addMonth(), function () {
                      return \App\Models\Category::where('status', true)->orderBy('name')->get();
                  });
                @endphp
                @foreach($categories as $category)
                <li class="menu-item  {{ request('category') == $category->id ?'active':'' }}">
                  <a href="{{ route('admin.variations.category', $category->id) }}" class="menu-link">
                    <div class="text-truncate">{{ $category->name }}</div>
                  </a>
                </li>
                @endforeach
              </ul>
            </li>

            <li class="menu-item  {{ request()->is('admin/device-conditions*') ?'active open':'' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-mobile-alt"></i>
                <div class="text-truncate" data-i18n="Dashboards">Device Conditions</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item  {{ !request()->has('category') || request('category') == 'all' ?'active':'' }}">
                  <a href="{{ route('admin.device-conditions.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">All Conditions</div>
                  </a>
                </li>
                @php
                  $categories = \Cache::remember('sidebar_categories_conditions', now()->addMonth(), function () {
                      return \App\Models\Category::where('status', true)->orderBy('name')->get();
                  });
                @endphp
                @foreach($categories as $category)
                <li class="menu-item  {{ request('category') == $category->id ?'active':'' }}">
                  <a href="{{ route('admin.device-conditions.category', $category->id) }}" class="menu-link">
                    <div class="text-truncate">{{ $category->name }}</div>
                  </a>
                </li>
                @endforeach
              </ul>
            </li>
            <!-- Sell Orders Menu -->
            <li class="menu-item {{ request()->is('admin/sell-orders*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cart"></i>
                <div class="text-truncate" data-i18n="Sell Orders">Sell Orders</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->is('admin/sell-orders') && !request()->is('admin/sell-orders/pending') && !request()->is('admin/sell-orders/in-process') ? 'active' : '' }}">
                  <a href="{{ route('admin.sell-orders.index') }}" class="menu-link">
                    <div class="text-truncate">All Orders</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->is('admin/sell-orders/pending') ? 'active' : '' }}">
                  <a href="{{ route('admin.sell-orders.pending') }}" class="menu-link">
                    <div class="text-truncate">Pending Orders</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->is('admin/sell-orders/in-process') ? 'active' : '' }}">
                  <a href="{{ route('admin.sell-orders.in-process') }}" class="menu-link">
                    <div class="text-truncate">In Process</div>
                  </a>
                </li>
              </ul>
            </li>


            <li class="menu-item {{ request()->is('admin/profile')?'active':'' }}">
              <a
                href="{{ route('admin.profile.edit') }}"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div class="text-truncate" data-i18n="Email">Edit Profile</div>
              </a>
            </li>

            <li class="menu-item">
               
               <a class="menu-link" href="{{ route('logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                 <i class="menu-icon tf-icons bx bx-power-off "></i>
                <div class="text-truncate" data-i18n="Email">Logout</div>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

            </li>
            
          </ul>
        </aside>
        <!-- / Menu -->