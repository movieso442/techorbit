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

<script src="<?php echo $root; ?>/assets/js/main.js"></script>
</body>
</html>