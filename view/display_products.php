<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h2>Current Products:</h2>

<table border="1">
<tr>
    <th>Product #</th>
    <th>Name</th>
    <th>Type</th>
</tr>

<?php while($row = mysqli_fetch_assoc($products)) { ?>
<tr>
    <td><?= $row['ProductNo'] ?></td>
    <td><?= $row['Name'] ?></td>
    <td><?= $row['Type'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>