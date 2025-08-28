<div id="authOverlay"
    style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
           background:rgba(0,0,0,0.6);align-items:center;justify-content:center;z-index:9999;">

    <div class="text-center login-modal rounded shadow position-relative bg-dark text-white" style="width:400px;">

        <!-- Close Button -->
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" id="closeAuth"
            aria-label="Close"></button>

        <!-- Login Form -->
        <div id="loginForm">
            <div class="p-5">
                <h3 class="mb-4">Log in to TikTok</h3>
                <form id="loginSubmit" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-danger rounded-0 w-100">Login</button>
                    <div class="text-danger fs-12 error-msg mt-3"></div>
                </form>
            </div>

            <div class="bg bg-light-gray py-3 mt-3">
                <div class="d-flex justify-content-center mt-3">
                    <small class="text-white opacity-50 fs-12 text-center" style="max-width: 350px; line-height: 1.4;">
                        By continuing with an account located in the United Kingdom, you agree to our
                        <a href="#" class="text-decoration-none fw-bold text-white">Terms of Service</a> and
                        acknowledge that you have read our
                        <a href="#" class="text-decoration-none  fw-bold text-white">Privacy Policy</a>.
                    </small>
                </div>
                <hr class="opacity-25">
                <small class="fw-600 mb-5">Don’t have an account?
                    <a class="text-tiktok fw-600 text-decoration-none mb-5" href="javascript:void(0)"
                        id="showSignup">Sign Up</a>
                </small>
            </div>
        </div>

        <!-- Signup Form (Initially Hidden) -->
        <div id="signupForm" style="display:none;" class="login-modal">
            <div class="p-5">
                <h3 class="mb-4">Sign up for TikTok</h3>
                <form id="signupSubmit" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password_confirmation" class="form-control"
                            placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" class="btn btn-danger rounded-0 w-100">Signup</button>
                    <div class="text-danger fs-12 error-msg mt-3"></div>
                </form>
            </div>
            <div class="mt-3">
                <div class="bg bg-light-gray py-3">
                    <div class="d-flex justify-content-center mt-3">
                        <small class="text-white opacity-50 fs-12 text-center"
                            style="max-width: 350px; line-height: 1.4;">
                            By continuing with an account located in the United Kingdom, you agree to our
                            <a href="#" class="text-decoration-none fw-bold text-white">Terms of Service</a> and
                            acknowledge that you have read our
                            <a href="#" class="text-decoration-none  fw-bold text-white">Privacy Policy</a>.
                        </small>
                    </div>
                    <hr class="opacity-25">
                    <small class="fw-600 mb-5">Already have an account?
                        <a class="text-tiktok fw-600 text-decoration-none mb-5" href="javascript:void(0)"
                            id="showLogin">Login</a>

                    </small>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    $(document).ready(function() {

        // Switch to Signup
        $("#showSignup").click(function() {
            $("#loginForm").hide();
            $('.error-msg').text('')
            $("#signupForm").fadeIn();
        });

        // Switch to Login
        $("#showLogin").click(function() {
            $("#signupForm").hide();
            $('.error-msg').text('')
            $("#loginForm").fadeIn();
        });

        // Close Auth Overlay
        $("#closeAuth").click(function() {
            $("#authOverlay").fadeOut();
        });

        // AJAX Login Submit
        // AJAX Login Submit
        $("#loginSubmit").on("submit", function(e) {
            e.preventDefault();
            $.ajax({
                url: "/api/login",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('.error-msg').text('');
                    localStorage.setItem("token", response.token);

                    // ✅ Save user if needed
                    localStorage.setItem("user", JSON.stringify(response.user));
                    window.location.reload();
                },
                error: function(xhr) {
                    let errorMsg = xhr.responseJSON?.message ||
                        "Something went wrong. Try again.";
                    $("#loginForm .error-msg").text(errorMsg);
                }
            });
        });

        // AJAX Signup Submit
        $("#signupSubmit").on("submit", function(e) {
            e.preventDefault();
            $.ajax({
                url: "/api/register",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('.error-msg').text('');
                    $("#signupForm").hide();
                    $("#loginForm").fadeIn();
                    localStorage.setItem("token", response.token);

                    // ✅ Save user if needed
                    localStorage.setItem("user", JSON.stringify(response.user));
                },
                error: function(xhr) {
                    let errorMsg = xhr.responseJSON?.message ||
                        "Something went wrong. Try again.";
                    $("#signupForm .error-msg").text(
                        errorMsg); // attach only to signup form
                }
            });
        });

    });
</script>
