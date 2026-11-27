<!DOCTYPE html> 
<html lang="en"> 
<head> <meta charset="UTF-8"> 
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	 <title>Week 2 - Advanced PHP</title>
</head> 
<body>
	<h1>Week 2 - Advanced PHP</h1> 
	<p>Full Stack Web Development - Week 2 Tutorial</p>
<?php 
	//Exercise 1//
	$categories = ["Laptops", "Phones", "Accessories", "Audio"];
	echo "<h2> Exercise 1</h2>";
	echo "<h3> Categories</h3>";
	echo"<ul>";
	foreach($categories as $value) {
		echo"<li>";
		echo $value."<br>";
		 echo"</li>";
	}
    echo"</ul>";

    //Exercise 2//
    $product = [ "name" => "Wireless Mouse", "price" => 850, "stock" => 12];
    echo"<h2> Exercise 2 </h2>";
    echo"<h3> Products</h3>";
    echo "<ul>";
    foreach ($product as $key => $value) {
    	echo "<li>";
    	echo $key . " => " . $value ."<br>";
        echo"</li>";
    }
    echo"</ul>";

    //Exercise 3//
    echo"<h2>Exercise 3</h2>";
    echo"<h3> New products are added</h3>";
    $products = [ ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12], 
           ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
           ["id" => 103, "name"=> "Airpod", "category"=>"Accessories", "price"=>400,"stock"=>10],
           ["id"=> 104,"name"=> "Phone cover","category"=>"Accessories","price"=>200,"stock"=>5],
           ["id"=>105,"name"=> "Laptop cover","category"=>"Accessories","price"=>1000,"stock"=>8 ] ];

    //Exercise 4//
     echo"<h2>Exercise 4</h2>";
    echo"<h3> New products</h3>";
    $products = [ ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12], 
           ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
           ["id" => 103, "name"=> "Airpod", "category"=>"Accessories", "price"=>400,"stock"=>10],
           ["id"=> 104,"name"=> "Phone cover","category"=>"Accessories","price"=>200,"stock"=>5],
           ["id"=>105,"name"=> "Laptop cover","category"=>"Accessories","price"=>1000,"stock"=>8 ] ];
    echo "<ul>";
    foreach($products as $product){
    echo"<li>";
    echo $product["id"] . " - " .
         $product["name"] . " - " .
         $product["category"] . " - Rs. " .
         $product["price"] . " - Stock: " .
         $product["stock"];
    echo"</li>";
}
    echo"</ul>";

?> 
</body> 
</html>