<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<footer class="bg-dark p-3">
	<div class="container">
		<div class="row align-items-center">

			<!-- Widget -->
			<div class="col-md-4">
				<div class="text-center text-md-start mb-3 mb-md-0">
					<a href="agent-index"> <img class="h-30px" src="../assets/images/image_bookyourtrips_logo.png" alt="logo"> </a>
				</div>
			</div>

			<!-- Widget -->
			<div class="col-md-4">
				<div class="text-body-secondary text-primary-hover"> Design & Developed by <a href="" class="text-danger text-body-danger">BSIT Software Services Pvt. Ltd</a> All Rights Reserved</div>
			</div>

			<!-- Widget -->
			<div class="col-md-4">
				<ul class="list-inline mb-0 text-center text-md-end">
					<li class="list-inline-item ms-2"><a href="https://www.facebook.com/bsitsoftware" target="_blank"><i class="text-white fab fa-facebook"></i></a></li>
					<li class="list-inline-item ms-2"><a target="_blank" href="https://www.instagram.com/bsitsoftwareservices/?hl=en"><i class="text-white fab fa-fw fa-instagram"></i></a></li>
					<li class="list-inline-item ms-2"><a target="_blank" href="https://www.linkedin.com/company/bsit-software-services-private-limited/
"><i class="text-white fa-brands fa-linkedin"></i></a></li>
					<li class="list-inline-item ms-2"><a target="_blank" href="https://twitter.com/bsitsoftware
"><i class=" text-white fab fa-fw fa-x-twitter" style="font-weight:bold;"></i></a></li>
				</ul>
			</div>
		</div>
	</div>
</footer>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
    <div id="liveToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
function showToast(message, type = 'success') {
    const toastElement = document.getElementById('liveToast');
    const toastMessage = document.getElementById('toastMessage');
    
    // Set background color based on type
    toastElement.className = `toast align-items-center border-0 text-bg-${type}`;
    toastMessage.textContent = message;
    
    // Ensure the toast is shown using Bootstrap's JavaScript API
    if (typeof bootstrap !== 'undefined') {
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
    } else {
        console.error('Bootstrap is not defined. Cannot show toast.');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_SESSION['toast'])): ?>
        showToast("<?php echo $_SESSION['toast']; ?>", "<?php echo $_SESSION['toast_type']; ?>");
        <?php unset($_SESSION['toast']); unset($_SESSION['toast_type']); ?>
    <?php endif; ?>
});
</script>