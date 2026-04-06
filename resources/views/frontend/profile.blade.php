<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#111; color:#fff; }

/* Banner */
.banner {
    height: 300px;
    background: url('assets/gym-interior-background-of-dumbbells-on-rack-in-fitness-and-workout-room-photo.jpg') center/cover no-repeat;
    position: relative;
}

.banner::after {
    content: "";
    position: absolute;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.6);
}

.banner-content {
    position: absolute;
    bottom: 30px;
    left: 50px;
    z-index: 2;
}

/* Profile Image */
.profile-img {
    width:160px;
    height:160px;
    border-radius:50%;
    border:5px solid #fff;
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
    
    margin-top: -10px; /* 🔥 This moves image upward */
    position: relative;
    z-index: 3;
}

.profile-section {
    margin-top: -80px;
}

/* 🔥 Attractive Cards */
.custom-card {
    background: #fff;
    color: #0d6efd;
    border-radius: 15px;
    padding: 20px;
    transition: all 0.4s ease;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

/* Hover Animation */
.custom-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

/* Heading Style */
.custom-card h5 {
    color: #0d6efd;
    font-weight: bold;
}

/* Text Styling */
.custom-card p {
    color: #333;
    margin-bottom: 8px;
}

/* Smooth fade animation */
.fade-in {
    animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<!-- 🔥 TOP BANNER -->
<div class="banner d-flex align-items-end">
    
    <div class="banner-content text-white">
        <h2>Welcome, {{ $user->name }}</h2>
        <p>Your Fitness Journey Starts Here </p>
    </div>

</div>

<div class="container profile-section text-center">

    <!-- Profile Section -->
    <div class="text-center">
        <img src="{{ asset('assets/user-man-account-person-people-half-body-head-stickman-stick-figure-profile-silhouette-network-contact-black-white-sign-icon-shape-outline-vector.jpg') }}" class="profile-img">
        
        <h3 class="mt-3">{{ $user->name }}</h3>
        <p>{{ $user->email }}</p>

        <a href="{{ url('editprofile/'.$user->id) }}" class="btn btn-warning">Edit Profile</a>
    </div>

    <div class="row mt-4">

        <!-- Personal Info -->
        <div class="row mt-4">

<!-- Personal Info -->
  <div class="col-md-6">
    <div class="custom-card fade-in">
        <h5> Personal Info</h5>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone:</strong> {{ $user->phone }}</p>
        <p><strong>Gender:</strong> {{ $user->gender }}</p>
    </div>
</div>

<!-- Gym Info -->
<div class="col-md-6">
    <div class="custom-card fade-in">
        <h5> Gym Details</h5>
        <p><strong>Plan:</strong> {{ $user->plan }}</p>
        <p><strong>Join Date:</strong> {{ $user->created_at }}</p>
        <p><strong>Status:</strong> <span style="color:green;">Active</span></p>
    </div>
</div>

</div>

    </div>

</div>

</body>
</html>