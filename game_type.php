<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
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
     <div style="margin-bottom: 15px;">
        <a href="index.php">
            <button type="button" style="padding: 8px 15px; cursor: pointer;">Home</button>
        </a>
    </div>
    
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
</body>
</html>