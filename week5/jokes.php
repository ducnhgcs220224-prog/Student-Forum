<?php
try {
    include 'includes/DatabaseConnection.php';

    // $sql = 'SELECT id, joketext, jokedate, `image` FROM jokes';
    $sql = 'SELECT jokes.id, joketext, `name`, email 
        FROM jokes 
        INNER JOIN author ON jokes.authorid = author.id';
        
    $result = $pdo->query($sql);

    $jokes = $result->fetchAll(PDO::FETCH_ASSOC);

    $title = 'Joke list';

    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>
