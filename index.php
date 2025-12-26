<?php include 'crudOperation.php'; ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Registration</title>
	<style>
		body{
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			height: 60vh;
		}
		.form-group{
			padding: 15px;
		}
		.form-container{
			background-color: #8dbdc9;
			border-radius: 8px;
			height: 200px;
		}
		button{
			margin-left: 85px;
			cursor: pointer;
			width: 90px;
		}
		input{
			height: 20px;
		}
	</style>
</head>
<body>

	<form method="POST" action="crudOperation.php">
		<h1>Registration form</h1>
		<div class="form-container">

			<div class="form-group">
				<label>Name:</label>
				<input type="text" name="name" required>
			</div>

			<div class="form-group">
				<label>Email:</label>
				<input type="text" name="email" required>
			</div>

			<div class="form-group">
				<label>Course:</label>
				<input type="text" name="course" required>
			</div>

			<button>Submit</button>
		</div>
	</form>

	<section>
		<h2>Registered Students</h2>
		<table border="1" cellpadding="5">
			<tr>
				<th>ID</th>
				<th>Name</th>
				<th>Email</th>
				<th>Course</th>
				<th>Actions</th>
			</tr>

			<?php
			$res = mysqli_query($conn, "SELECT * FROM students");
			while($row = mysqli_fetch_assoc($res)){
				echo "<tr>
					<td>{$row['id']}</td>
					<td>{$row['name']}</td>
					<td>{$row['email']}</td>
					<td>{$row['course']}</td>
					<td>
						<a href='edit.php?id={$row['id']}'>Edit</a> |
						<a href='delete.php?id={$row['id']}'
						   onclick=\"return confirm('Delete this record?');\">
						   Delete
						</a>
					</td>
				</tr>";
			}
			?>
		</table>
	</section>

</body>
</html>
