<?php
require 'funciones.php';

$categories = getCategories();
if(isset($_GET['category'])) {
    $category = $_GET['category'];
    $joke = getJokeByCategory($category);
    if ($joke) {
        echo "<p>Joke: $joke</p>";
    } else {
        echo "<p>No joke found for the selected category.</p>";
    }
} else {
    echo "<p>Please select a category to get a joke.</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test from ChuckNorrys </title>
</head>
<body>
    <select name="category" id="category">
        <option value="">Select a category</option>
        <?php
        if (isset($categories)) {
            foreach ($categories as $cat) {
                echo "<option value=\"$cat\">$cat</option>";
            }
        } else {
            echo "<option value=\"\">No categories available</option>";
        }
        ?>  
    </select>
    <div id="joke">
        

    </div>
</body>
<script>
    document.getElementById('category').addEventListener('change', function() {
        const category = this.value;
        if (category) {
            fetch(`https://api.chucknorris.io/jokes/random?category=${encodeURIComponent(category)}`)
                .then(response => response.json())
                .then(data => {
                    const jokeDiv = document.getElementById('joke');
                    jokeDiv.innerHTML = `<p>Joke: ${data.value}</p>`;
                })
                .catch(error => {
                    console.error('Error fetching joke:', error);
                });
        } else {
            alert('Please select a category');
        }
    });
</script>

</html>