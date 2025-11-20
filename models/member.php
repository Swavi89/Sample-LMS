<?php

class Member
{
    //Instance variables
    private $member_id;
    private $name;

    private $borrowedBooks = array();

    //constructor
    public function __construct($name = '', $member_id = '', $borrowedBooks = array())
    {
        $this->member_id = $member_id;
        $this->name = $name;
        $this->borrowedBooks = $borrowedBooks;
    }

    //Getter and Setter methods

    public function getMemberId()
    {
        return $this->member_id;
    }
    public function setMemberId($member_id)
    {
        $this->member_id = $member_id;
    }

    public function getName()
    {
        return $this->name;
    }
    public function setName($name)
    {
        $this->name = $name;
    }

    public function getBorrowedBooks()
    {
        return $this->borrowedBooks;
    }
    public function setBorrowedBooks($borrowedBooks)
    {
        $this->borrowedBooks = $borrowedBooks;
    }

    public function borrowBook($bookTitle)
    {
        $this->borrowedBooks[] = $bookTitle;
        return "Book '{$bookTitle}' has been added to borrowed books.";
    }

    public function returnBook($bookTitle)
    {
        $key = array_search($bookTitle, $this->borrowedBooks);
        if ($key !== false) {
            unset($this->borrowedBooks[$key]);
            // Reindex the array
            $this->borrowedBooks = array_values($this->borrowedBooks);
            return "Book '{$bookTitle}' has been returned.";
        } else {
            return "Book '{$bookTitle}' not found in borrowed books.";
        }
    }

    //display member details
    public function displayMemberDetails()
    {
        return "Name: {$this->name}, Member ID: {$this->member_id}, Borrowed Books: " . implode(", ", $this->borrowedBooks);
    }
}
