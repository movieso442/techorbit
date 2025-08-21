<?php

function getProjectRoot() {
    $script_path = $_SERVER['SCRIPT_NAME'];
    $path_parts = explode('/', $script_path);
    // Find the 'pages' directory to determine the root
    $pages_pos = array_search('pages', $path_parts);
    if ($pages_pos !== false) {
        $root_path = implode('/', array_slice($path_parts, 0, $pages_pos));
        return $root_path;
    }
    return '';
}

$root = getProjectRoot();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $root; ?>/assets/css/style.css">
</head>
<body>