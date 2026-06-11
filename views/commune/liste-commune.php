
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Liste commune</title>
</head>
<body>
	<table>
		<tr>
			<td>ID</td>
			<td>nom</td>
			<td>coord</td>
            <td>couleur</td>
		</tr>
		<?php if(!empty($res)){  foreach ($res as $key => $value){  ?>
			<tr>
				<td><?= $value['id'] ?></td>
				<td><?= $value['nom'] ?></td>
				<td><?= $value['coord'] ?></td>
                <td><?= $value['couleur'] ?></td>
			</tr>
		<?php } }  ?>
	</table>
</body>
</html>