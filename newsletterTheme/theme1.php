<?php function generateTheme1Html($title, $content) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>' . $title . '</title>
        <style>
        body {
            background-color: #000;
            color: #fff;
        }
        h1 {
            color: #ff0000;
        }
        p {
            color: #00ff00;
        }
    </style>
    </head>
    <body>
        <h1>' . $title . '</h1>
        <p>' . $content . '</p>
    </body>
    </html>';

    return $html;
}
?>