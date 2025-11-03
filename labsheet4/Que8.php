<!DOCTYPE html>
<html>
<head>
    <title>Chessboard</title>
    <style>
        table { border-collapse: collapse; }
        td {
            width: 50px;
            height: 50px;
        }
    </style>
</head>
<body>
    <table border="1">
        <?php
        for ($row = 1; $row <= 8; $row++) {
            echo "<tr>";
            for ($col = 1; $col <= 8; $col++) {
                $total = $row + $col;
                if ($total % 2 == 0)
                    echo "<td style='background-color:black;'></td>";
                else
                    echo "<td></td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
