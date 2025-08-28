<div class="header">
    <div class="user-info dropdown-header">
        <img src="https://img.icons8.com/ios-filled/40/ffffff/user.png" alt="User Icon" />
        <img width="15" height="15" src="https://img.icons8.com/ios-filled/15/ffffff/expand-arrow--v1.png" alt="Dropdown Arrow" />
        <span class="username"><?php echo $_SESSION['username']; ?></span>
        <ul class="header-submenu">
            <li>
                <a href="account.php">
                    <img src="https://img.icons8.com/ios-glyphs/20/4a90e2/user--v1.png" alt="My Account Icon" />
                    My Account
                </a>
            </li>
            <li>
                <a href="data_user.php">
                    <img src="https://img.icons8.com/ios-glyphs/20/4a90e2/conference-background-selected.png" alt="Data User Icon" />
                    Data User
                </a>
            </li>
            <li>
                <a href="logout.php">
                    <img src="https://img.icons8.com/ios-glyphs/20/4a90e2/logout-rounded.png" alt="Logout Icon" />
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>
