<!doctype html>
<html>
    <head>
        <title>My Website</title>   
    </head>
    <body>
        <form action="addfood.php" method="post">
            FoodName: <input type="text" name="foodname"><br>
            Description: <input type="text" name="description"><br>
            Price: <input type="number" name="price"><br>
            Stock: <input type="number" name="stock"><br>
            Category:<br> 
            <input type="radio" name="category" value="sandwich"> Sandwich<br>
            <input type="radio" name="category" value="drink"> Drink<br>
            <input type="radio" name="category" value="snack"> Snack<br>
            <input type="submit" value="Submit">
        </form>
    </body>
</html>
