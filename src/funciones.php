<?php

function getCategories()
{
    $categories = file_get_contents('https://api.chucknorris.io/jokes/categories');

    return json_decode($categories);
}

function categoryInCategories($category)
{
    $categories = getCategories();
    return in_array($category, $categories);
}

function getJokeByCategory($category,$complete = false)
{
    if(categoryInCategories($category)){
        $url = 'https://api.chucknorris.io/jokes/random?category=' . urlencode($category);
        if($response = file_get_contents($url)){
            if ($response === false) {
                return null;
            }
            $jokeData = json_decode($response, true);
            if(!$complete){
                return $jokeData['value'] ?? null;
            }else{
                return $jokeData ?? null;
            }
        };
    }else {
        return null;
    }
    
}



if (isset($_GET['category'])) {
    $category = $_GET['category'];
    $joke = getJokeByCategory($category,true);
    if ($joke) {
        echo json_encode($joke);
    } else {
        echo "<p>No joke found for the selected category.</p>";
    }
} else {
    echo json_encode(getCategories());
}
