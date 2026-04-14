<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet"
  />
  <style>
* {
  margin : 0;
  padding : 0;
  box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-items: center;
    background-color: #7a7a7a;
}

.card-wrapper{
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 420px;
}

.avatar{
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background-color: #5bbfb5;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: -40px;
    z-index: 2;
    position: relative;
}

.avatar svg{
  width: 45px;
  height: 45px;
  fill: white;
}

.card {
  background-color: #f0f0f0;
  border-radius: 8px;
  padding: 60px 40px 35px;
  width: 100%;
  box-shadow: 0 2px 10px rgba(0,0,0,0.15);
}

.card h2{
  text-align: center;
  color: #555;
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 25px;
}

.input-group{
  margin-bottom: 15px;
}

.input-group input {
    width: 100%;
    padding: 14px 16px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 15px;
    color: #555;
    background: white;
    outline: none;
    transition: border-color 0.2s;
}

.input-group input:focus{
  border-color: #5bbfb5;
}

.btn-signin{
    width: 100%;
    padding: 14px;
    background-color: #5bbfb5;
    border: none;
    border-radius: 4px;
    color: white;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 5px;
    transition: background-color 0.2s;
}

.btn-signin:hover{
  background-color: #4aafa5;
}

.options{
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 18px;
}

.options label{
  display: flex;
  align-items: center;
  gap: 6px;
  color: #888;
  font-size: 18px;
  cursor: pointer;
}

.options a{
  color: #888;
  font-size: 14px;
  text-decoration: none;
}

.options a:hover{
  color: #5bbfb5
}

.signup-text{
  margin-top: 20px;
  color: #ddd;
  font-size: 14px;
}

.signup-text a:hover{
  color: white;
}

  </style>
</head>

<body>
  <div class="card-wrapper">
    <div class="avatar">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
      </svg>
    </div>

    <div class="card">
      <form action="login.php" method="POST">
      <h2>Admin Login</h2>

      <div class="input-group">
        <input type="text" name="email" placeholder="Email" required/>
      </div>
      <div class="input-group">
        <input type="password" name="password"placeholder="Password" required/>
      </div>

      <button type="submit" class="btn-signin">Sign in</button>

      <div class="options">
        <label>
          <input type="checkbox" /> Remember me
        </label>
        <a href="#">forgot passwod?</a>
      </div>
      </form>
    </div>

    <div class="signup-text">
  Belum punya akun? <a href="register.php">Daftar di sini</a>
</div>
</body>
</html>