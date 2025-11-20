<?php

class Library 
{
    private $books = array();
    private $members = array();

    public function __construct($books = array(), $members = array())
    {
        $this->books = $books;
        $this->members = $members;
    }

    public function addBook($book)
    {
        $this->books[] = $book;
    }

    public function removeBook($bookTitle)
    {
        foreach ($this->books as $key => $book) {
            if ($book->getTitle() === $bookTitle) {
                unset($this->books[$key]);
                // Reindex the array
                $this->books = array_values($this->books);
                return "Book '{$bookTitle}' has been removed from the library.";
            }
        }
        return "Book '{$bookTitle}' not found in the library.";
    }

    public function displayBooks()
    {
        foreach ($this->books as $book) {
            echo $book->displayDetails() . "\n";
        }
    }

    public function addMember($member)
    {
        $this->members[] = $member;
    }

    public function removeMember($memberID)
    {
        foreach ($this->members as $key => $member) {
            if ($member->getMemberID() === $memberID) {
                unset($this->members[$key]);
                // Reindex the array
                $this->members = array_values($this->members);
                return "Member with ID '{$memberID}' has been removed from the library.";
            }
        }
        return "Member with ID '{$memberID}' not found in the library.";
    }

    public function displayMembers()
    {
        foreach ($this->members as $member) {
            echo $member->displayMemberDetails() . "\n";
        }
    }
}