<?php
    include 'functions.php';
    $block_id = $_POST['id'];
    $desc = FetchDescription($block_id);
    if(!empty($desc)){
        echo $desc[0]['block_desc'];
    }else{
        echo 'No room description available';
    }
?>