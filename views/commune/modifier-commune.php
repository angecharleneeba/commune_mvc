<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Saisie des communes</title>
</head>
<body>
<center>
	<h1>Saisie des communes</h1>
	<form action="" method="POST">
		<table>
			<tr>
			<td>ID</td>
			<td><input type="text" name="sai_id"></td>
		</tr>
		<tr>
			<td>nom</td>
			<td><input type="text" name="sai_nom"></td>
		</tr>
		<tr>
			<td>coord</td>
			<td><input type="text" name="sai_coord"></td>
		</tr>
        <tr>
			<td>couleur</td>
			<td><input type="color" name="sai_couleur"></td>
		</tr>

		</table>
		<button name="btn_modifier">modifier</button>
	</form>
</center>
</body>
</html>