<form action="addjoke.php" method="post" enctype="multipart/form-data">
    <label for="joketext">Enter your joke:</label><br>
    <textarea id="joketext" name="joketext" rows="4" cols="50"></textarea><br><br>

    <label for="image">Select image:</label>
    <input type="file" name="image" id="image" accept="image/*"><br><br>

    <input type="submit" value="Add Joke">
</form>
