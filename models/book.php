<?php

class Book
{
    private $book_id;
    private $title;
    private $author;
    private $availability;

    public function __construct($title = '', $author = '', $book_id = '', $availability = true)
    {
        $this->title = $title;
        $this->author = $author;
        $this->book_id = $book_id;
        $this->availability = $availability;
    }

    public function getBookId()
    {
        return $this->book_id;
    }

    public function setBookId($book_id)
    {
        $this->book_id = $book_id;
    }

    public function getTitle()
    {
        return $this->title;
    }
    public function setTitle($title)
    {
        $this->title = $title;
    }
    public function getAuthor()
    {
        return $this->author;
    }
    public function setAuthor($author)
    {
        $this->author = $author;
    }
    public function getAvailability()
    {
        return $this->availability;
    }
    public function setAvailability($availability)
    {
        $this->availability = $availability;
    }

    // Method to bowrrow the book
    public function borrowBook()
    {
        if ($this->availability == 1) {
            $this->availability = 0;
            return "You have successfully borrowed '{$this->title}'.";
        } else {
            return "Sorry, '{$this->title}' is currently unavailable.";
        }
    }

    // Method to return the book
    public function returnBook()
    {
        $this->availability = 1;
        return "You have successfully returned '{$this->title}'.";
    }

    //display book details
    public function displayDetails()
    {
        $status = $this->availability ? "Available" : "Unavailable";
        return "Title: {$this->title}, Author: {$this->author}, Status: {$status}";
    }
}
