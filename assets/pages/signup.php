<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up | Artify</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css">
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap");
    
    :root {
      --white-color: hsl(0,0%,100%);
      --black-color: hsl(0, 0% , 0%);
      --body-font: "Poppins", sans-serif; 
      --h1-font-size: 1.75rem;
      --normal-font-size: 1rem;
      --small-font-size: .813rem;
      --font-medium: 500; 
    }

    * {
      box-sizing: border-box;
      padding: 0;
      margin: 0;
    }

    body,
    input,
    button {
      font-size: var(--normal-font-size);
      font-family: var(--body-font);
    }

    body {
      color: var(--white-color);
    }

    html, body {
  height: 100%;
  margin: 0;
  /*background: url('assets/images/login bg2.jpg') no-repeat center center fixed;*/
  background-size: cover;
  background-attachment: fixed;
}


    .signup {
      position: relative;
      height: 100vh;
      display: grid;
      align-items: center;
    }

    .signup__img {
      position: absolute;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      z-index: -1;
    }

    .signup__form {
      position: relative;
      background-color: hsla(0, 0%, 10%, 0.1);
      border: 2px solid var(--white-color);
      margin-inline: 1.5rem;
      padding: 2.5rem 1.5rem;
      border-radius: 1rem;
      backdrop-filter: blur(8px);
      opacity: 80%;
      max-width: 500px;
      margin: 0 auto;
    }

    .signup__title {
      text-align: center;
      font-size: var(--h1-font-size);
      font-weight: var(--font-medium);
      margin-bottom: 2rem;
    }

    .signup__content, .signup__box {
      display: grid;
    }

    .signup__content {
      row-gap: 1.75rem;
      margin-bottom: 1.5rem;
    }

    .signup__box {
  grid-template-columns: max-content 1fr;
  align-items: center;
  column-gap: 0.75rem;
  border-bottom: 2px solid var(--white-color);
  margin-bottom: 1.5rem;
}


    .signup__icon {
      font-size: 1.25rem;
    }

    .signup__input {
      width: 100%;
      padding-block: 0.8rem;
      background: none;
      color: var(--white-color);
      position: relative;
      z-index: 1;
      border: none;
      outline: none;
    }

    .signup__box-input {
      position: relative;
    }

    .signup__label {
      position: absolute;
      left: 0;
      top: 13px;
      font-weight: var(--font-medium);
      transition: top 0.3s, font-size 0.3s;
      pointer-events: none;
    }

    .signup__name-group {
      display: flex;
      gap: 1rem;
    }

    .signup__name-box {
      flex: 1;
    }

    .signup__gender-group {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .signup__gender-option {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .signup__gender-input {
      appearance: none;
      width: 16px;
      height: 16px;
      border: 2px solid var(--white-color);
      border-radius: 50%;
      transition: all 0.2s ease;
    }

    .signup__gender-input:checked {
      background-color: var(--white-color);
    }

    .signup__button {
      width: 100%;
      padding: 1rem;
      border-radius: 0.5rem;
      background-color: var(--white-color);
      font-weight: var(--font-medium);
      cursor: pointer;
      margin-bottom: 1rem;
      border: none;
      transition: all 0.3s ease;
    }

    .signup__button:hover {
      background-color: rgba(255, 255, 255, 0.9);
    }

    .signup__login {
      text-align: center;
      font-size: var(--small-font-size);
    }

    .signup__login a {
      color: var(--white-color);
      font-weight: var(--font-medium);
    }

    .signup__login a:hover {
      text-decoration: underline;
    }

    .signup__input:focus + .signup__label,
    .signup__input:not(:placeholder-shown) + .signup__label {
      top: -12px;
      font-size: var(--small-font-size);
    }

    .error-message {
      color: #ff6b6b;
      font-size: 0.8rem;
      margin-top: 0.25rem;
    }

    @media screen and (min-width: 576px) {
      .signup__form {
        width: 500px;
        padding: 3rem 2.5rem 2.5rem;
        border-radius: 1.5rem;
      }
      .signup__title {
        font-size: 2rem;
      }
    }

    #toggle-password {
  position: absolute;
  top: 50%;
  right: 0.5rem;
  transform: translateY(-50%);
  cursor: pointer;
  z-index: 2;
}

.slideshow {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  overflow: hidden;
  z-index: -2;
}

.slideshow-track {
  display: flex;
  width: 300%; /* 3 images */
  height: 100%;
  animation: slideShow 15s infinite linear;
}

.slide {
  width: 100vw;
  height: 100vh;
  flex-shrink: 0;
  background-size: cover;
  background-position: center;
}

.slide:nth-child(1) {
  animation-delay: 0s;
}
.slide:nth-child(2) {
  animation-delay: 5s;
}
.slide:nth-child(3) {
  animation-delay: 10s;
}

@keyframes slideShow {
  0% { transform: translateX(0); }
  33.333% { transform: translateX(0); }

  44.444% { transform: translateX(-100vw); }
  77.777% { transform: translateX(-100vw); }

  88.888% { transform: translateX(-200vw); }
  100% { transform: translateX(-200vw); }
}

  </style>
</head>
<body>
<div class="signup">
<div class="slideshow">
  <div class="slideshow-track">
    <div class="slide" style="background-image: url('assets/images/login bg/login bg.jpg');"></div>
    <div class="slide" style="background-image: url('assets/images/login bg/login bg2.jpg');"></div>
    <div class="slide" style="background-image: url('assets/images/login bg/login bg3.jpg');"></div>
  </div>
</div>
    <!--<img src="assets/images/login-bg.png" alt="signup background" class="signup__img">-->

    <form method="post" action="assets/php/actions.php?signup" class="signup__form">
      <!--<div class="d-flex justify-content-center mb-4">
        <img src="assets/images/logo-white.png" alt="" height="80">
      </div>-->
      <h1 class="signup__title">Sign Up</h1>

      <!-- Name Fields -->
      <div class="signup__name-group">
        <div class="signup__box signup__name-box">
          <i class="ri-user-line signup__icon"></i>
          <div class="signup__box-input">
            <input type="text" name="first_name" value="<?=showFormData('first_name')?>" class="signup__input" id="first-name" placeholder="">
            <label for="first-name" class="signup__label">First Name</label>
          </div>
        </div>
        <div class="signup__box signup__name-box">
          <i class="ri-user-line signup__icon"></i>
          <div class="signup__box-input">
            <input type="text" name="last_name" value="<?=showFormData('last_name')?>" class="signup__input" id="last-name" placeholder="">
            <label for="last-name" class="signup__label">Last Name</label>
          </div>
        </div>
      </div>
      <?=showError('first_name')?>
      <?=showError('last_name')?>

      <!-- Gender Selection -->
      <div class="mb-2" style="color: var(--white-color); font-size: var(--small-font-size);">
        Gender
      </div>
      <div class="signup__gender-group">
        <div class="signup__gender-option">
          <input class="signup__gender-input" type="radio" name="gender" id="male" 
              value="1" <?=isset($_SESSION['formdata'])?'':'checked'?><?=showFormData('gender')==1?'checked':''?>>
          <label for="male">Male</label>
        </div>
        <div class="signup__gender-option">
          <input class="signup__gender-input" type="radio" name="gender" id="female" 
              value="2" <?=showFormData('gender')==2?'checked':''?>>
          <label for="female">Female</label>
        </div>
        <div class="signup__gender-option">
          <input class="signup__gender-input" type="radio" name="gender" id="other" 
              value="0" <?=showFormData('gender')==0?'checked':''?>>
          <label for="other">Other</label>
        </div>
      </div>

      <!-- Email Field -->
      <div class="signup__box">
        <i class="ri-mail-line signup__icon"></i>
        <div class="signup__box-input">
          <input type="email" name="email" value="<?=showFormData('email')?>" class="signup__input" id="email" placeholder="">
          <label for="email" class="signup__label">Email</label>
        </div>
      </div>
      <?=showError('email')?>

        <!-- Phone Number Field -->
      <div class="signup__box">
        <i class="ri-phone-line signup__icon"></i>
        <div class="signup__box-input">
          <input type="text" name="phone" value="<?=showFormData('phone')?>" class="signup__input" id="phone" placeholder="">
          <label for="phone" class="signup__label">Phone Number</label>
        </div>
      </div>
      <?=showError('phone')?>

      <!-- Date of Birth Field -->
      <?php $today = date('Y-m-d'); ?>
      <div class="signup__box">
        <i class="ri-calendar-line signup__icon"></i>
        <div class="signup__box-input">
          <input type="date" name="dob" value="<?=showFormData('dob')?>" class="signup__input" id="dob" placeholder=""  max="<?=$today?>" required>
          <label for="dob" class="signup__label" style="top: -12px; font-size: var(--small-font-size);">Date of Birth</label>
        </div>
      </div>
      <?=showError('dob')?>

      <!-- Username Field -->
      <div class="signup__box">
        <i class="ri-user-3-line signup__icon"></i>
        <div class="signup__box-input">
          <input type="text" name="username" value="<?=showFormData('username')?>" class="signup__input" id="username" placeholder="">
          <label for="username" class="signup__label">Username</label>
        </div>
      </div>
      <?=showError('username')?>

    
      <!-- Password Field -->
      <div class="signup__box">
    <i class="ri-lock-2-line signup__icon"></i>
    <div class="signup__box-input">
      <input type="password" name="password" class="signup__input" id="password" placeholder="">
      <label for="password" class="signup__label">Password</label>
      <i class="ri-eye-off-line signup__icon" id="toggle-password"></i>
    </div>
  </div>

      <?=showError('password')?>

      <button type="submit" class="signup__button">Sign Up</button>

      <p class="signup__login">
        Already have an account? <a href="?login">Login</a>
      </p>
    </form>
  </div>

  <script>
    // Toggle password visibility
    document.getElementById('toggle-password').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        this.classList.remove('ri-eye-off-line');
        this.classList.add('ri-eye-line');
      } else {
        passwordInput.type = 'password';
        this.classList.remove('ri-eye-line');
        this.classList.add('ri-eye-off-line');
      }
    });

    // Float labels functionality
    document.querySelectorAll('.signup__input').forEach(input => {
      input.addEventListener('focus', function() {
        this.nextElementSibling.style.top = '-12px';
        this.nextElementSibling.style.fontSize = 'var(--small-font-size)';
      });
      
      if(input.value !== '') {
        input.nextElementSibling.style.top = '-12px';
        input.nextElementSibling.style.fontSize = 'var(--small-font-size)';
      }
    });

    // Focus on first input field when page loads
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('first-name').focus();
    });
  </script>
</body>
</html>