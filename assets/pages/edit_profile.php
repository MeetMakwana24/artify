<?php global $user;?>

<!--<style>
  body {
    background-image: url('assets/images/bg.jpg');
    background-size: cover;
    background-attachment: fixed;
    background-position: center;
    min-height: 100vh;
  }
  
  .card {
    background-color: rgba(255, 255, 255, 0.100); /* Slightly transparent white */
    border: none;
  }
  
  /* Keep your existing styles */
  .position-relative {
    position: relative;
  }
  /* ... other existing styles ... */
</style>-->
<div class="container mt-4">
  <div class="card shadow p-4 rounded-4">
  <div class="position-relative">
  <!-- Banner -->
  <img src="assets/images/banner/<?=$user['banner']?>" class="img-fluid w-100 rounded-top" style="height: 250px; object-fit: cover;" alt="Banner">

  <!-- Profile Picture (left side) -->
  <img src="assets/images/profile/<?=$user['profile_pic']?>" 
       class="rounded-circle border border-3 position-absolute" 
       style="height: 200px; width: 200px; top: 130px; left: 30px; object-fit: cover;" 
       alt="Profile Picture">
</div>

  <div class="mt-4 text-center">
    <h4 class="mt-5 pt-4">Edit Profile</h4>
  </div>



    <form method="post" action="assets/php/actions.php?updateprofile" enctype="multipart/form-data">
      <!-- Change Picture -->
      <div class="mb-3">
        <label class="form-label">Change Profile Picture</label>
        <input class="form-control" type="file" name="profile_pic" id="formFile">
      </div>
      <?=showError('profile_pic')?>

      <!-- Add banner -->
      <div class="mb-3">
        <label class="form-label">Change banner</label>
        <input class="form-control" type="file" name="banner" id="formFile">
      </div>
      <?=showError('banner')?>

      <!-- Name Fields -->
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" value="<?=$user['first_name']?>" class="form-control rounded-0" placeholder="username/email">
        </div>
        <div class="col-md-6">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" value="<?=$user['last_name']?>" class="form-control rounded-0" placeholder="username/email">
        </div>
      </div>
      <?=showError('first_name')?>
      <?=showError('last_name')?>

      <!-- Gender -->
    <div class="mb-3">
      <label class="form-label d-block">Gender</label>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="genderMale" value="1" <?=$user['gender']==1?'checked':''?>>
        <label class="form-check-label" for="genderMale">Male</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="2" <?=$user['gender']==2?'checked':''?>>
        <label class="form-check-label" for="genderFemale">Female</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="genderOther" value="0" <?=$user['gender']==0?'checked':''?>>
        <label class="form-check-label" for="genderOther">Other</label>
      </div>
    </div>


      <!-- Email & Username -->
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" value="<?=$user['email']?>" class="form-control rounded-0" placeholder="email" readonly>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" value="<?=$user['username']?>" name="username" class="form-control rounded-0" placeholder="username/email">
      </div>

        <!-- Phone Number -->
      <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" value="<?= $user['phone'] ?? '' ?>" class="form-control rounded-0" placeholder="Enter phone number">
      </div>
      <?=showError('phone')?>
      
      <!-- Date of Birth -->
      <?php $today = date('Y-m-d'); ?>
      <div class="mb-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="dob" value="<?=$user['dob'] ?? '' ?>" max="<?=date('Y-m-d')?>" class="form-control rounded-0">
      </div>
      <?=showError('dob')?>

      <!-- Password -->
      <div class="mb-3 position-relative">
        <label class="form-label">New Password</label>
        <div class="input-group">
        <input type="password" name="password" class="form-control pe-5" id="passwordInput">
        <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword" style="cursor: pointer;"></i>
      </div>
</div>
      <!-- Submit Button -->
      <div class="text-center">
        <button class="btn btn-primary px-4">Save Changes</button>
      </div>
    </form>
  </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("passwordInput");

  togglePassword.addEventListener("click", () => {
    const type = passwordInput.type === "password" ? "text" : "password";
    passwordInput.type = type;
    togglePassword.classList.toggle("bi-eye");
    togglePassword.classList.toggle("bi-eye-slash");
  });
</script>

<?php if (isset($_GET['success'])): ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Profile Updated!',
    text: 'Your changes have been saved successfully.',
    confirmButtonColor: '#3085d6'
  });
</script>
<?php endif; ?>
