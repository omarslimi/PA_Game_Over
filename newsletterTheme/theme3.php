<?php function generateTheme3Html($title, $content) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>' . $title . '</title>
        <style>
            body {
                background-color: #fdf6e3;
                color: #586e75;
            }
            h1 {
                color: #586e75;
            }
            p {
                color: #657b83;
            }
        </style>
    </head>
    <body>
        <h1>' . $title . '</h1>
        <p>' . $content . '</p>
    </body>
    </html>
    ';

    return $html;
}
?>