<?php global $user; ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border">
    <div class="container col-lg-11 col-sm-12 col-md-10 d-flex flex-lg-row flex-md-row flex-sm-column justify-content-between">
        
        <!-- Logo and Search Section -->
        <div class="d-flex justify-content-between col-lg-8 col-sm-12 position-relative">
    <!-- Logo -->
    <a class="navbar-brand" href="?">
        <img src="assets/images/Artify logo_2.jpg" alt="" height="50">
    </a>

    <!-- Search Form -->
    <form class="d-flex mt-2 w-100 ms-3 position-relative" id="searchform" style="max-width: 500px;">
        <!-- Search Input -->
        <input class="form-control rounded-pill px-4 shadow-sm" 
               type="search" 
               id="search" 
               placeholder="Looking for someone.." 
               aria-label="Search" 
               autocomplete="off" 
               style="height:40px; width:100%;">

        <!-- Search Result Box -->
        <div class="bg-white text-end rounded border shadow p-3 position-absolute" 
            style="top:60px; left:0; width:100%; display:none; z-index:99;" 
            id="search_result" 
            data-bs-auto-close="true">

            <!-- Top Bar with Heading and Close Button -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-black mb-0">Search result</h6>
                <button type="button" class="btn-close" aria-label="Close" id="close_search"></button>
            </div>

            <!-- Result Content -->
            <div id="sra" class="text-start mt-2">
                <p class="text-center text-muted mb-0">Enter name or username</p>
            </div>
        </div>

    </form>
</div>


        <!-- Navigation Icons -->
        <ul class="navbar-nav flex-fill flex-row justify-content-evenly mb-lg-1 mb-sm-0">
            
            <!-- Home -->
            <li class="nav-item">
                <a class="nav-link text-dark" href="?">
                    <i class="bi bi-house-door-fill fs-4"></i>
                </a>
            </li>
            
            <!-- Add Post -->
            <li class="nav-item">
                <a class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#addpost" href="#">
                    <i class="bi bi-plus-square-fill fs-4"></i>
                </a>
            </li>
            
            <!-- Notifications -->
            <li class="nav-item">
                <?php if(getUnreadNotificationsCount() > 0): ?>
                    <a class="nav-link text-dark position-relative" 
                       id="show_not" 
                       data-bs-toggle="offcanvas" 
                       href="#notification_sidebar" 
                       role="button" 
                       aria-controls="offcanvasExample">
                        <i class="bi bi-bell-fill fs-4"></i>
                        <span class="un-count position-absolute start-10 translate-middle badge p-1 rounded-pill bg-danger">
                            <small><?= getUnreadNotificationsCount() ?></small>
                        </span>
                    </a>
                <?php else: ?>
                    <a class="nav-link text-dark" 
                       data-bs-toggle="offcanvas" 
                       href="#notification_sidebar" 
                       role="button" 
                       aria-controls="offcanvasExample">
                        <i class="bi bi-bell-fill fs-4"></i>
                    </a>
                <?php endif; ?>
            </li>
            
            <!-- Messages -->
            <li class="nav-item">
                <a class="nav-link text-dark" 
                   data-bs-toggle="offcanvas" 
                   href="#message_sidebar">
                    <i class="bi bi-chat-right-dots-fill fs-4"></i>
                    <span class="un-count position-absolute start-10 translate-middle badge p-1 rounded-pill bg-danger" id="msgcounter"></span>
                </a>
            </li>
            
            <!-- Profile Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link" 
                href="#" 
                id="navbarDropdown" 
                role="button"
                data-bs-toggle="dropdown" 
                aria-expanded="false">
                    <img src="assets/images/profile/<?= $user['profile_pic'] ?>" 
                        alt="" 
                        height="40" 
                        width="40" 
                        class="rounded-circle border">
                </a>
                <ul class="dropdown-menu position-absolute top-100 end-0" aria-labelledby="navbarDropdown">
                    <li>
                        <a class="dropdown-item" href="?u=<?= $user['username'] ?>">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="?editprofile">
                            <i class="bi bi-pencil-square"></i> Edit Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                <a class="dropdown-item text-danger" href="assets/php/actions.php?logout">
                    <i class="bi bi-box-arrow-in-left"></i> Logout
                </a>
            </li>
        </ul>
    </li>

    </div>
</nav>