<?php
    include 'functions.php';
    $a1 = $_POST['block_a1'];
    $a2 = $_POST['block_a2'];
    $a3 = $_POST['block_a3'];
    $a4 = $_POST['block_a4'];
    $a5 = $_POST['block_a5'];
    $a6 = $_POST['block_a6'];
    $a7 = $_POST['block_a7'];

    // b block apart from 48
    $b1 = $_POST['block_b1'];
    $b2 = $_POST['block_b2'];
    $b3 = $_POST['block_b3'];
    $b4 = $_POST['block_b4'];
    $b5 = $_POST['block_b5'];
    $b6 = $_POST['block_b6'];
    $b7 = $_POST['block_b7'];
    $b8 = $_POST['block_b8'];
    $b9 = $_POST['block_b9'];
    $b10 = $_POST['block_b10'];
    $b11 = $_POST['block_b11'];
    $b12 = $_POST['block_b12'];
    $b13 = $_POST['block_b13'];
    $b14 = $_POST['block_b14'];
    $b15 = $_POST['block_b15'];
    $b16 = $_POST['block_b16'];
    $b17 = $_POST['block_b17'];
    $b18 = $_POST['block_b18'];
    $b19 = $_POST['block_b19'];
    $b20 = $_POST['block_b20'];
    $b21 = $_POST['block_b21'];
    $b22 = $_POST['block_b22'];
    $b23 = $_POST['block_b23'];
    $b24 = $_POST['block_b24'];
    $b25 = $_POST['block_b25'];
    $b26 = $_POST['block_b26'];
    $b27 = $_POST['block_b27'];
    $b28 = $_POST['block_b28'];
    $b29 = $_POST['block_b29'];
    $b30 = $_POST['block_b30'];
    $b31 = $_POST['block_b31'];
    $b32 = $_POST['block_b32'];
    $b33 = $_POST['block_b33'];
    $b34 = $_POST['block_b34'];
    $b35 = $_POST['block_b35'];
    $b36 = $_POST['block_b36'];
    $b37 = $_POST['block_b37'];
    $b38 = $_POST['block_b38'];
    $b39 = $_POST['block_b39'];
    $b40 = $_POST['block_b40'];
    $b41 = $_POST['block_b41'];
    $b42 = $_POST['block_b42'];
    $b43 = $_POST['block_b43'];
    $b45 = $_POST['block_b45'];
    $b46 = $_POST['block_b46'];
    $b47 = $_POST['block_b47'];

    $b49 = $_POST['block_b49'];

    $b53 = $_POST['block_b53'];
    $b54 = $_POST['block_b54'];
    $b55 = $_POST['block_b55'];
    $b56 = $_POST['block_b56'];
    $b57 = $_POST['block_b57'];
    $b58 = $_POST['block_b58'];
    $b59 = $_POST['block_b59'];
    $b60 = $_POST['block_b60'];
    $b61 = $_POST['block_b61'];
    $b62 = $_POST['block_b62'];
    $b63 = $_POST['block_b63'];
    $b64 = $_POST['block_b64'];

    // create an array to store all the values

    foreach ($_POST as $key => $value) {
        $process_block = explode('_',$key);
        
        $block_id = $process_block[1];
        $block_status = $value;
        $checkIfStored = CheckStoreBlock($block_id);
        if(empty($checkIfStored)){
            InsertBlock($block_id,$block_status);
        }else{
            UpdateBlockStatus($block_id,$block_status);
        }
        // check if block already inserted in db else update the status
    }
?>