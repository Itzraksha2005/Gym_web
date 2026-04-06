<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gym Login</title>
 
  <style>
    .role-select {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  border: none;
  border-radius: 6px;
  outline: none;
  background-color: #fff;
  color: #333;
  appearance: none;
  cursor: pointer;
}

/* custom dropdown arrow */
.role-select {
  background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='20' viewBox='0 0 20 20' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M5 7l5 5 5-5H5z'/></svg>");
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 16px;
}
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      /* background: linear-gradient(to right, #000000, #434343); */
    }

    .login-container {
      /* background-color:#d0d0de; */
      background: linear-gradient(to right, #000000, #434343);

      padding: 40px;
      border-radius: 12px;
      backdrop-filter: blur(10px);
      /* box-shadow: 0 8px 32px rgba(0,0,0,0.5); */
      width: 350px;
      text-align: center;
    }

    .login-container h2 {
      color: #fff;
      margin-bottom: 20px;
      letter-spacing: 1px;
    }

    .input-group {
      margin-bottom: 20px;
      text-align: left;
    }

    .input-group label {
      color: #ddd;
      font-size: 14px;
    }

    .input-group input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: none;
      border-radius: 6px;
      outline: none;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: #ff4b2b;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }


    .extra-links {
      margin-top: 15px;
      font-size: 13px;
    }

    .extra-links a {
      color: #fff;
      text-decoration: none;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }

    .gym-title {
      color: #ff4b2b;
      font-weight: bold;
      margin-bottom: 10px;
      font-size: 20px;
    }
  </style>
</head>
<body>

<div style="display: flex; flex-direction: column;">


 <div style="margin-bottom:10px; text-align:center;">
@if($errors->any())
                               <div>
                                <ul>
                                    @foreach ($errors->all() as $error )
                                    <li class="" style="color:red; list-style:none;">
{{ $error }}
</li>
                                    @endforeach
                                   
                                </ul>
                               </div>
                      @endif
 </div>
     


  <div class="login-container">
    <div class="gym-title">FITNESS CLUB</div>
    <h2>Login</h2>

    <form action="{{ url('admin/logged_in') }}" method="POST">
        @csrf

        <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password"  required>
      </div>
  
      <!-- <div class="input-group">
        <label>Select role</label>
       <select name="role" id="" class="form-control role-select" required>
        <option value="">Select</option>
        <option value="admin">Admin</option>
        <option value="trainer">Trainer</option>
       </select>
      </div> -->

 
       
      <button type="submit" class="login-btn">Login</button>

      <div class="extra-links">
        <p><a href="{{ url('admin/forgetpassword') }}">Forgot Password?</a></p>
        <!-- <p> <a href="{{ url('admin/register') }}">New member?</a></p> -->
      </div>
    </form>
  </div>

  </div>
</body>
</html>
