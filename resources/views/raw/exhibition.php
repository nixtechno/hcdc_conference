<?php
    include 'functions.php';
    $allBlocks = SelectAllBlock();

    if(empty($allBlocks)){
        include 'raw_block.php';
    }else{
        include 'processed_block.php';
    }
?>