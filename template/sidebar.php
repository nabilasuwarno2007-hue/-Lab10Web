
<aside>
    <h3>Menu Navigasi</h3>

    <ul>
        <?php if (Auth::check()): ?>

            <li><a href="/lab10_php_oop/dashboard/index">Dashboard</a></li>
            <li><a href="/lab10_php_oop/artikel/index">Daftar Artikel</a></li>
            <li><a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a></li>
            <li><a href="/lab10_php_oop/barang/index">Daftar Barang</a></li>
            <li><a href="/lab10_php_oop/barang/tambah">Tambah Barang</a></li>
           <li><a href="/lab10_php_oop/index.php/auth/logout">Logout</a></li>

        <?php else: ?>

            <li><a href="/lab10_php_oop/auth/login">Login</a></li>
            <li><a href="/lab10_php_oop/auth/register">Registrasi</a></li>

        <?php endif; ?>
    </ul>
</aside>
