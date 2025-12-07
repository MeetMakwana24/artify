<?php
global $profile;
global $profile_post;
global $user;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?> | Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --border-radius: 12px;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        
        .profile-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .profile-pic {
            width: 150px;
            height: 150px;
            border: 4px solid white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .profile-pic:hover {
            transform: scale(1.05);
        }
        
        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .post-card {
            border-radius: var(--border-radius);
            overflow: hidden;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        
        .post-card:hover {
            transform: scale(1.02);
        }
        
        .action-btn {
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 12px 20px;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
            background: transparent;
        }
        
        .bio-text {
            line-height: 1.6;
            color: #495057;
        }
        
        @media (max-width: 768px) {
            .profile-pic {
                width: 120px;
                height: 120px;
            }
        }
        
        /*.profile-content {
            position: relative;
            top: -50px; 
           /* margin-bottom: -50px;  */
        /*}*/

        .profile-header-container {
        position: relative;
        margin-bottom: 60px;
    }
    
    .profile-banner {
        height: 300px;
        width: 100%;
        background-size: cover;
        background-position: center;
        border-radius: 0 0 var(--border-radius) var(--border-radius);
        position: relative;
    }
    
    .banner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
        border-radius: 0 0 var(--border-radius) var(--border-radius);
    }
    
    .profile-content {
        position: relative;
        z-index: 2;
        margin-top: -100px;
    }
    
    .profile-pic-container {
        position: relative;
        display: inline-block;
    }
    
    .profile-pic {
        width: 150px;
        height: 150px;
        border: 4px solid white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
        background-color: white; /* Fallback if image doesn't load */
    }
    
    @media (max-width: 768px) {
        .profile-banner {
            height: 200px;
        }
        
        .profile-content {
            margin-top: -80px;
        }
        
        .profile-pic {
            width: 120px;
            height: 120px;
        }
    }
    </style>
</head>
<body>
    <!-- Profile Header Section -->
    <div class="profile-header-container">
    <!-- Banner Image -->
    <div class="profile-banner" style="background-image: url('assets/images/banner/<?= $profile['banner'] ?>');">
        <div class="banner-overlay"></div>
    </div>
    
    <!-- Profile Content -->
    <div class="container profile-content">
        <div class="row align-items-center">
            <!-- Profile Picture Column -->
            <div class="col-md-2 text-center text-md-start mb-3 mb-md-0">
                <div class="profile-pic-container">
                    <img src="assets/images/profile/<?= htmlspecialchars($profile['profile_pic']) ?>" 
                         class="profile-pic rounded-circle object-fit-cover"
                         alt="<?= htmlspecialchars($profile['first_name']) ?>'s profile picture">
                </div>
            </div>
                
                <div class="col-md-7">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center mb-2">
                            <h1 class="h3 mb-0 me-3 text-white"><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></h1>
                            
                            <?php if($user['id'] != $profile['id'] && !checkBS($profile['id'])): ?>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-circle p-1" type="button" 
                                            id="profileActions" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="profileActions">
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                                               data-bs-target="#chatbox" onclick="popchat(<?= $profile['id'] ?>)">
                                                <i class="bi bi-chat-left-text me-2"></i>Message
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-danger" 
                                               href="assets/php/actions.php?block=<?= $profile['id'] ?>&username=<?= $profile['username'] ?>">
                                                <i class="bi bi-slash-circle me-2"></i>Block
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <span class="text-light mb-3">@<?= htmlspecialchars($profile['username']) ?></span>
                        
                        <?php if(!empty($profile['bio'])): ?>
                            <p class="bio-text mb-3"><?= nl2br(htmlspecialchars($profile['bio'])) ?></p>
                        <?php endif; ?>
                        
                        <div class="d-flex flex-wrap gap-2">
                            <?php if(!checkBS($profile['id'])): ?>
                                <div class="stats-card px-3 py-2 text-center">
                                    <div class="fw-bold"><?= count($profile_post) ?></div>
                                    <small class="text-muted">Posts</small>
                                </div>
                                <div class="stats-card px-3 py-2 text-center" 
                                     data-bs-toggle="modal" data-bs-target="#follower_list">
                                    <div class="fw-bold"><?= count($profile['followers']) ?></div>
                                    <small class="text-muted">Followers</small>
                                </div>
                                <div class="stats-card px-3 py-2 text-center" 
                                     data-bs-toggle="modal" data-bs-target="#following_list">
                                    <div class="fw-bold"><?= count($profile['following']) ?></div>
                                    <small class="text-muted">Following</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mt-3 mt-md-0">
                    <?php if($user['id'] != $profile['id']): ?>
                        <div class="d-flex flex-column gap-2">
                            <?php if(checkBlockStatus($user['id'], $profile['id'])): ?>
                                <button class="btn btn-outline-light action-btn unblockbtn" 
                                        data-user-id="<?= $profile['id'] ?>">
                                    <i class="bi bi-unlock me-1"></i> Unblock
                                </button>
                            <?php elseif(checkBlockStatus($profile['id'], $user['id'])): ?>
                                <div class="alert alert-danger py-2 mb-0" role="alert">
                                    <i class="bi bi-x-octagon-fill me-1"></i> 
                                    @<?= htmlspecialchars($profile['username']) ?> blocked you
                                </div>
                            <?php elseif(checkFollowStatus($profile['id'])): ?>
                                <button class="btn btn-light action-btn unfollowbtn" 
                                        data-user-id="<?= $profile['id'] ?>">
                                    <i class="bi bi-person-dash-fill me-1"></i> Following
                                </button>
                                <button class="btn btn-light action-btn shadow-sm" 
                                href="#" data-bs-toggle="modal" 
                                data-bs-target="#chatbox" onclick="popchat(<?= $profile['id'] ?>)">
                                    <i class="bi bi-envelope-fill me-1"></i> Message
                                </button>
                            <?php else: ?>
                                <button class="btn btn-primary action-btn followbtn" 
                                        data-user-id="<?= $profile['id'] ?>">
                                    <i class="bi bi-person-plus-fill me-1"></i> Follow
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <a href="?editprofile" class="btn btn-light action-btn">
                            <i class="bi bi-pencil-fill me-1"></i> Edit Profile
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container my-4">
        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="posts-tab" data-bs-toggle="tab" 
                        data-bs-target="#posts" type="button" role="tab">
                    <i class="bi bi-grid-fill me-1"></i> Posts
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="about-tab" data-bs-toggle="tab" 
                        data-bs-target="#about" type="button" role="tab">
                    <i class="bi bi-info-circle-fill me-1"></i> About
                </button>
            </li>
            <!--<li class="nav-item" role="presentation">
                <button class="nav-link" id="photos-tab" data-bs-toggle="tab" 
                        data-bs-target="#photos" type="button" role="tab">
                    <i class="bi bi-images me-1"></i> Photos
                </button>
            </li>-->
        </ul>
        
        <!-- Tab Content -->
        <div class="tab-content" id="profileTabsContent">
            <!-- Posts Tab -->
            <div class="tab-pane fade show active" id="posts" role="tabpanel">
                <?php if(checkBS($profile['id'])): ?>
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-lock-fill me-1"></i> This account is private
                    </div>
                <?php elseif(empty($profile_post)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-camera text-muted" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">No Posts Yet</h4>
                        <?php if($user['id'] == $profile['id']): ?>
                            <p class="text-muted">Share your first photo or video</p>
                            <a class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addpost">
                                <i class="bi bi-plus-circle-fill me-1"></i> Create Post
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach($profile_post as $post): 
                            $likes = getLikes($post['id']);
                        ?>
                            <div class="col-md-4 col-6">
                                <div class="post-card position-relative">
                                    <img src="assets/images/posts/<?= htmlspecialchars($post['post_img']) ?>" 
                                         class="img-fluid w-100" 
                                         style="aspect-ratio: 1/1; object-fit: cover;"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#postview<?= $post['id'] ?>"
                                         alt="Post image">
                                    
                                    <div class="position-absolute bottom-0 start-0 end-0 p-2" 
                                         style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent)">
                                        <div class="d-flex justify-content-between align-items-center text-white">
                                            <span>
                                                <i class="bi bi-heart-fill me-1"></i> <?= count($likes) ?>
                                            </span>
                                            <span>
                                                <i class="bi bi-chat-fill me-1"></i> <?= count(getComments($post['id'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Post Modal -->
                            <div class="modal fade" id="postview<?= $post['id'] ?>" tabindex="-1" 
                                 aria-labelledby="postModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-body p-0">
                                            <div class="row g-0">
                                                <!-- Post Image -->
                                                <div class="col-md-8">
                                                    <img src="assets/images/posts/<?= htmlspecialchars($post['post_img']) ?>" 
                                                         class="img-fluid w-100" 
                                                         style="max-height: 80vh; object-fit: contain;"
                                                         alt="Post image">
                                                </div>
                                                
                                                <!-- Post Details -->
                                                <div class="col-md-4 d-flex flex-column border-start">
                                                    <!-- Post Header -->
                                                    <div class="d-flex align-items-center p-3 border-bottom">
                                                        <img src="assets/images/profile/<?= htmlspecialchars($profile['profile_pic']) ?>" 
                                                             alt="" height="40" width="40" 
                                                             class="rounded-circle me-2">
                                                        <div>
                                                            <h6 class="mb-0"><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></h6>
                                                            <small class="text-muted">@<?= htmlspecialchars($profile['username']) ?></small>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Post Caption -->
                                                    <?php if(!empty($post['post_text'])): ?>
                                                        <div class="p-3 border-bottom">
                                                            <div class="d-flex">
                                                                <img src="assets/images/profile/<?= htmlspecialchars($profile['profile_pic']) ?>" 
                                                                     alt="" height="32" width="32" 
                                                                     class="rounded-circle me-2">
                                                                <div>
                                                                    <p class="mb-0">
                                                                        <strong><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></strong>
                                                                        <?= htmlspecialchars($post['post_text']) ?>
                                                                    </p>
                                                                    <small class="text-muted"><?= show_time($post['created_at']) ?></small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Comments Section -->
                                                    <div class="flex-grow-1 overflow-auto" 
                                                         style="max-height: 300px;">
                                                        <?php 
                                                        $comments = getComments($post['id']);
                                                        if(empty($comments)): ?>
                                                            <div class="text-center py-4 text-muted">
                                                                <i class="bi bi-chat-left-text" style="font-size: 2rem;"></i>
                                                                <p class="mt-2">No comments yet</p>
                                                            </div>
                                                        <?php else: ?>
                                                            <?php foreach($comments as $comment): 
                                                                $cuser = getUser($comment['user_id']);
                                                            ?>
                                                                <div class="d-flex p-3">
                                                                    <img src="assets/images/profile/<?= htmlspecialchars($cuser['profile_pic']) ?>" 
                                                                         alt="" height="32" width="32" 
                                                                         class="rounded-circle me-2">
                                                                    <div>
                                                                        <p class="mb-0">
                                                                            <strong>
                                                                                <a href="?u=<?= htmlspecialchars($cuser['username']) ?>" 
                                                                                   class="text-decoration-none text-dark">
                                                                                    @<?= htmlspecialchars($cuser['username']) ?>
                                                                                </a>
                                                                            </strong>
                                                                            <?= htmlspecialchars($comment['comment']) ?>
                                                                        </p>
                                                                        <small class="text-muted"><?= show_time($comment['created_at']) ?></small>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <!-- Post Actions -->
                                                    <div class="p-3 border-top">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <div>
                                                                <button class="btn btn-sm btn-outline-secondary like-btn me-2" 
                                                                        data-post-id="<?= $post['id'] ?>">
                                                                    <i class="bi bi-heart<?= in_array($user['id'], array_column($likes, 'user_id')) ? '-fill text-danger' : '' ?>"></i>
                                                                    Like
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-secondary focus-comment">
                                                                    <i class="bi bi-chat-left-text"></i> Comment
                                                                </button>
                                                            </div>
                                                            <button class="btn btn-sm btn-outline-secondary">
                                                                <i class="bi bi-share copy-share-link" title="Copy link" style="cursor: pointer;" data-post-id="<?= $post['id'] ?>"></i>
                                                            </button>
                                                        </div>
                                                        
                                                        <!-- Comment Form -->
                                                        <?php if(checkFollowStatus($profile['id']) || $profile['id'] == $user['id']): ?>
                                                            <div class="input-group p-2 <?= $post['post_text'] ? 'border-top' : '' ?>">
                                                                <input type="text" class="form-control rounded-0 border-0 comment-input" placeholder="say something.."
                                                                    aria-label="Recipient's username" aria-describedby="button-addon2">
                                                                <button class="btn btn-outline-primary rounded-0 border-0 add-comment" 
                                                                    data-page='profile' 
                                                                    data-cs="comment-section<?= $post['id'] ?>" 
                                                                    data-post-id="<?= $post['id'] ?>" 
                                                                    type="button" id="button-addon2">
                                                                    Post
                                                                </button>
                                                            </div>

                                                        <?php else: ?>
                                                            <div class="alert alert-info py-2 mb-0 text-center">
                                                                Follow to comment
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- About Tab -->
           <!-- About Tab Section -->
           <div class="tab-pane fade" id="about" role="tabpanel">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4"><i class="bi bi-info-circle-fill me-2"></i>About</h5>
                        
                        <div class="mb-4">
                            <h6 class="text-muted mb-3"><i class="bi bi-person-lines-fill me-2"></i>Basic Info</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">First Name</p>
                                    <p><?= htmlspecialchars($profile['first_name']) ?></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Last Name</p>
                                    <p><?= htmlspecialchars($profile['last_name']) ?></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Username</p>
                                    <p>@<?= htmlspecialchars($profile['username']) ?></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Gender</p>
                                    <p>
                                        <?php if(isset($profile['gender'])): ?>
                                            <?php 
                                            $genderInfo = match((int)$profile['gender']) {
                                                1 => ['text' => 'Male', 'icon' => 'bi-gender-male'],
                                                2 => ['text' => 'Female', 'icon' => 'bi-gender-female'],
                                                default => ['text' => 'Other', 'icon' => 'bi-gender-trans']
                                            };
                                            ?>
                                            <i class="bi <?= $genderInfo['icon'] ?> me-1"></i>
                                            <?= htmlspecialchars($genderInfo['text']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not specified</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                
                                <!-- Date of Birth Section -->
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Date of Birth</p>
                                    <p>
                                        <?php if(!empty($profile['dob'])): ?>
                                            <?php 
                                            $dob = new DateTime($profile['dob']);
                                            $today = new DateTime();
                                            $age = $today->diff($dob)->y;
                                            ?>
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= $dob->format('F j, Y') ?> 
                                            <span class="text-muted">(<?= $age ?> years old)</span>
                                        <?php else: ?>
                                            <span class="text-muted">Not specified</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <p class="mb-1 text-muted">Member Since</p>
                                    <p><?= date('F Y', strtotime($profile['created_at'])) ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <?php if(!empty($profile['bio'])): ?>
                            <div class="mb-4">
                                <h6 class="text-muted mb-3"><i class="bi bi-pencil-fill me-2"></i>Bio</h6>
                                <p class="bio-text"><?= nl2br(htmlspecialchars($profile['bio'])) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($user['id'] == $profile['id']): ?>
                            <a href="?editprofile" class="btn btn-primary">
                                <i class="bi bi-pencil-fill me-1"></i> Edit Profile
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>  
            <!-- Photos Tab -->
            <div class="tab-pane fade" id="photos" role="tabpanel">
                <?php if(empty($profile_post)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-images text-muted" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">No Photos Yet</h4>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach($profile_post as $post): ?>
                            <div class="col-md-3 col-6">
                                <div class="post-card">
                                    <img src="assets/images/posts/<?= htmlspecialchars($post['post_img']) ?>" 
                                         class="img-fluid w-100 rounded" 
                                         style="aspect-ratio: 1/1; object-fit: cover;"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#postview<?= $post['id'] ?>"
                                         alt="Post image">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Followers Modal -->
    <div class="modal fade" id="follower_list" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Followers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if(empty($profile['followers'])): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-people text-muted" style="font-size: 2rem;"></i>
                            <p class="mt-2">No followers yet</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($profile['followers'] as $f): 
                                $fuser = getUser($f['follower_id']);
                                $fbtn = '';
                                
                                if(checkFollowStatus($f['follower_id'])):
                                    $fbtn = '<button class="btn btn-sm btn-danger unfollowbtn" data-user-id="'.$fuser['id'].'">Following</button>';
                                elseif($user['id'] == $f['follower_id']):
                                    $fbtn = '';
                                else:
                                    $fbtn = '<button class="btn btn-sm btn-primary followbtn" data-user-id="'.$fuser['id'].'">Follow</button>';
                                endif;
                            ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <img src="assets/images/profile/<?= htmlspecialchars($fuser['profile_pic']) ?>" 
                                             alt="" height="40" width="40" 
                                             class="rounded-circle me-3">
                                            <div>
                                                <h6 class="mb-0">
                                                    <a href="?u=<?= urlencode($fuser['username']) ?>" class="text-decoration-none text-dark">
                                                        <?= htmlspecialchars($fuser['first_name'] . ' ' . $fuser['last_name']) ?>
                                                    </a>
                                                </h6>
                                                <small class="text-muted">
                                                    <a href="?u=<?= urlencode($fuser['username']) ?>" class="text-decoration-none text-muted">
                                                        @<?= htmlspecialchars($fuser['username']) ?>
                                                    </a>
                                                </small>
                                            </div>
                                    </div>
                                    <?= $fbtn ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Following Modal -->
    <div class="modal fade" id="following_list" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Following</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if(empty($profile['following'])): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-person text-muted" style="font-size: 2rem;"></i>
                            <p class="mt-2">Not following anyone yet</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach($profile['following'] as $f): 
                                $fuser = getUser($f['user_id']);
                                $fbtn = '';
                                
                                if(checkFollowStatus($f['user_id'])):
                                    $fbtn = '<button class="btn btn-sm btn-danger unfollowbtn" data-user-id="'.$fuser['id'].'">Following</button>';
                                elseif($user['id'] == $f['user_id']):
                                    $fbtn = '';
                                else:
                                    $fbtn = '<button class="btn btn-sm btn-primary followbtn" data-user-id="'.$fuser['id'].'">Follow</button>';
                                endif;
                            ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <img src="assets/images/profile/<?= htmlspecialchars($fuser['profile_pic']) ?>" 
                                             alt="" height="40" width="40" 
                                             class="rounded-circle me-3">
                                             <div>
                                            <h6 class="mb-0">
                                                <a href="?u=<?= urlencode($fuser['username']) ?>" class="text-decoration-none text-dark">
                                                    <?= htmlspecialchars($fuser['first_name'] . ' ' . $fuser['last_name']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">
                                                <a href="?u=<?= urlencode($fuser['username']) ?>" class="text-decoration-none text-muted">
                                                    @<?= htmlspecialchars($fuser['username']) ?>
                                                </a>
                                            </small>
                                        </div>

                                    </div>
                                    <?= $fbtn ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add your JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // Follow/Unfollow buttons
            document.querySelectorAll('.followbtn, .unfollowbtn, .unblockbtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const isFollow = this.classList.contains('followbtn');
                    const isUnfollow = this.classList.contains('unfollowbtn');
                    const isUnblock = this.classList.contains('unblockbtn');
                    
                    fetch(`assets/php/actions.php?${isFollow ? 'follow' : isUnfollow ? 'unfollow' : 'unblock'}=${userId}`)
                        .then(response => response.json())
                        .then(data => {
                            if(data.success) {
                                location.reload();
                            }
                        });
                });
            });
            
            // Like buttons
            document.querySelectorAll('.like-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const postId = this.dataset.postId;
                    const icon = this.querySelector('i');
                    const isLiked = icon.classList.contains('bi-heart-fill');
                    
                    fetch(`assets/php/actions.php?${isLiked ? 'unlike' : 'like'}=${postId}`)
                        .then(response => response.json())
                        .then(data => {
                            if(data.success) {
                                icon.classList.toggle('bi-heart');
                                icon.classList.toggle('bi-heart-fill');
                                icon.classList.toggle('text-danger');
                            }
                        });
                });
            });
            
            // Comment forms
            document.querySelectorAll('.comment-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const postId = this.dataset.postId;
                    const input = this.querySelector('input');
                    const comment = input.value.trim();
                    
                    if(comment) {
                        fetch(`assets/php/actions.php?comment=${postId}&text=${encodeURIComponent(comment)}`)
                            .then(response => response.json())
                            .then(data => {
                                if(data.success) {
                                    location.reload();
                                }
                            });
                    }
                });
            });
            
            // Focus comment input when comment button is clicked
            document.querySelectorAll('.focus-comment').forEach(btn => {
                btn.addEventListener('click', function() {
                    const modal = this.closest('.modal');
                    const input = modal.querySelector('.comment-form input');
                    input.focus();
                });
            });
        });
    </script>
</body>
</html>