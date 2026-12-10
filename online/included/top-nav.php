<!-- Start app top navbar -->
 <div class="container">
    <p style="margin:auto; text-align:center; overflow:hidden; height:25px; object-fit:cover" id="google_translate_element"> </p>
</div>
<nav class="navbar navbar-expand-lg main-navbar">
   
    <br>
    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i> Menu </a></li>
        </ul>
    </form>
    <ul class="navbar-nav navbar-right">
        <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle beep"><i class="far fa-envelope"></i></a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right">
                <div class="dropdown-header">Messages
                    <div class="float-right">
                        <a href="#">Mark All As Read</a>
                    </div>
                </div>
                <div class="dropdown-list-content dropdown-list-message">
                    <a href="#" class="dropdown-item dropdown-item-unread">
                        <div class="dropdown-item-avatar">
                            <img alt="image" src="../assets/img/avatar/avatar-1.png" class="rounded-circle">
                            <div class="is-online"></div>
                        </div>
                        <div class="dropdown-item-desc">
                            <b>Customer Care</b>
                            <p>Need help? Write to us on our email</p>
                            <div class="time">Default</div>
                        </div>
                    </a>
                </div>
                <div class="dropdown-footer text-center">
                    <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>
        <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg beep"><i class="far fa-bell"></i></a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right">
                <div class="dropdown-header">Notifications
                    <div class="float-right">
                        <a href="#">Mark All As Read</a>
                    </div>
                </div>
                <div class="dropdown-list-content dropdown-list-icons">
                    <a href="#" class="dropdown-item dropdown-item-unread">
                        <div class="dropdown-item-icon bg-primary text-white">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="dropdown-item-desc"> Application Update is available now!
                            <div class="time text-primary">Default</div>
                        </div>
                    </a>
                    <a href="#" class="dropdown-item">
                        <div class="dropdown-item-icon bg-info text-white">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="dropdown-item-desc">
                            <b>You</b> are doing <b>Very Great</b> at the moment
                            <div class="time">Default</div>
                        </div>
                    </a>
                    <a href="#" class="dropdown-item">
                        <div class="dropdown-item-icon bg-info text-white">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="dropdown-item-desc">
                            <b>Your</b> bank account is <b>Secured</b> Don't panic!
                            <div class="time">Default</div>
                        </div>
                    </a>
                </div>
                <div class="dropdown-footer text-center">
                    <a href="#">View All <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </li>
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <img alt="image" width="30px" height="30px" class="rounded-circle mr-1" <?php if ($passport != "") { ?> src="../xpanel/upload/picture/<?php echo $passport ?>"> <?php } else { ?> src='../xpanel/user.jpg'> <?php } ?>
                <div class="d-sm-none d-lg-inline-block">Hi, <?php echo $fname ?></div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-title">Logged in 5 min ago</div>
                <a href="../profile/" class="dropdown-item has-icon"><i class="far fa-user"></i>
                    Profile
                </a>
                <a href="../transactions/" class="dropdown-item has-icon"><i class="fas fa-bolt"></i>
                    Transactions
                </a>
                <a href="../security-pin/" class="dropdown-item has-icon"><i class="far fa-file-alt"></i>
                    Update 4-Digit Pin
                </a>
                <a href="../profile-edit/" class="dropdown-item has-icon"><i class="fas fa-cog"></i>
                    Settings
                </a>
                <div class="dropdown-divider"></div>
                <a href="../logout.php" class="dropdown-item has-icon text-primary"><i class="fas fa-sign-out-alt"></i>
                    Logout</a>
            </div>
        </li>
    </ul>
</nav>