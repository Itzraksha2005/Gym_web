<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        
        <div class="col-md-4">
            <div class="card shadow rounded-4">
                
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Login</h3>

                        <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

   
                    <form action="{{ url('loginlogic') }}" method="POST">
                       
                      @if($errors->any())
                               <div>
                                <ul>
                                    @foreach ($errors->all() as $error )
                                    <li class="text-danger" style="list-style:none;">
{{ $error }}
</li>
                                    @endforeach
                                   
                                </ul>
                               </div>
                      @endif
                        <!-- Laravel CSRF Token -->
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Login</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="#" class="d-block">Forgot Password?</a>
                        <p class="mt-2">
                            Don't have an account? 
                            <a href="{{ url('register') }}">Register</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>