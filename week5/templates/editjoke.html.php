<?php // File: templates/editjoke.html.php ?>

<form action="" method="post">
    <input type="hidden" name="jokeid" value="<?=$joke['id']?>">

    <label for="joketext">Edit your question here:</label><br>
    
    <textarea id="joketext" name="joketext" rows="4" cols="50"
    ><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></textarea><br><br>

    <input type="submit" value="Save">
</form>