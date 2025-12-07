<?php if (isset($_SESSION['Auth'])): ?>

<!-- Add New Post Modal -->
<div class="modal fade" id="addpost" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Post</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <img src="" id="post_img" class="w-100 rounded border" style="display: none;">
        <form method="post" action="assets/php/actions.php?addpost" enctype="multipart/form-data">
          <div class="my-3">
            <input class="form-control" name="post_img" type="file" id="select_post_img">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Say Something</label>
            <textarea name="post_text" class="form-control" id="exampleFormControlTextarea1" rows="1"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Post</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Notifications Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="notification_sidebar" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Notifications</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
    <?php
      $notifications = getNotifications();
      if (empty($notifications)):
    ?>
      <div class="text-center text-muted mt-5">
        <i class="bi bi-bell-slash fs-1"></i>
        <p class="mt-2">No notifications</p>
      </div>
    <?php
      else:
        foreach ($notifications as $not):
          $time = $not['created_at'];
          $fuser = getUser($not['from_user_id']);
          $postAttr = $not['post_id'] ? 'data-bs-toggle="modal" data-bs-target="#postview'.$not['post_id'].'"' : '';
    ?>
      <div class="d-flex justify-content-between border-bottom">
        <div class="d-flex align-items-center p-2">
          <img src="assets/images/profile/<?= $fuser['profile_pic'] ?>" alt="" height="40" width="40" class="rounded-circle border">
          <div class="ms-2 d-flex flex-column justify-content-center" <?= $postAttr ?>>
            <a href="?u=<?= $fuser['username'] ?>" class="text-decoration-none text-dark">
              <h6 class="mb-0 small"><?= $fuser['first_name'] . ' ' . $fuser['last_name'] ?></h6>
            </a>
            <p class="mb-0 small <?= $not['read_status'] ? 'text-muted' : '' ?>">
              @<?= $fuser['username'] ?> <?= $not['message'] ?>
            </p>
            <time class="timeago text-small <?= $not['read_status'] ? 'text-muted' : '' ?>" datetime="<?= $time ?>"></time>
          </div>
        </div>
        <div class="d-flex align-items-center">
          <?php if ($not['read_status'] == 0): ?>
            <div class="p-1 bg-primary rounded-circle"></div>
          <?php elseif ($not['read_status'] == 2): ?>
            <span class="badge bg-danger">Post Deleted</span>
          <?php endif; ?>
        </div>
      </div>
    <?php
        endforeach;
      endif;
    ?>
  </div>

</div>

<!-- Messages Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="message_sidebar" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Messages</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" id="chatlist">
  <div class="text-center py-4 text-muted">
    <i class="bi bi-chat-square-text fs-1"></i>
    <p class="mt-2">No messages yet</p>
  </div>
    <!-- Chat list dynamically loaded -->
  </div>
</div>

<!-- Chatbox Modal -->
<div class="modal fade" id="chatbox" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content shadow-lg rounded-4">
      
      <!-- Header -->
      <div class="modal-header bg-light d-flex align-items-center">
        <a href="#" id="cplink" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
          <img src="assets/images/profile/default_profile.jpg" id="chatter_pic" height="45" width="45" class="rounded-circle border">
          <div>
            <h6 class="m-0 fw-semibold" id="chatter_name">Loading...</h6>
            <small class="text-muted">@<span id="chatter_username">loading..</span></small>
          </div>
        </a>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Chat Body -->
      <div class="modal-body d-flex flex-column-reverse px-3 py-2 gap-3 bg-white" id="user_chat" style="min-height: 300px;">
        loading..
      </div>

      <!-- Footer -->
      <div class="modal-footer flex-column bg-light">
        
        <!-- Error message -->
        <p id="blerror" class="text-danger text-center mb-2 d-none">
          <i class="bi bi-x-octagon-fill me-1"></i> You are not allowed to send messages to this user anymore
        </p>
        
        <!-- Message input -->
        <div class="input-group">
          <input type="text" class="form-control rounded-start-pill border-end-0" id="msginput" placeholder="Type a message...">
          <button class="btn btn-primary rounded-end-pill" id="sendmsg" data-user-id="0" type="button">Send</button>
        </div>
        
      </div>

    </div>
  </div>
</div>

<?php endif; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/jquery.timeago.js"></script>
<script src="assets/js/custom.js?v=<?= time() ?>"></script>

</body>
</html>