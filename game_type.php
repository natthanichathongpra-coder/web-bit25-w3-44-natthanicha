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
        $sql = "Select * from game_types";
        //              ทำงานที่ไหน,   ทำอะไร
        $result = mysqli_query($con, $sql);
        //ทดสอบตัวแปร
        // var_dump($sql);
    ?>
    <table border=1>
        <thead>
            <th>รหัส</th>
            <th>ประเภท</th>
        </thead>
        <?php
            foreach($result as $type){
                // var_dump($type);
                // $type["type_name"]
                ?>
                <tr>

                    <td> <?= $type["type_id"] ?> </td>
                    <td> <?= $type["type_name"] ?> </td>
                   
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