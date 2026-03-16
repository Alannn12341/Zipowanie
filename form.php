<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Pakowarka Grafiki</title>
</head>
<body>

<h2>Wgraj obrazy do spakowania</h2>

<form method="POST" action="upload.php" enctype="multipart/form-data">
    <input 
        type="file" 
        name="obrazy[]" 
        multiple 
        accept=".jpg,.jpeg,.png"
    >
    <br><br>
    <button type="submit">Spakuj obrazy</button>
</form>

<?php 





?>


</body>
</html>