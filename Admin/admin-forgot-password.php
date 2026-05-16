<?php
session_start();
include "../db.php";
include "../mailer.php";   
if(isset($_POST['reset']))
{

$email = mysqli_real_escape_string($conn,$_POST['email'] ?? '');

$query = "SELECT * FROM adminlogin WHERE adminemail='$email' LIMIT 1";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0)
{

$otp = rand(100000,999999);

mysqli_query($conn,"UPDATE adminlogin SET otp='$otp' WHERE adminemail='$email'");

$mailStatus = sendMail($email,"Admin Password Reset OTP","Your OTP for password reset is: $otp");

if($mailStatus){

$_SESSION['hotel_admin_reset_email']=$email;
$_SESSION['toast'] = "OTP sent to your email";
$_SESSION['toast_type'] = "success";
header("Location: verify-otp.php");
exit();

}else{

$_SESSION['toast'] = "Email sending failed. Please try again.";
$_SESSION['toast_type'] = "danger";
header("Location: admin-forgot-password.php");
exit();

}

}
else
{

$_SESSION['toast'] = "Email not registered. Please check and try again.";
$_SESSION['toast_type'] = "danger";
header("Location: admin-forgot-password.php");
exit();

}

}
?>
<!DOCTYPE html>
<html lang="en">


<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Forgot-Password | BookYourTrips</title>
    <!-- Meta Tags -->
    <meta name="author" content="">
    <meta name="description" content="Discover affordable luxury with our unique stay options. Enjoy lavish resorts, spa retreats, exquisite culinary offerings, quick services, and high security. Experience seamless pampering and unmatched safety for an unforgettable holiday.">
    <meta name="keywords" content="Affordable Luxury Stay At Book Your Trips">
    <!-- Dark mode -->
	<script>
		const storedTheme = localStorage.getItem('theme')
 
		const getPreferredTheme = () => {
			if (storedTheme) {
				return storedTheme
			}
			return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
		}

		const setTheme = function (theme) {
			if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
				document.documentElement.setAttribute('data-bs-theme', 'dark')
			} else {
				document.documentElement.setAttribute('data-bs-theme', theme)
			}
		}

		setTheme(getPreferredTheme())

		window.addEventListener('DOMContentLoaded', () => {
		    var el = document.querySelector('.theme-icon-active');
			if(el != 'undefined' && el != null) {
				const showActiveTheme = theme => {
				const activeThemeIcon = document.querySelector('.theme-icon-active use')
				const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
				const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

				document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
					element.classList.remove('active')
				})

				btnToActive.classList.add('active')
				activeThemeIcon.setAttribute('href', svgOfActiveBtn)
			}

			window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
				if (storedTheme !== 'light' || storedTheme !== 'dark') {
					setTheme(getPreferredTheme())
				}
			})

			showActiveTheme(getPreferredTheme())

			document.querySelectorAll('[data-bs-theme-value]')
				.forEach(toggle => {
					toggle.addEventListener('click', () => {
						const theme = toggle.getAttribute('data-bs-theme-value')
						localStorage.setItem('theme', theme)
						setTheme(theme)
						showActiveTheme(theme)
					})
				})

			}
		})
		
	</script>

	<!-- Favicon -->
	<link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

	<!-- Plugins CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
	
<!-- =======================
Main Content START -->
<section class="vh-xxl-100">
	<div class="container h-100 d-flex px-0 px-sm-4">
		<div class="row justify-content-center align-items-center m-auto">
			<div class="col-12">
				<div class="bg-mode shadow rounded-3 overflow-hidden">
					<div class="row g-0">
						<!-- Vector Image -->
						<div class="col-lg-6 d-md-flex align-items-center order-2 order-lg-1">
							<div class="p-3 p-lg-5">
								<img src="../assets/images/element/forgot-pass.svg" alt="">
							</div>
							<!-- Divider -->
							<div class="vr opacity-1 d-none d-lg-block"></div>
						</div>
		
						<!-- Information -->
						<div class="col-lg-6 order-1">
							<div class="p-4 p-sm-7">
								<!-- Logo -->
								<a>
									<img class="mb-4 h-50px" src="../assets/images/image_bookyourtrips_logo.png" alt="logo">
								</a>
								<!-- Title -->
								<h1 class="mb-2 h3">Forgot password?</h1>
								<p class="mb-sm-0">Enter the email address associated with an account.</p>
		
								<!-- Form START -->
								<form class="mt-sm-4 text-start" method="POST">
									<!-- Email -->
									<div class="mb-3">
										<label class="form-label">Enter email id</label>
										<input type="email" class="form-control" name="email" required>
									</div>

                  <div class="mb-3 text-center">
                    <p>Back to <a href="admin-sign-in">Sign in</a></p>
                  </div>

									<!-- Button -->
									<div class="d-grid">
										<button type="submit" name="reset" class="btn btn-primary">
                                         Send OTP
                                        </button>
								    </div>
		
									<!-- Divider -->
									<!-- <div class="position-relative my-4">
										<hr>
										<p class="small position-absolute top-50 start-50 translate-middle bg-mode px-2">Or sign in with</p>
									</div>
		
									
									<div class="vstack gap-3">
										<a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-google text-google-icon me-2"></i>Sign in with Google</a>
										<a href="#" class="btn btn-light mb-0"><i class="fab fa-fw fa-facebook-f text-facebook me-2"></i>Sign in with Facebook</a>
									</div>
		 -->
									<!-- Copyright -->
									<div class="text-primary-hover text-body mt-3 text-center">  Copyrights ©2024 Bookyourtrips.com Build by  <a style="color:#CD2C22;" href="https://www.bsitsoftware.com/" target="_blank">BSIT Software Services Pvt. Ltd.</a> All Rights Reserved.</div>

								</form>
								<!-- Form END -->
							</div>		
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- =======================
Main Content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="liveToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
    function showToast(message, type = "danger") {
        var toastEl = document.getElementById('liveToast');
        var toastBody = document.getElementById('toastMessage');
        
        toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning', 'text-bg-info');
        toastEl.classList.add('text-bg-' + type);
        toastBody.textContent = message;
        
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
    </script>

    <?php
    if (isset($_SESSION['toast'])) {
        $message = $_SESSION['toast'];
        $type = isset($_SESSION['toast_type']) ? $_SESSION['toast_type'] : "danger";
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast('$message', '$type');
            });
        </script>";
        unset($_SESSION['toast']);
        unset($_SESSION['toast_type']);
    }
    ?>

<!-- Back to top -->
<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- ThemeFunctions -->
<script src="../assets/js/functions.js"></script>

</body>


</html>