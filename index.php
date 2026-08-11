<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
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
    //แสดง error

    // Report all PHP errors
    error_reporting(E_ALL);

    // Force errors to be displayed on the screen
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

        include 'action/connect.php';

        //$con = false
        //!$con = true

        // if(!$con){
        //     echo 'Can Not connect DB.';
        // }else{
        //     echo 'Connect Success.';
        // }
        //      เลือก  ทั้งหมด จาก ตาราง เกม
        $sql = "Select * from games";
        //              ทำงานที่ไหน,   ทำอะไร
        $result = mysqli_query($con, $sql);
        //ทดสอบตัวแปร
        // var_dump($sql);
    ?>


    <table border=1>
        <thead>
            <th>รหัสเกม</th>
            <th>ชื่อเกม</th>
            <th>ราคา</th>
            <th>ภาพปก</th>
            <th>ประเภท</th>
        </thead>

        <?php
            foreach($result as $game){
                // var_dump($game);
                // $game["game_name"]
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