<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>IPT10 - Registration Summary</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			padding: 24px;
			background: #f5f7fb;
			color: #1f2937;
		}

		.card {
			max-width: 720px;
			margin: 0 auto;
			background: #ffffff;
			border-radius: 12px;
			padding: 24px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
		}

		h1 {
			margin-top: 0;
		}

		.row {
			display: grid;
			grid-template-columns: 180px 1fr;
			gap: 12px;
			padding: 10px 0;
			border-bottom: 1px solid #e5e7eb;
		}

		.label {
			font-weight: 700;
		}

		.name-value {
			display: inline-block;
			padding: 4px 10px;
			border-radius: 6px;
			color: #fff;
		}

		.name-value.male {
			background: #2563eb;
		}

		.name-value.female {
			background: #dc2626;
		}

		.actions {
			margin-top: 20px;
		}

		.button {
			display: inline-block;
			text-decoration: none;
			background: #2563eb;
			color: #fff;
			padding: 10px 16px;
			border-radius: 8px;
		}
	</style>
</head>
<body>
	<div class="card">
		<h1>Registration Summary</h1>

		<?php
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			echo '<p>No registration data was submitted.</p>';
			echo '<div class="actions"><a class="button" href="register.php">Back to Registration Form</a></div>';
		} else {
			$name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
			$dob = htmlspecialchars(trim($_POST['dob'] ?? ''), ENT_QUOTES, 'UTF-8');
			$sex = htmlspecialchars(trim($_POST['sex'] ?? ''), ENT_QUOTES, 'UTF-8');
			$email = htmlspecialchars(trim($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8');
			$address = htmlspecialchars(trim($_POST['address'] ?? ''), ENT_QUOTES, 'UTF-8');
			$department = htmlspecialchars(trim($_POST['department'] ?? ''), ENT_QUOTES, 'UTF-8');
			$program = htmlspecialchars(trim($_POST['program'] ?? ''), ENT_QUOTES, 'UTF-8');

			$displaySex = $sex !== '' ? ucfirst($sex) : 'Not specified';
			$displayDob = $dob !== '' ? $dob : 'Not specified';
			$displayAddress = $address !== '' ? $address : 'Not specified';
			$displayDepartment = $department !== '' ? $department : 'Not specified';
			$displayProgram = $program !== '' ? $program : 'Not specified';
			$nameClass = $sex === 'male' ? 'name-value male' : ($sex === 'female' ? 'name-value female' : 'name-value');

			echo '<div class="row"><div class="label">Name</div><div><span class="' . $nameClass . '">' . ($name !== '' ? $name : 'Not specified') . '</span></div></div>';
			echo '<div class="row"><div class="label">Date of Birth</div><div>' . $displayDob . '</div></div>';
			echo '<div class="row"><div class="label">Sex</div><div>' . $displaySex . '</div></div>';
			echo '<div class="row"><div class="label">Email</div><div>' . ($email !== '' ? $email : 'Not specified') . '</div></div>';
			echo '<div class="row"><div class="label">Address</div><div>' . $displayAddress . '</div></div>';
			echo '<div class="row"><div class="label">College Department</div><div>' . $displayDepartment . '</div></div>';
			echo '<div class="row"><div class="label">Program</div><div>' . $displayProgram . '</div></div>';

			echo '<div class="actions"><a class="button" href="register.php">Back to Registration Form</a></div>';
		}
		?>
	</div>
</body>
</html>
