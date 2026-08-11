<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
    <title>Document</title>

    <style>
        td a {
            display: inline-block;
            padding: 6px 14px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.2s ease;
            margin: 2px;
        }

        td a[href*="edit_game"] {
            background-color: #4a2e80;
            color: #ffffff;
        }

        td a[href*="edit_game"]:hover {
            background-color: #36215f;
        }

        td a[href*="delete_game"] {
            background-color: #e63946;
            color: #ffffff;
        }

        td a[href*="delete_game"]:hover {
            background-color: #c92a37;
        }
    </style>

</head>
<body>
    <div>
        <div >
            <h2 href="./index.php">GAME SHOP</a></h2>
            <div class="d-flex w-25 justify-content-end">
                <a  href="./index.php">Home</a>
                <a  href="./game_type.php">Type</a>
                <a  href="./add_game.php">Add</a>
                <a href="./manage_game.php">Manage</a>
            </div>
        </div>
    </div>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include 'action/connect.php';

$sql = "SELECT * FROM games";

$result = mysqli_query($con, $sql);
?>

<table border=1>
    <thead>
        <th>รหัสเกม</th>
        <th>ชื่อเกม</th>
        <th>ราคา</th>
        <th>ภาพปก</th>
        <th>ประเภท</th>
        <th>จัดการ</th>
    </thead>

<?php
foreach($result as $game){
?>
<tr>
    <td> <?= $game["game_id"] ?> </td>
    <td> <?= $game["game_name"] ?> </td>
    <td> <?= $game["game_price"] ?> </td>
    <td>
    <img
    src="<?= $game["game_cover"] ?>"
    style="width:200px"
    >
    </td>
    <td> <?= $game["type_id"] ?> </td>
    <td>
        <!-- แก้ไข -->
        <a href="edit_game.php?id=<?= $game['game_id'] ?> ">แก้ไข</a>

        <!-- ลบ -->
        <a href="action/delete_game.php?id=<?= $game['game_id'] ?> ">ลบ</a>
    </td>
</tr>
    
<?php
}
?>

</table>
 <footer class="footer">
    <div class="footer-content" style=" text-align:center; padding:20px;  background-color: #4a2e80; color: #e2d8f3;border-top: 3px solid #e63946;">
        <p>&copy; 2026 W3-44-NATTHANICHA. All Rights Reserved.</p>
        
    </div>
    </footer>
</body>
</html>