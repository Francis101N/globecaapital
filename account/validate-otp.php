<?php
ini_set('display_errors', 0);
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>
	<meta charset="utf-8" />
	<title>Societe Generale | OTP</title>
	<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
	<meta content="" name="description" />
	<meta content="" name="author" />
	<link rel="shortcut icon" href="./img/trust-icon.png" type="image/png">
	<!-- ================== BEGIN BASE CSS STYLE ================== -->
	<link href="assets/plugins/jquery-ui/themes/base/minified/jquery-ui.min.css" rel="stylesheet" />
	<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
	<link href="assets/plugins/icon/themify-icons/themify-icons.css" rel="stylesheet" />
	<link rel="stylesheet" href="../../../../cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href="assets/css/animate.min.css" rel="stylesheet" />
	<link href="assets/css/style.min.css" rel="stylesheet" />
	<!-- ================== END BASE CSS STYLE ================== -->

	<!-- ================== BEGIN BASE JS ================== -->
	<script src="assets/plugins/loader/pace/pace.min.js"></script>
	<!-- ================== END BASE JS ================== -->
</head>

<body class="inverse-mode" style="background-image: url(img/walll.jpg); background-size:cover; background-attachment:fixed;">
	<!-- BEGIN #page-container -->
	<div id="page-container">
		<!-- BEGIN login -->
		<a href="https://#?id=im/">
			<div class="login"><img src="" width="200" style="padding: 10px 10px; ">
				<b style="font-size:2.0em; color:#fff;"></b>
				<!-- BEGIN login-cover -->
				<div class="login-cover"></div>
				<!-- END login-cover -->
				<!-- BEGIN login-content -->
				<div class="login-content">
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<!-- BEGIN login-brand -->
<style>
	/* =========================================================
	   SNC OTP AUTH PANEL (LIGHT-DARK #16191F + FROSTED GLASS)
	   ========================================================= */
	.snc-otp-panel {
		position: relative;
		width: 100%;
		padding: 2.35rem 2.1rem;
		background: rgba(22, 25, 31, 0.88);
		backdrop-filter: blur(20px);
		-webkit-backdrop-filter: blur(20px);
		border: 1px solid rgba(255, 255, 255, 0.11);
		border-radius: 24px;
		box-shadow:
			0 26px 55px -12px rgba(0, 0, 0, 0.7),
			inset 0 1px 0 rgba(255, 255, 255, 0.08);
		color: #f8fafc;
		overflow: hidden;
	}

	.snc-otp-panel::before {
		content: "";
		position: absolute;
		top: -60px;
		left: 50%;
		transform: translateX(-50%);
		width: 260px;
		height: 120px;
		background: radial-gradient(circle, rgba(59, 130, 246, 0.34) 0%, transparent 72%);
		pointer-events: none;
	}

	/* Top Logo + Security Pill Header */
	.snc-otp-header {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 1rem;
		padding-bottom: 1.25rem;
		margin-bottom: 1.35rem;
		border-bottom: 1px solid rgba(255, 255, 255, 0.08);
	}

	.snc-otp-logo-img {
		width: 145px;
		height: auto;
		display: block;
		filter: brightness(0) invert(1) drop-shadow(0 2px 8px rgba(0, 0, 0, 0.4));
	}

	.snc-otp-badge {
		display: inline-flex;
		align-items: center;
		gap: 0.4rem;
		padding: 0.34rem 0.75rem;
		font-size: 0.68rem;
		font-weight: 600;
		letter-spacing: 0.08em;
		text-transform: uppercase;
		color: #93c5fd;
		background: rgba(59, 130, 246, 0.14);
		border: 1px solid rgba(147, 197, 253, 0.28);
		border-radius: 999px;
		white-space: nowrap;
	}

	.snc-otp-badge .dot {
		width: 6px;
		height: 6px;
		border-radius: 50%;
		background: #34d399;
		box-shadow: 0 0 8px rgba(52, 211, 153, 0.7);
	}

	.snc-otp-panel .login-brand {
		position: relative;
		z-index: 1;
		margin-bottom: 0.45rem;
	}

	.snc-otp-panel .login-brand a {
		display: inline-flex;
		align-items: center;
		gap: 0.65rem;
		font-size: 1.22rem;
		font-weight: 700;
		letter-spacing: -0.02em;
		color: #ffffff;
		text-decoration: none;
	}

	.snc-otp-panel .login-brand .logo {
		width: 34px;
		height: 34px;
		border-radius: 10px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 0.92rem;
		color: #93c5fd;
		background: rgba(59, 130, 246, 0.16);
		border: 1px solid rgba(147, 197, 253, 0.32);
	}

	.snc-otp-panel .login-desc {
		position: relative;
		z-index: 1;
		font-size: 0.9rem;
		line-height: 1.6;
		color: #94a3b8;
		margin-bottom: 1.55rem;
	}

	.snc-otp-error {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: center;
		gap: 0.55rem;
		padding: 0.85rem 1rem;
		margin-bottom: 1.35rem;
		font-size: 0.85rem;
		font-weight: 600;
		color: #fde047;
		background: rgba(234, 179, 8, 0.12);
		border: 1px solid rgba(250, 204, 21, 0.34);
		border-radius: 12px;
	}

	.snc-otp-panel .form-group {
		position: relative;
		z-index: 1;
		margin-bottom: 1.45rem;
	}

	.snc-otp-label-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		margin-bottom: 0.55rem;
	}

	.snc-otp-panel .control-label {
		margin: 0;
		font-size: 0.75rem;
		font-weight: 600;
		letter-spacing: 0.09em;
		text-transform: uppercase;
		color: #cbd5e1;
	}

	.snc-otp-toggle-vis {
		background: none;
		border: none;
		padding: 0;
		font-size: 0.72rem;
		font-weight: 600;
		letter-spacing: 0.06em;
		text-transform: uppercase;
		color: #93c5fd;
		cursor: pointer;
		transition: color 0.2s ease;
	}

	.snc-otp-toggle-vis:hover {
		color: #ffffff;
	}

	.snc-otp-input-wrap {
		position: relative;
	}

	.snc-otp-panel .form-control {
		width: 100%;
		height: 52px;
		padding: 0.75rem 1rem;
		font-size: 1.15rem;
		font-weight: 600;
		letter-spacing: 0.32em;
		text-align: center;
		color: #ffffff;
		background: rgba(255, 255, 255, 0.05);
		border: 1px solid rgba(255, 255, 255, 0.14);
		border-radius: 13px;
		outline: none;
		box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.22);
		transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
	}

	.snc-otp-panel .form-control::placeholder {
		color: #475569;
		letter-spacing: 0.28em;
	}

	.snc-otp-panel .form-control:focus {
		color: #ffffff;
		background: rgba(255, 255, 255, 0.075);
		border-color: rgba(147, 197, 253, 0.6);
		box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
	}

	.btn-frost-otp {
		position: relative;
		z-index: 1;
		width: 100%;
		height: 48px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 0.55rem;
		padding: 0.85rem 1.5rem;
		font-size: 0.82rem;
		font-weight: 600;
		letter-spacing: 0.08em;
		text-transform: uppercase;
		color: #ffffff;
		background: linear-gradient(135deg, rgba(59, 130, 246, 0.28), rgba(255, 255, 255, 0.09));
		backdrop-filter: blur(16px);
		-webkit-backdrop-filter: blur(16px);
		border: 1px solid rgba(147, 197, 253, 0.35);
		border-radius: 12px;
		box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.16);
		cursor: pointer;
		transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
	}

	.btn-frost-otp:hover {
		background: linear-gradient(135deg, rgba(59, 130, 246, 0.42), rgba(59, 130, 246, 0.2));
		border-color: rgba(147, 197, 253, 0.65);
		box-shadow: 0 0 26px rgba(59, 130, 246, 0.32);
		color: #ffffff;
		transform: translateY(-1px);
	}

	.btn-frost-otp:active {
		transform: translateY(0);
	}

	.snc-otp-footer-row {
		position: relative;
		z-index: 1;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-top: 1.25rem;
		padding-top: 1rem;
		border-top: 1px solid rgba(255, 255, 255, 0.07);
	}

	.snc-otp-back-link {
		display: inline-flex;
		align-items: center;
		gap: 0.45rem;
		font-size: 0.78rem;
		font-weight: 600;
		letter-spacing: 0.07em;
		text-transform: uppercase;
		color: #93c5fd;
		text-decoration: none;
		transition: color 0.2s ease, transform 0.2s ease;
	}

	.snc-otp-back-link:hover {
		color: #ffffff;
		transform: translateX(-2px);
	}
</style>

<div class="snc-otp-panel">
	<div class="snc-otp-header">
		<img src="../assets/img/edited-removebg-preview.png" alt="Sovereign Nexar Capital" class="snc-otp-logo-img">
		<span class="snc-otp-badge"><span class="dot"></span> 2FA Verification</span>
	</div>

	<!-- BEGIN login-brand -->
	<!-- <div class="login-brand">
		<a href="#"><span class="fa fa-lock logo"></span><span>Sovereign Nexar Capital</span></a>
	</div> -->
	<!-- END login-brand -->

	<!-- BEGIN login-desc -->
	<div class="login-desc">
		Enter the one-time security code sent to your registered email address.
	</div>
	<!-- END login-desc -->

	<!-- BEGIN login-form -->
	<form method="POST" action="auth-otp.php">
		<?php if ($error) { ?>
			<div class="snc-otp-error">
				<i class="fa fa-exclamation-triangle"></i>
				<span><?php echo $error; ?></span>
			</div>
		<?php } ?>

		<div class="form-group">
			<div class="snc-otp-label-row">
				<label class="control-label" for="sncOtpField">Verification Code</label>
				<button type="button" class="snc-otp-toggle-vis" id="sncToggleOtpVis">Show Code</button>
			</div>
			<div class="snc-otp-input-wrap">
				<input
					type="password"
					id="sncOtpField"
					name="otp"
					class="form-control"
					value=""
					placeholder="••••••"
					autocomplete="one-time-code"
					inputmode="numeric"
					autofocus
					required />
			</div>
		</div>

		<button type="submit" name="login" class="btn btn-inverse btn-frost-otp">
			<span>Continue to Account</span>
			<i class="fa fa-arrow-right"></i>
		</button>

		<div class="snc-otp-footer-row">
			<a href="javascript:history.back()" class="snc-otp-back-link">
				<i class="fa fa-arrow-left"></i>
				<span>Go Back</span>
			</a>
		</div>
	</form>
	<!-- END login-form -->
</div>

<script>
	document.addEventListener("DOMContentLoaded", () => {
		const otpInput = document.getElementById("sncOtpField");
		const toggleBtn = document.getElementById("sncToggleOtpVis");

		toggleBtn?.addEventListener("click", () => {
			if (!otpInput) return;
			const isHidden = otpInput.type === "password";
			otpInput.type = isHidden ? "text" : "password";
			toggleBtn.textContent = isHidden ? "Hide Code" : "Show Code";
			otpInput.focus();
		});
	});
</script>

					<script>
						document.addEventListener("DOMContentLoaded", () => {
							const otpInput = document.getElementById("sncOtpField");
							const toggleBtn = document.getElementById("sncToggleOtpVis");

							toggleBtn?.addEventListener("click", () => {
								if (!otpInput) return;
								const isHidden = otpInput.type === "password";
								otpInput.type = isHidden ? "text" : "password";
								toggleBtn.textContent = isHidden ? "Hide Code" : "Show Code";
								otpInput.focus();
							});
						});
					</script>
					<!-- END login-form --><br><br><br><br><br><br><br><br><br><br><br>
					<footer class="">
						&copy; <?php echo date('Y'); ?> Sovereign Nexar Capital Savings. All Rights Reserved.

					</footer>
				</div>
				<!-- END login-content -->
			</div>
			<!-- END login -->

			<!-- BEGIN btn-scroll-top -->
			<a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="ti-arrow-up"></i></a>
			<!-- END btn-scroll-top -->

	</div>
	<!-- END #page-container -->

	<!-- ================== BEGIN BASE JS ================== -->
	<script src="assets/plugins/jquery/jquery-1.9.1.min.js"></script>
	<script src="assets/plugins/jquery/jquery-migrate-1.1.0.min.js"></script>
	<script src="assets/plugins/jquery-ui/ui/minified/jquery-ui.min.js"></script>
	<script src="assets/plugins/cookie/js/js.cookie.js"></script>
	<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
	<script src="assets/plugins/scrollbar/slimscroll/jquery.slimscroll.min.js"></script>
	<!-- ================== END BASE JS ================== -->

	<!-- ================== BEGIN PAGE LEVEL JS ================== -->
	<script src="assets/js/apps.min.js"></script>
	<!-- ================== END PAGE LEVEL JS ================== -->

	<script>
		$(document).ready(function() {
			App.init();
		});
	</script>

</body>

</html>