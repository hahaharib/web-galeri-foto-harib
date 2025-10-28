<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(270deg, #ff9a9e, #fad0c4, #fbc2eb, #a1c4fd, #c2e9fb);
      background-size: 1000% 1000%;
      animation: bgAnimation 10s infinite alternate ease-in-out;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      overflow: hidden;
      position: relative;
    }

    @keyframes bgAnimation {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .emoji {
      position: absolute;
      font-size: 2rem;
      opacity: 0.3;
      animation: float 10s infinite linear;
    }
    @keyframes float {
      from { transform: translateY(100vh); }
      to { transform: translateY(-120vh); }
    }

    /* Animasi masuk login box */
    .login-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
      width: 300px;
      text-align: center;
      z-index: 1;
      opacity: 0;
      transform: scale(0.9);
      animation: fadeIn 1.5s ease-out forwards;
    }

    @keyframes fadeIn {
      0% {
        opacity: 0;
        transform: scale(0.9) translateY(30px);
      }
      60% {
        opacity: 1;
        transform: scale(1.05) translateY(0);
      }
      100% {
        opacity: 1;
        transform: scale(1);
      }
    }

    .login-container h2 {
      margin-bottom: 20px;
      color: #333;
    }
    .login-container label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      color: #555;
    }
    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .login-container input[type="submit"] {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background: #4CAF50;
      border: none;
      border-radius: 5px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }
    .login-container input[type="submit"]:hover {
      background: #45a049;
      transform: scale(1.03);
    }
  </style>
</head>
<body>
  <!-- Emoji hiasan -->
  <span class="emoji" style="left:5%; animation-duration: 6s;">😊</span>
  <span class="emoji" style="left:15%; animation-duration: 8s;">🌸</span>
  <span class="emoji" style="left:25%; animation-duration: 5s;">✨</span>
  <span class="emoji" style="left:35%; animation-duration: 7s;">🌈</span>
  <span class="emoji" style="left:45%; animation-duration: 9s;">🔥</span>
  <span class="emoji" style="left:55%; animation-duration: 11s;">🍀</span>
  <span class="emoji" style="left:65%; animation-duration: 10s;">🎉</span>
  <span class="emoji" style="left:75%; animation-duration: 6s;">💎</span>
  <span class="emoji" style="left:85%; animation-duration: 12s;">🌟</span>
  <span class="emoji" style="left:95%; animation-duration: 7s;">❤️</span>
  <span class="emoji" style="left:95%; animation-duration: 7s;">❤️</span>


  <!-- Form Login -->
  <div class="login-container">
    <h2>Login Form</h2>
    <form action="proses_login.php" method="post">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>
      
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
      
      <input type="submit" value="Login">
    </form>
  </div>
</body>
</html>
