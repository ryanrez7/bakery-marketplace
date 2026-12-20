```blade
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Bakery Marketplace</h2>
    </div>

    <nav class="sidebar-menu">
        <ul>
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('user.dashboard', 'dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('menus.index') }}" class="{{ request()->routeIs('menus.*') ? 'active' : '' }}">
                    Katalog Bakery
                </a>
            </li>
            <li>
                <a href="{{ route('stores.index') }}" class="{{ request()->routeIs('stores.*') ? 'active' : '' }}">
                    Daftar Toko
                </a>
            </li>
            <li>
                <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    Keranjang
                </a>
            </li>
            <li>
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    Pesanan Saya
                </a>
            </li>
            <li>
                <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    Profil
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-menu">
                        Keluar
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
```