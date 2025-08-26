<?php function generateTheme2Html($title, $content) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>' . $title . '</title>
        <style>
            body {
                background-color: #000;
                color: #00ffff;
            }
            h1 {
                color: #00ffff;
            }
            p {
                color: #0E1D55;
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