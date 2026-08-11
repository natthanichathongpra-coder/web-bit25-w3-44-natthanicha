<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Kanit', sans-serif, Arial;
}

body {
    background-color: #f7f5f9; 
    color: #333333;
    padding-bottom: 50px;
}

body > div:first-child {
    background-color: #4a2e80; 
    padding: 1rem 2rem;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

body > div:first-child > div {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

h2 {
    color: #ffffff;
    font-size: 1.5rem;
}

.d-flex {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.d-flex a {
    color: #e2d8f3;
    text-decoration: none;
    font-size: 0.95rem;
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    transition: all 0.2s;
}

.d-flex a:hover {
    color: #ffffff;
    background-color: #e63946; 
}

table {
    width: 90%;
    max-width: 1100px;
    margin: 30px auto;
    border-collapse: collapse;
    background-color: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: none !important;
}

thead {
    background-color: #e63946;
}

th {
    color: #ffffff;
    padding: 12px;
    font-size: 1rem;
    font-weight: 500;
    border: none !important;
}

td {
    padding: 12px;
    text-align: center;
    vertical-align: middle;
    border-bottom: 1px solid #eee !important;
    color: #444444;
}

tbody tr:nth-child(even) {
    background-color: #fcfaff;
}

tbody tr:hover {
    background-color: #f1ebf7;
}

td img {
    width: 100px !important;
    height: 130px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #ddd;
}

form {
    max-width: 480px;
    margin: 40px auto;
    padding: 30px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border-top: 4px solid #e63946; 
}

form label {
    display: block;
    font-size: 0.95rem;
    font-weight: 500;
    color: #4a2e80; 
    margin-bottom: 6px;
}

form input[type="text"],
form select {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 16px;
    border: 1px solid #dcd6e5;
    border-radius: 5px;
    font-size: 0.95rem;
    color: #333333;
    background-color: #faf9fc;
    outline: none;
    transition: border-color 0.2s, background-color 0.2s;
}

form input[type="text"]:focus,
form select:focus {
    border-color: #e63946; 
    background-color: #ffffff;
}

form button {
    width: 100%;
    padding: 12px;
    background-color: #4a2e80; 
    color: #ffffff;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.2s;
}

form button:hover {
    background-color: #e63946; 
}
</style>
<body>

    <?php
    error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
        $id = $_GET['id'];

        include 'action/connect.php';

        $sql = "SELECT * FROM games WHERE game_id = '$id' ";


        $result = mysqli_query($con, $sql);

        $game = mysqli_fetch_assoc($result);

    ?>

    <form action="action/update_game.php" method="post">

    <label for="">รหัสเกม</label>
    <input type="text" name="game_id" value="<?= $game['game_id']?>"> <br>

    <label for="">ชื่อเกม</label>
    <input type="text" name="game_name" value="<?= $game['game_name']?>"> <br>

    <label for="">ราคา</label>
    <input type="text" name="game_price" value="<?= $game['game_price']?>"> <br>

    <label for="">ลิงค์ภาพปก</label>
    <input type="text" name="game_cover" value="<?= $game['game_cover']?> "> <br>

    <?php
        include 'action/connect.php';

        $sql = "Select * from game_types";

        $result = mysqli_query($con, $sql);
    ?>

    <select name="type_id" id="">
        <?php
            foreach($result as $type){
                ?>
                    <option 
                    value="<?= $type["type_id"]?> "
                    <?=$type["type_id"] == $game["type_id"] ? "selected" : ""?>
                    > 
                    <?= $type["type_name"] ?> </option>
                <?php
            }
        ?>
    </select>

    <br>
    <button>บันทึก</button>
</form>
 <footer class="footer">
    <div class="footer-content" style=" text-align:center; padding:20px;  background-color: #4a2e80; color: #e2d8f3;border-top: 3px solid #e63946;">
        <p>&copy; 2026 W3-44-NATTHANICHA. All Rights Reserved.</p>
        
    </div>
    </footer>
</body>
</html>