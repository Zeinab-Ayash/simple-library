<?php 

$mysqli = new mysqli("localhost", "root", "mysqladmin123$$" ,"library", 3307);

if ($mysqli->connect_error){
    die("connection error: " . $mysqli->connect_error);
}

echo "connected successfully<br>";

$mysqli->query("insert into authors(name) values 
('J.K. Rowling'),
('Stephen King'),
('Agatha Christie')");

$mysqli->query("insert into books(title,author_id,year) values
('Harry Potter', 3, 2007),
('It', 4, 1986),
('The Long Walk', 4, 1979),
('The Stand', 4, 1978),
('Murder on the Orient Express', 5, 1934)");

$result= $mysqli->query("select b.title, a.name, b.year from books as b join authors as a on b.author_id = a.id"); 
$data= [];
$row = $result->fetch_assoc();
while($row){
    $data[] = $row;
    $row = $result->fetch_assoc();
}

foreach ($data as $e){
    echo "Book: " . $e['title'] . " | Author: " . $e['name'] . " | Year: " . $e['year'] . "<br>";
   }

$mysqli->query("update books set title = 'IT (updated)' where id = 2");

$mysqli->query("delete from books where id = 2");



