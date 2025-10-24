<?php
if (isset($_POST['joketext'])) {
    try {
        include 'includes/DatabaseConnection.php';

        $uploadDir = __DIR__ . '/images/';
        $imageName = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imageName = basename($_FILES['image']['name']);
            $imageName = str_replace(' ', '_', $imageName);
            $uploadFile = $uploadDir . $imageName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                throw new Exception('Image upload failed. Check folder permissions or file size.');
            }
        }

        $sql = 'INSERT INTO jokes (joketext, jokedate, image, authorid)
                VALUES (:joketext, CURDATE(), :image, 1)'; 
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext'], PDO::PARAM_STR);
        $stmt->bindValue(':image', $imageName, PDO::PARAM_STR);
        $stmt->execute();

        header('Location: jokes.php');
        exit();

    } catch (Exception $e) {
        $title = 'An error has occurred';
        $output = 'Error: ' . $e->getMessage();
    }
} else {
    $title = 'Add a new joke';
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';
?>