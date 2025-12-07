<?php
global $user;
global $posts;
global $follow_suggestions;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $user['first_name'] ?>'s Social Network</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #7269ef;
            --primary-light: #e3e0ff;
            --secondary: #f5f7fb;
            --dark: #36404a;
            --light: #f8f9fa;
            --text-muted: #a8b0b9;
            --border: #e6ebf5;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--secondary);
            color: var(--dark);
        }
        
        .create-post input[type="text"] {
            padding: 8px 15px;
            cursor: pointer;
            transition: all 0.2s;
            flex: 1;
        }

        .create-post input[type="text"]:hover {
            background-color: #f0f2f5;
        }

        .create-post button {
            white-space: nowrap;
            transition: all 0.2s;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .menu-item:hover, .menu-item.active {
            background-color: var(--primary-light);
            color: var(--primary);
        }
        
        .menu-item i {
            font-size: 1.2rem;
            margin-right: 15px;
        }
        
        .menu-item h3 {
            font-size: 1rem;
            font-weight: 500;
            margin: 0;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .profile-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .story {
            text-align: center;
            margin-right: 15px;
        }
        
        .story .profile-photo {
            width: 60px;
            height: 60px;
            border: 3px solid var(--primary);
            padding: 2px;
            margin-bottom: 5px;
        }
        
        .story .name {
            font-size: 0.7rem;
            margin: 0;
        }
        
        .post-image {
            max-height: 500px;
            width: 100%;
            object-fit: contain;
            background-color: #f8f9fa;
        }
        
        .interaction-buttons span {
            margin-right: 15px;
            cursor: pointer;
            font-size: 1.2rem;
        }
        
        .interaction-buttons span:hover {
            opacity: 0.7;
        }
        
        .liked-by img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid white;
            margin-right: -10px;
        }
        
        .hashtag {
            color: var(--primary);
        }
        
        .notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .create-post-input {
            background-color: var(--light);
            border: none;
            border-radius: 20px;
            padding: 12px 15px;
        }
        
        .create-post-input:focus {
            box-shadow: none;
            background-color: var(--light);
        }
        
        @media (max-width: 992px) {
            .sidebar {
                height: auto;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: white;
                z-index: 1000;
                box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
                padding: 10px 0;
            }
            
            .menu-item {
                flex-direction: column;
                padding: 8px 5px;
                font-size: 0.8rem;
            }
            
            .menu-item i {
                margin-right: 0;
                margin-bottom: 5px;
                font-size: 1rem;
            }
            
            .menu-item h3 {
                font-size: 0.7rem;
            }
            
            .main-content {
                margin-bottom: 70px;
            }
        }
    </style>
</head>
<body>
  
    <div class="container mt-3">
        <div class="row">
            <!-- Left Sidebar - Visible on larger screens -->
            <div class="col-lg-3 d-none d-lg-block sidebar">
    <div class="card shadow-sm border-0">
        <div class="card-body p-3">

            <a class="profile d-flex align-items-center mb-4 text-decoration-none" href="?u=<?= $user['username'] ?>">
                <div class="profile-photo me-3">
                    <img src="assets/images/profile/<?= $user['profile_pic'] ?>" class="rounded-circle" width="50" height="50">
                </div>
                <div class="handle">
                    <h4 class="mb-0"><?= $user['first_name'] ?> <?= $user['last_name'] ?></h4>
                    <p class="text-muted mb-0">@<?= $user['username'] ?></p>
                </div>
            </a>

            <div class="mb-4">
                <a class="menu-item active" href="./">
                    <i class="bi bi-house-door"></i>
                    <h3>Home</h3>
                </a>
                <a class="menu-item" href="#">
                    <i class="bi bi-compass"></i>
                    <h3>Explore</h3>
                </a>
                <a class="menu-item" data-bs-toggle="offcanvas" 
                   href="#notification_sidebar" 
                   role="button" 
                   aria-controls="offcanvasExample">
                    <i class="bi bi-bell position-relative">
                    <?php if(getUnreadNotificationsCount() > 0): ?>
                        <span class="notification-count">
                            <?= min(getUnreadNotificationsCount(), 9) ?>
                            <?= (getUnreadNotificationsCount() > 9) ? '+' : '' ?>
                        </span>
                    <?php endif; ?>
                    </i>
                    <h3>Notifications</h3>
                </a>
                <a class="menu-item" data-bs-toggle="offcanvas" href="#message_sidebar">
                    <i class="bi bi-envelope position-relative">
                        <!--<small class="notification-count" id="msgcounter"></small>-->
                    </i>
                    <h3>Messages</h3>
                </a>
                <a class="menu-item" href="?editprofile">
                    <i class="bi bi-gear"></i>
                    <h3>Settings</h3>
                </a>
            </div>

            <button class="btn btn-primary w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#addpost">
                Create Post
            </button>
        </div>
    </div>
</div>


            <!-- Main Content -->
            <div class="col-lg-6 main-content">
            
            <div class="card d-none d-lg-block mb-3">
                <div class="card-body p-2">
                    <form action="" class="create-post d-flex align-items-center">
                        <div class="profile-photo me-3">
                            <img src="assets/images/profile/<?= $user['profile_pic'] ?>" width="40" height="40" class="rounded-circle">
                        </div>
                        <input type="text" 
                            placeholder="What's on your mind, <?= $user['first_name'] ?>?" 
                            class="form-control rounded-pill border-0 bg-light"
                            data-bs-toggle="modal" 
                            data-bs-target="#addpost"
                            readonly>
                        <button type="button" 
                            class="btn btn-primary rounded-pill ms-2 px-3"
                            data-bs-toggle="modal" 
                            data-bs-target="#addpost">
                            Post
                        </button>
                    </form>
                </div>
            </div>

                <?php
                showError('post_img');
                
                // Display message if no posts exist
                if (count($posts) < 1) {
                    echo '<div class="card text-center py-5">
                        <i class="bi bi-newspaper display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No posts to show</h5>
                        <p class="text-muted">Follow someone or create your first post!</p>
                        <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addpost">
                            Create Post
                        </button>
                    </div>';
                }

                // Loop through each post
                foreach ($posts as $post) {
                    $likes = getLikes($post['id']);
                    $comments = getComments($post['id']);
                ?>
                
                <!-- Post Card -->
                <div class="card mt-4">
                <!-- Post Header -->
                <div class="card-title d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center p-2">
                        <img src="assets/images/profile/<?= $post['profile_pic'] ?>" alt="" height="40" width="40" class="rounded-circle border">
                        &nbsp;&nbsp;
                        <a href='?u=<?= $post['username'] ?>' class="text-decoration-none text-dark">
                            <?= $post['first_name'] ?> <?= $post['last_name'] ?>
                        </a>
                    </div>
                
                <!-- Post Options (for owner) -->
                <div class="p-2">
                    <?php if ($post['uid'] == $user['id']) { ?>
                        <div class="dropdown">
                            <i class="bi bi-three-dots-vertical" id="option<?= $post['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false"></i>
                            <ul class="dropdown-menu" aria-labelledby="option<?= $post['id'] ?>">
                                <li>
                                    <a class="dropdown-item" href="assets/php/actions.php?deletepost=<?= $post['id'] ?>">
                                        <i class="bi bi-trash-fill"></i> Delete Post
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php } ?>
                </div>
            </div>
            
            <!-- Post Image -->
            <img src="assets/images/posts/<?= $post['post_img'] ?>" loading="lazy" class="" alt="...">
          
           <!-- Like/Comment Section -->

           <h4 style="font-size: x-larger" class="p-2 border-bottom d-flex align-items-center">
            <span class="d-flex align-items-center">

                <?php
                $like_btn_display = checkLikeStatus($post['id']) ? 'none' : '';
                $unlike_btn_display = checkLikeStatus($post['id']) ? '' : 'none';
                ?>

                <!-- Like section -->
                <span class="d-flex align-items-center mx-4">
                    <i class="bi bi-heart-fill unlike_btn text-danger" style="display:<?= $unlike_btn_display ?>" data-post-id='<?= $post['id'] ?>'></i>
                    <i class="bi bi-heart like_btn" style="display:<?= $like_btn_display ?>;" data-post-id='<?= $post['id'] ?>'></i>
                    <span class="p-1 text-small" style="font-size:small" data-bs-toggle="modal" data-bs-target="#likes<?= $post['id'] ?>">
                        <span id="likecount<?= $post['id'] ?>"><?= count($likes) ?></span> likes
                    </span>
                </span>

                    <!-- Comment section -->
                    <span class="d-flex align-items-center mx-5" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#postview<?= $post['id'] ?>">
                        <i class="bi bi-chat-dots"></i>
                        <span class="p-1 text-small" style="font-size:small"> 
                            <?= count($comments) ?> comments
                        </span>
                    </span>

                    <!-- Share section -->
                    <div class="dropdown mx-5">
                        <span class="d-flex align-items-center" data-bs-toggle="dropdown" style="cursor: pointer;">
                            <i class="bi bi-share" title="Share"></i>
                        </span>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="https://wa.me/?text=<?= urlencode('Check this out: https://yourwebsite.com/post/' . $post['id']) ?>" target="_blank">
                                    <i class="bi bi-whatsapp text-success"></i> Share on WhatsApp
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('https://yourwebsite.com/post/' . $post['id']) ?>" target="_blank">
                                    <i class="bi bi-facebook text-primary"></i> Share on Facebook
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="https://twitter.com/intent/tweet?url=<?= urlencode('https://yourwebsite.com/post/' . $post['id']) ?>" target="_blank">
                                    <i class="bi bi-twitter text-info"></i> Share on Twitter
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="mailto:?subject=Check this out&body=<?= urlencode('https://yourwebsite.com/post/' . $post['id']) ?>">
                                    <i class="bi bi-envelope"></i> Share via Email
                                </a>
                            </li>
                        </ul>
                    </div>


                </span>
            </h4>



            
            <!-- Like Count and Post Time -->
            <div class="ms-3">
                <span style="font-size:small" class="text-muted">Posted</span> <?= show_time($post['created_at']) ?> 
            </div>
            
            <!-- Post Text (if exists) -->
            <?php if ($post['post_text']) { ?>
                <div class="card-body">
                    <?= $post['post_text'] ?>
                </div>
            <?php } ?>
            
            <!-- Comment Input -->
            <div class="input-group p-2 <?= $post['post_text'] ? 'border-top' : '' ?>">
                <input type="text" class="form-control rounded-0 border-0 comment-input" placeholder="say something.."
                    aria-label="Recipient's username" aria-describedby="button-addon2">
                <button class="btn btn-outline-primary rounded-0 border-0 add-comment" 
                    data-page='wall' 
                    data-cs="comment-section<?= $post['id'] ?>" 
                    data-post-id="<?= $post['id'] ?>" 
                    type="button" id="button-addon2">
                    Post
                </button>
            </div>
        </div>
        
        <!-- Post View Modal -->
        <div class="modal fade" id="postview<?= $post['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body d-md-flex p-0">
                        <!-- Post Image -->
                        <div class="col-md-8 col-sm-12">
                            <img src="assets/images/posts/<?= $post['post_img'] ?>" style="max-height:90vh" class="w-100 overflow:hidden">
                        </div>
                        
                        <!-- Post Details and Comments -->
                        <div class="col-md-4 col-sm-12 d-flex flex-column">
                            <!-- User Info -->
                            <div class="d-flex align-items-center p-2 border-bottom">
                                <div>
                                    <img src="assets/images/profile/<?= $post['profile_pic'] ?>" alt="" height="50" width="50" class="rounded-circle border">
                                </div>
                                <div>&nbsp;&nbsp;&nbsp;</div>
                                <div class="d-flex flex-column justify-content-start">
                                    <h6 style="margin: 0px;"><?= $post['first_name'] ?> <?= $post['last_name'] ?></h6>
                                    <p style="margin:0px;" class="text-muted">@<?= $post['username'] ?></p>
                                </div>
                                <div class="d-flex flex-column align-items-end flex-fill">
                                    <div class="dropdown">
                                        <span class="<?= count($likes) < 1 ? 'disabled' : '' ?>" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?= count($likes) ?> likes
                                        </span>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                            <?php foreach ($likes as $like) {
                                                $lu = getUser($like['user_id']);
                                            ?>
                                                <li>
                                                    <a class="dropdown-item" href="?u=<?= $lu['username'] ?>">
                                                        <?= $lu['first_name'] . ' ' . $lu['last_name'] ?> (@<?= $lu['username'] ?>)
                                                    </a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                    <div style="font-size:small" class="text-muted">Posted <?= show_time($post['created_at']) ?></div>
                                </div>
                            </div>
                            
                            <!-- Comments Section -->
                            <div class="flex-fill align-self-stretch overflow-auto" id="comment-section<?= $post['id'] ?>" style="height: 100px;">
                                <?php if (count($comments) < 1) { ?>
                                    <p class="p-3 text-center my-2 nce">no comments</p>
                                <?php } ?>
                                
                                <?php foreach ($comments as $comment) {
                                    $cuser = getUser($comment['user_id']);
                                ?>
                                    <div class="d-flex align-items-center p-2">
                                        <div>
                                            <img src="assets/images/profile/<?= $cuser['profile_pic'] ?>" alt="" height="40" width="40" class="rounded-circle border">
                                        </div>
                                        <div>&nbsp;&nbsp;&nbsp;</div>
                                        <div class="d-flex flex-column justify-content-start align-items-start">
                                            <h6 style="margin: 0px;">
                                                <a href="?u=<?= $cuser['username'] ?>" class="text-decoration-none text-dark text-small text-muted">
                                                    @<?= $cuser['username'] ?>
                                                </a> - <?= $comment['comment'] ?>
                                            </h6>
                                            <p style="margin:0px;" class="text-muted">(<?= show_time($comment['created_at']) ?>)</p>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            
                            <!-- Comment Input in Modal -->
                            <div class="input-group p-2 border-top">
                                <input type="text" class="form-control rounded-0 border-0 comment-input" placeholder="say something.."
                                    aria-label="Recipient's username" aria-describedby="button-addon2">
                                <button class="btn btn-outline-primary rounded-0 border-0 add-comment" 
                                    data-cs="comment-section<?= $post['id'] ?>" 
                                    data-post-id="<?= $post['id'] ?>" 
                                    type="button" id="button-addon2">
                                    Post
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Likes Modal -->
        <div class="modal fade" id="likes<?= $post['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Likes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body">
                        <?php if (count($likes) < 1) { ?>
                            <p>Currently No Likes</p>
                        <?php } ?>
                        
                        <?php foreach ($likes as $f) {
                            $fuser = getUser($f['user_id']);
                            
                            // Skip if user is blocked
                            if (checkBS($f['user_id'])) continue;
                            
                            // Determine follow button state
                            if (checkFollowStatus($f['user_id'])) {
                                $fbtn = '<button class="btn btn-sm btn-danger unfollowbtn" data-user-id='.$fuser['id'].'>Unfollow</button>';
                            } else if ($user['id'] == $f['user_id']) {
                                $fbtn = '';
                            } else {
                                $fbtn = '<button class="btn btn-sm btn-primary followbtn" data-user-id='.$fuser['id'].'>Follow</button>';
                            }
                        ?>
                            <div class="d-flex justify-content-between">
                                <div class="d-flex align-items-center p-2">
                                    <div>
                                        <img src="assets/images/profile/<?= $fuser['profile_pic'] ?>" alt="" height="40" width="40" class="rounded-circle border">
                                    </div>
                                    <div>&nbsp;&nbsp;</div>
                                    <div class="d-flex flex-column justify-content-center">
                                        <a href='?u=<?= $fuser['username'] ?>' class="text-decoration-none text-dark">
                                            <h6 style="margin: 0px;font-size: small;">
                                                <?= $fuser['first_name'] ?> <?= $fuser['last_name'] ?>
                                            </h6>
                                        </a>
                                        <p style="margin:0px;font-size:small" class="text-muted">@<?= $fuser['username'] ?></p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <?= $fbtn ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
            </div>

           <!-- Right Sidebar -->
            <div class="col-lg-3 d-none d-lg-block">

            <!-- Sponsor Section -->
            <div class="card mb-3">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Sponsored</h5>
                </div>
                <div class="card-body">
                    <a href="https://example.com" target="_blank">
                        <img src="assets/images/sponsor-banner.jpg" alt="Sponsor" class="img-fluid rounded mb-2">
                    </a>
                    <p class="mb-0 small text-muted">Ad by Example Corp</p>
                </div>
            </div>


        <!-- Suggested Friends -->
        <div class="card sticky-top" style="top: 20px; z-index: 1;"> 
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Friend suggestion</h5>
                </div>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;"> <!-- Added scrollable container -->
                <?php if (count($follow_suggestions) > 0) { 
                    foreach ($follow_suggestions as $suser) { ?>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <a href="?u=<?= $suser['username'] ?>" class="d-flex align-items-center text-decoration-none text-dark">
                                    <img src="assets/images/profile/<?= $suser['profile_pic'] ?>" alt="" width="40" height="40" class="rounded-circle me-3">
                                    <div>
                                        <h6 class="mb-0"><?= $suser['first_name'] ?> <?= $suser['last_name'] ?></h6>
                                        <small class="text-muted">@<?= $suser['username'] ?></small>
                                    </div>
                                </a>
                            </div>
                            <button class="btn btn-sm btn-primary followbtn p-1 mt-2" data-user-id='<?= $suser['id'] ?>'>
                                <small>Follow</small>
                            </button>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="text-center py-3">
                        <i class="bi bi-people display-5 text-muted"></i>
                        <p class="text-muted mt-2">No suggestions available</p>
                    </div>
                <?php } ?>
            </div>
        </div>
       

    </div>
  
    <!-- Create Post Modal -->
    <div class="modal fade" id="addpost" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add New Post</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img src="" style="display:none" id="post_img" class="w-100 rounded border">
                            <form method="post" action="assets/php/actions.php?addpost" enctype="multipart/form-data">
                                <div class="my-3">
                                    <input class="form-control" name="post_img" type="file" id="select_post_img">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Say Something</label>
                                    <textarea name="post_text" class="form-control" id="exampleFormControlTextarea1" rows="1"></textarea>
                                </div>
                                
                                <!-- Centered Post Button -->
                                <div class="d-flex justify-content-center">
                                    <button type="submit" class="btn btn-primary px-4">Post</button>
                                </div>
                            </form>
                        </div>
                </div>
        </div>
    </div>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <script>
    document.querySelectorAll('.copy-share-link').forEach(btn => {
        btn.addEventListener('click', () => {
            const postId = btn.getAttribute('data-post-id');
            const url = window.location.origin + "/post.php?id=" + postId;

            navigator.clipboard.writeText(url).then(() => {
                alert("Link copied to clipboard!");
            }).catch(() => {
                alert("Failed to copy link.");
            });
        });
    });
    </script>
</body>
</html>