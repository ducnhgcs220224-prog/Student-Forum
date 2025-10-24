<?php // File: editjoke.php

// Kết nối CSDL và bắt đầu khối try...catch
include 'includes/DatabaseConnection.php';

try {
    // --- PHẦN 1: XỬ LÝ FORM KHI NGƯỜI DÙNG NHẤN "SAVE" (POST) ---
    if (isset($_POST['joketext'])) {

        // Chuẩn bị câu lệnh UPDATE CSDL
        $sql = 'UPDATE jokes 
                SET joketext = :joketext 
                WHERE id = :id';
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':id', $_POST['jokeid']); // Lấy ID từ trường ẩn
        $stmt->execute();

        // Chuyển hướng người dùng về trang danh sách
        header('location: jokes.php');
        exit();
    
    // --- PHẦN 2: LẤY DỮ LIỆU KHI NGƯỜI DÙNG NHẤN LINK "EDIT" (GET) ---
    } else {
        
        // Lấy ID của joke từ URL (GET)
        $jokeId = $_GET['id'];

        // Chuẩn bị câu lệnh SELECT để lấy 1 joke duy nhất
        $sql = 'SELECT * FROM jokes WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $jokeId);
        $stmt->execute();

        // Lấy dữ liệu của joke đó
        $joke = $stmt->fetch();

        // Đặt tiêu đề và chuẩn bị hiển thị template
        $title = 'Edit joke';
        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    }

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing joke: ' . $e->getMessage();
}

// Tải layout chính để hiển thị trang (hoặc thông báo lỗi)
include 'templates/layout.html.php';
?>