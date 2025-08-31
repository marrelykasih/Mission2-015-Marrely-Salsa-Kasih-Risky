<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border = 1>
        <tr>
            <td> Nama </td>
            <td> Nim </td>
            <td> Kelas </td>
        </tr>

        <?php
            for ($i=0; $i < 10 ; $i++) { 
        ?>
            <tr>
                <td> Nama </td>
                <td> Nim </td>
                <td> Kelas </td>
            </tr>
        <?php
            }
        ?>

    </table>
</body>
</html>