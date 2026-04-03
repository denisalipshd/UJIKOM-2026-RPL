<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Login - Sistem Perpustakaan</title>
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/fontawesome/css/all.min.css'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
	<style>
		body {
			font-family: 'Inter', sans-serif;
		}
	</style>
</head>
<body class="bg-light">
	<div class="container">
		<div class="row vh-100 d-flex justify-content-center align-items-center">
			<div class="col-md-6 col-lg-4 mx-auto">
				<div class="card border-0 bg-white shadow-sm rounded-sm p-4">
					<h2 class="text-center mb-4">Login</h2>

					<?php if($this->session->flashdata('pesan')) : ?>
						<div class="alert alert-danger" role="alert">
							<?= $this->session->flashdata('pesan') ?>
						</div>
					<?php endif; ?>
					
					<form action="<?php echo base_url('login/aksi_login'); ?>" method="post">
						<div class="mb-3">
							<label for="username" class="form-label">Username</label>
							<input type="text" class="form-control" id="username" name="username" required>
						</div>
						<div class="mb-3">
							<label for="password" class="form-label">Password</label>
							<input type="password" class="form-control" id="password" name="password" required>
						</div>
						<div class="mb-3">
							<label for="level" class="form-label">Login Sebagai</label>
							<select name="level" id="level" class="form-control" required>
								<option value=""><-- Pilih Role --></option>
								<option value="admin">Admin</option>
								<option value="anggota">Anggota</option>
							</select>
						</div>
						<button type="submit" class="btn btn-primary w-100">
							<i class="fas fa-sign-in-alt"></i> Login
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>	

	<script src="<?= base_url(); ?>assets/css/bootstrap.bundle.min.js"></script>
</body>
</html>