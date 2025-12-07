<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Artify</title>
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

    .login {
      position: relative;
      height: 100vh;
      display: grid;
      align-items: center;
    }

    
  

    .login__img {
      position: absolute;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      z-index: -1;
    }

    .login__form {
      position: relative;
      background-color: hsla(0, 0%, 10%, 0.100);
      opacity: 80%;
      border: 2px solid var(--white-color);
      margin-inline: 1.5rem;
      padding: 2.5rem 1.5rem;
      border-radius: 1rem;
      backdrop-filter: blur(8px);
      max-width: 500px;
      margin: 0 auto;
    }

    .login__title {
      text-align: center;
      font-size: var(--h1-font-size);
      font-weight: var(--font-medium);
      margin-bottom: 2rem;
    }

    .login__content, .login__box {
      display: grid;
    }

    .login__content {
      row-gap: 1.75rem;
      margin-bottom: 1.5rem;
    }

    .login__box {
      grid-template-columns: max-content 1fr;
      align-items: center;
      column-gap: 0.75rem;
      border-bottom: 2px solid var(--white-color);
    }

    .login__icon, .login__eye {
      font-size: 1.25rem;
    }

    .login__input {
      width: 100%;
      padding-block: 0.8rem;
      background: none;
      color: var(--white-color);
      position: relative;
      z-index: 1;
      border: none;
      outline: none;
    }

    .login__box-input {
      position: relative;
    }

    .login__label {
      position: absolute;
      left: 0;
      top: 13px;
      font-weight: var(--font-medium);
      transition: top 0.3s, font-size 0.3s;
      pointer-events: none;
    }

    .login__eye {
      position: absolute;
      right: 0;
      top: 18px;
      z-index: 10;
      cursor: pointer;
    }

    .login__box:nth-child(2) input {
      padding-right: 1.8rem;
    }

    .login__check, .login__check-group {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .login__check {
      margin-bottom: 1.5rem;
    }

    .login__check-label, .login__forgot, .login__register {
      font-size: var(--small-font-size);
    }

    .login__check-group {
      column-gap: 0.5rem;
    }

    .login__check-input {
      width: 16px;
      height: 16px;
    }

    .login__forgot {
      color: var(--white-color);
    }

    .login__forgot:hover {
      text-decoration: underline;
    }

    .login__button {
      width: 100%;
      padding: 1rem;
      border-radius: 0.5rem;
      background-color: var(--white-color);
      font-weight: var(--font-medium);
      cursor: pointer;
      margin-bottom: 2rem;
      border: none;
      transition: all 0.3s ease;
    }

    .login__button:hover {
      background-color: rgba(255, 255, 255, 0.9);
    }

    .login__register {
      text-align: center;
    }

    .login__register a {
      color: var(--white-color);
      font-weight: var(--font-medium);
    }

    .login__register a:hover {
      text-decoration: underline;
    }

    .login__input:focus + .login__label,
    .login__input:not(:placeholder-shown) + .login__label {
      top: -12px;
      font-size: var(--small-font-size);
    }

    .error-message {
      color: #ff6b6b;
      font-size: 0.8rem;
      margin-top: 0.25rem;
    }

    @media screen and (min-width: 576px) {
      .login__form {
        width: 432px;
        padding: 4rem 3rem 3.5rem;
        border-radius: 1.5rem;
      }
      .login__title {
        font-size: 2rem;
      }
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
  <div class="login">
  <div class="slideshow">
  <div class="slideshow-track">
    <div class="slide" style="background-image: url('assets/images/login bg/login bg.jpg');"></div>
    <div class="slide" style="background-image: url('assets/images/login bg/login bg2.jpg');"></div>
    <div class="slide" style="background-image: url('assets/images/login bg/login bg3.jpg');"></div>
  </div>
</div>
  <!--<img src="assets/images/login bg2.jpg" alt="login image" class="login__img">-->
  

    <form method="post" action="assets/php/actions.php?login" class="login__form">
      <h1 class="login__title">Login</h1>

      <div class="login__content">
        <div class="login__box">
          <i class="ri-user-line login__icon"></i>
          
          <div class="login__box-input">
            <input type="text" name="username_email" value="<?=showFormData('username_email')?>" class="login__input" id="login-email" placeholder="">
            <label for="login-email" class="login__label">Username/Email</label>
          </div>
        </div>
        <?=showError('username_email')?>

        <div class="login__box">
          <i class="ri-lock-2-line login__icon"></i>

          <div class="login__box-input">
            <input type="password" name="password" class="login__input" id="login-pass" placeholder="">
            <label for="login-pass" class="login__label">Password</label>
            <i class="ri-eye-off-line login__eye" id="login-eye"></i>
          </div>
        </div>
        <?=showError('password')?>
        <?=showError('checkuser')?>
      </div>

      <div class="login__check">
        <div class="login__check-group">
          <input type="checkbox" class="login__check-input" id="rememberMe" name="remember">
          <label for="rememberMe" class="login__check-label">Remember me</label>
        </div>

        <a href="?forgotpassword&newfp" class="login__forgot">Forgot Password?</a>
      </div>

      <button type="submit" class="login__button">Login</button>

      <p class="login__register">
        Don't have an account? <a href="?signup">Register</a>
      </p>
    </form>
  </div>

  <script>
// Initialize everything when DOM loads
document.addEventListener('DOMContentLoaded', function() {
    // Show/Hide Password
    const showHiddenPass = (loginPass, loginEye) => {
      const input = document.getElementById(loginPass),
            iconEye = document.getElementById(loginEye)

      iconEye.addEventListener('click', () => {
        if(input.type === 'password') {
          input.type = 'text'
          iconEye.classList.add('ri-eye-line')
          iconEye.classList.remove('ri-eye-off-line')
        } else {
          input.type = 'password'
          iconEye.classList.remove('ri-eye-line')
          iconEye.classList.add('ri-eye-off-line')
        }
      })
    }

    showHiddenPass('login-pass', 'login-eye')

    // Focus on first input field when page loads
    document.getElementById('login-email').focus()
      
    // Float labels functionality
    document.querySelectorAll('.login__input').forEach(input => {
      input.addEventListener('focus', function() {
        this.nextElementSibling.style.top = '-12px'
        this.nextElementSibling.style.fontSize = 'var(--small-font-size)'
      })
      
      if(input.value !== '') {
        input.nextElementSibling.style.top = '-12px'
        input.nextElementSibling.style.fontSize = 'var(--small-font-size)'
      }
    })
})
</script>

</body>
</html>