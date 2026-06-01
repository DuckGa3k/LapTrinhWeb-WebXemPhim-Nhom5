<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? "Không tồn tại"; ?></title>

    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/public/assets/web/css/bootstrap.css">
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/public/assets/web/css/font.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Quicksand:wght@300;500;700&display=swap" rel="stylesheet">

    <?php
    // optional custom css/js from controller
    if (isset($css_cdn) && is_array($css_cdn)) {
        foreach ($css_cdn as $link) {
            echo '<link rel="stylesheet" href="' . $link . '">';
        }
    }

    if (isset($custom_css) && is_array($custom_css)) {
        foreach ($custom_css as $css) {
            echo '<link rel="stylesheet" href="' . _WEB_ROOT . '/public/assets/web/css/' . $css . '.css">';
        }
    }
    ?>
    <style>
        body {
            background-color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
    </style>
</head>
<body>

<?php
// Render page content (login/register)
$this->render("web/" . $content, $sub_content ?? []);
?>

<script src="<?php echo _WEB_ROOT . "/public/assets/web/js/bootstrap.bundle.js"; ?>"></script>

<?php
if (isset($js_cdn) && is_array($js_cdn)) {
    foreach ($js_cdn as $link) {
        echo '<script src="' . $link . '"></script>';
    }
}

if (isset($custom_js) && is_array($custom_js)) {
    foreach ($custom_js as $js) {
        echo '<script src="' . _WEB_ROOT . '/public/assets/web/js/' . $js . '.js"></script>';
    }
}
?>
</body>
</html>
