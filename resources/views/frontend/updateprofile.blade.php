<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gym Registration</title>


<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', sans-serif;
    }

    body {
        height: 100vh;
        /* background: linear-gradient(to right, #000000, #434343); */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        background: #fff;
        padding: 30px;
        width: 350px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        text-align: center;
    }

    .container h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .input-group {
        margin-bottom: 15px;
        text-align: left;
    }

    .input-group label {
        font-size: 14px;
        color: #555;
    }

    .input-group input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
        outline: none;
        transition: 0.3s;
    }

    .input-group input:focus {
        border-color: #ff4b2b;
    }

    .btn {
        width: 100%;
        padding: 10px;
        background: #ff4b2b;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #e04326;
    }

    .error {
        color: red;
        font-size: 12px;
        margin-top: 5px;
    }
</style>

</head>
<body>

<div class="container">
    <h2>Gym Registration</h2>

    <form id="registerForm" action="{{ url('updateprofilelogic/'.$memebr->id) }}" method="post">
@csrf
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li class="text-danger" style="list-style:none; color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div class="input-group">
            <label>Name</label>
            <input type="text" id="name" name="name" value="{{$memebr->name}}">
            <div class="error" id="nameError"></div>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" id="email" name="email" value="{{$memebr->email}}">
            <div class="error" id="emailError"></div>
        </div>

        <div class="input-group">
            <label>Phone</label>
            <input type="number" id="phone" name="phone" value="{{$memebr->phone}}">
            <div class="error" id="phoneError"></div>
        </div>

        <!-- <div class="input-group">
            <label>Password</label>
            <input type="password" id="password" name="password">
            <div class="error" id="passwordError"></div>
        </div> -->

        <button type="submit" class="btn">Update</button>
  <!-- <a href="{{ url('loginform') }}">Already have an account?</a> -->

    </form>
</div>



</body>
</html>