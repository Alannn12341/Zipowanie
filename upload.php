<?php

if(!empty($_FILES['obrazy']['name'])){

    $allowedExtensions = ["jpg","jpeg","png"];
    $zipFile = "paczka_" . date("Ymd_His") . ".zip";

    $archive = new ZipArchive();

    if($archive->open($zipFile, ZipArchive::CREATE)){

        $filesTmp = $_FILES['obrazy']['tmp_name'];
        $filesNames = $_FILES['obrazy']['name'];

        for($i = 0; $i < count($filesTmp); $i++){

            $name = basename($filesNames[$i]);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if(!in_array($ext, $allowedExtensions)){
                echo "Pominięto plik: $name (złe rozszerzenie)<br>";
                continue;
            }

            $archive->addFile($filesTmp[$i], $name);
        }

        $archive->close();

        echo "<h3>Archiwum zostało utworzone</h3>";
        echo "<a href='$zipFile'>Pobierz ZIP</a>";

    } else {
        echo "Błąd podczas tworzenia archiwum.";
    }

} else {
    echo "Nie wybrano plików.";
}

?>