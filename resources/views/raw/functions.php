<?php
    include 'dbconn.php';

    function InsertBlock($block_id,$block_status) {
        try {
          global $conn;
          $stmt = $conn->prepare("INSERT INTO blocks(block_no,status)
          VALUES (:no,:status)");
          $stmt->bindParam(':no', $block_id);
          $stmt->bindParam(':status', $block_status);
          $stmt->execute();
          $last_id = $conn->lastInsertId();
          return $last_id;
        }
        catch(PDOException $e){
          echo $e->getMessage();
        }
    }

    function CheckStoreBlock($block_id) {
        try {
            global $conn;
            $stmt = $conn->prepare("SELECT block_no FROM blocks WHERE block_no=:block");
            $stmt->bindParam(':block',$block_id);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $rows;
        }
        catch(PDOException $e){
            echo $e->getMessage();
        }
    }

    function CheckAllStoreBlock($block_id) {
        try {
            global $conn;
            $stmt = $conn->prepare("SELECT * FROM blocks WHERE block_no=:block");
            $stmt->bindParam(':block',$block_id);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $rows;
        }
        catch(PDOException $e){
            echo $e->getMessage();
        }
    }

    
    function SelectAllBlock() {
        try {
            global $conn;
            $stmt = $conn->prepare("SELECT * FROM blocks");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $rows;
        }
        catch(PDOException $e){
            echo $e->getMessage();
        }
    }

    function UpdateBlockStatus($block_id,$block_status) {
        try {
          global $conn;
          $stmt = $conn->prepare("UPDATE blocks SET status=:stats WHERE block_no=:bno ");
          $stmt->bindParam(':stats', $block_status);
          $stmt->bindParam(':bno', $block_id);
          $stmt->execute();
          $last_id = $conn->lastInsertId();
          return $last_id;
        }
        catch(PDOException $e){
          echo $e->getMessage();
        }
    }

    
    function FetchDescription($block_id) {
        try {
            global $conn;
            $stmt = $conn->prepare("SELECT block_desc FROM block_desc WHERE block_no=:block");
            $stmt->bindParam(':block',$block_id);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $rows;
        }
        catch(PDOException $e){
            echo $e->getMessage();
        }
    }
?>