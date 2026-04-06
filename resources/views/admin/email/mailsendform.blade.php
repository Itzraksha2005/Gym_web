<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Animate.css (for animation) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        /* background: linear-gradient(to right, #141e30, #243b55); */
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .contact-card {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        transition: 0.3s;
    }

    .contact-card:hover {
        transform: scale(1.02);
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #ff4b2b;
    }

    .btn-custom {
        background: #ff4b2b;
        color: #fff;
        transition: 0.3s;
    }

    .btn-custom:hover {
        background: #e04326;
    }
</style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="contact-card animate__animated animate__fadeInDown">
                <h3 class="text-center mb-4">Contact Us</h3>

                <form action="{{url('admin/send-email') }}" method="post">
                    @csrf
                    
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter your name">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter your email">
                    </div>

                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text" class="form-control" name="subject" placeholder="Enter subject">
                    </div>

                    <div class="mb-3">
                        <label>Message</label>
                        <textarea class="form-control" rows="4" name="messageBody" placeholder="Write your message..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-custom w-100">
                        Send Message
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>