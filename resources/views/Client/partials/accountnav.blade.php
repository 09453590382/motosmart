<div class="d-none d-md-block p-3 mt-3" style="width: 240px; font-size: 14px;">
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('account.show')}}" class="nav-link px-5
            {{ request()->routeIs('account.show') ? 'bg-secondary-subtle text-dark' : 'text-dark' }}">
                Profile
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('order.index')}}" class="nav-link px-5
            {{ request()->routeIs('order.index') ? 'bg-secondary-subtle text-dark' : 'text-dark' }}">
                My Order
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('wishlist.index')}}" class="nav-link px-5
            {{ request()->routeIs('wishlist.index') ? 'bg-secondary-subtle text-dark' : 'text-dark' }}">
                Wishlist
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('mybooking.index')}}" class="nav-link px-5
            {{ request()->routeIs('mybooking.index') ? 'bg-secondary-subtle text-dark' : 'text-dark' }}">
                Booking
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('garage.index')}}" class="nav-link px-5
            {{ request()->routeIs('garage.index') ? 'bg-secondary-subtle text-dark' : 'text-dark' }}">
                My Garage
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('account.settings')}}" class="nav-link px-5
            {{ request()->routeIs('account.settings') ? 'bg-secondary-subtle text-dark' : 'text-dark' }}">
                Privacy Settings
            </a>
        </li>
    </ul>
</div>
