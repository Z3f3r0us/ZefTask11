<?php

class Book {

    public $Title;
    public $Author;
    public $Year;
    public $Availability;

    public function __construct($title, $author, $year) {
        $this->Title        = $title;
        $this->Author       = $author;
        $this->Year         = $year;
        $this->Availability = true;
    }

    public function displayBookInfo() {
        return "<br>Title: $this->Title, 
                <br>Author: $this->Author,
                <br>Year: $this->Year, 
                <br>Availability: " . ($this->Availability ? "Available" : "Not Available");
    }

    public function borrowBook() {
        if ($this->Availability) {
            $this->Availability = false;
            return "<br>You have borrowed '$this->Title' is available.";
        
        } else {
            return "<br>Apologies '$this->Title' is not available.";
            
        }
    }

    public function returnBook() {
        if ($this->Availability) {         
            $this->Availability = true;
            return "<br>You have returned '$this->Title'.";  
        } else {
            return "<br>Apologies '$this->Title' is used by someone else";
        }
    }

}


$book1 = new Book("The Great Gatsby", "F. Scott Fitzgerald", 1925);

echo $book1->displayBookInfo();
echo "<br>";
echo $book1->borrowBook();
echo $book1->displayBookInfo();  
echo "<br>";
echo $book1->returnBook();
echo $book1->displayBookInfo();


?>

