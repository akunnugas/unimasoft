<!DOCTYPE html>
<html lang="en">
<head>
	<title><?= $data['judul']; ?></title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="icon" type="image/png" href="<?= BASEURL; ?>/img/LOGO UNIMASOFT-new.png"/>
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/fonts/iconic/css/material-design-iconic-font.min.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/vendor/animate/animate.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/vendor/css-hamburgers/hamburgers.min.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/vendor/animsition/css/animsition.min.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/vendor/select2/select2.min.css">	
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/vendor/daterangepicker/daterangepicker.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/css/util.css">
	<link rel="stylesheet" type="text/css" href="<?= BASEURL; ?>/css/main.css">
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<form action="<?= BASEURL; ?>/AuthController/index" method="post" class="login100-form validate-form">

					<div style="text-align: center; margin-bottom: 45px;">
						<img src="<?= BASEURL; ?>/img/LOGO UNIMASOFT TEXT.png" alt="" style="width: 200px; height: auto;">
					</div>
					
					<div class="wrap-input100 validate-input">
						<input class="input100" type="text" name="username" id="username">
						<span class="focus-input100" data-placeholder="Name"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<span class="btn-show-pass">
							<i class="zmdi zmdi-eye"></i>
						</span>
						<input class="input100" type="password" name="password" id="password">
						<span class="focus-input100" data-placeholder="Password"></span>
					</div>

					<div class="container-login100-form-btn">
						<div class="wrap-login100-form-btn">
							<div class="login100-form-bgbtn"></div>
							<button class="login100-form-btn" type="submit">
								Login
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	
	<script src="<?= BASEURL; ?>/vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="<?= BASEURL; ?>/vendor/animsition/js/animsition.min.js"></script>
	<script src="<?= BASEURL; ?>/vendor/bootstrap/js/popper.js"></script>
	<script src="<?= BASEURL; ?>/vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="<?= BASEURL; ?>/vendor/select2/select2.min.js"></script>
	<script src="<?= BASEURL; ?>/vendor/daterangepicker/moment.min.js"></script>
	<script src="<?= BASEURL; ?>/vendor/daterangepicker/daterangepicker.js"></script>
	<script src="<?= BASEURL; ?>/vendor/countdowntime/countdowntime.js"></script>
	<script src="<?= BASEURL; ?>/js/mainn.js"></script>

</body>
</html>