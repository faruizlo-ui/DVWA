<?php

if (isset($_POST['Upload'])) {
    $file = $_FILES['uploaded'] ?? null;

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $html .= '<pre>Error al cargar el archivo.</pre>';
        return;
    }

    if ($file['size'] > 2097152 ||
        !is_uploaded_file($file['tmp_name'])) {
        $html .= '<pre>Archivo no permitido.</pre>';
        return;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    if (!isset($allowed[$mime]) ||
        !getimagesize($file['tmp_name'])) {
        $html .= '<pre>Solo se permiten imagenes JPG y PNG.</pre>';
        return;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    $target_path = DVWA_WEB_PAGE_TO_ROOT .
        'hackable/uploads/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        $html .= '<pre>Imagen cargada correctamente.</pre>';
    } else {
        $html .= '<pre>Error al guardar la imagen.</pre>';
    }
}

?>
