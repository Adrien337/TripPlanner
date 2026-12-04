<?php

namespace Models;

use Exception;
use PDO;

class Trip extends Database
{
    private $id;
    private $title;
    private $description;
    private $budget;
    private $season;
    private $created_at; // Pas besoin mais on sait jamais

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getBudget()
    {
        return $this->budget;
    }

    public function getSeason()
    {
        return $this->season;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }

    // Setters
    public function setTitle($value)
    {
        if (empty($value)) throw new Exception('Title is required');

        $value = trim(htmlspecialchars($value));
		if (strlen($value) < 1 || strlen($value) > 150) throw new Exception('Title must be between 1 and 150 characters');
		if (!preg_match('/^[a-zA-Z0-9 ]+$/', $value)) throw new Exception('Title can only contain letters and numbers'); // Flemme de faire un regex

		$this->title = trim(htmlspecialchars($value));
    }

    public function setDescription($value)
    {
        if (empty($value)) throw new Exception('Description is required');

        $value = trim(htmlspecialchars($value));
		if (strlen($value) < 1) throw new Exception('Description must be at least 1 character');
		if (!preg_match('/^[a-zA-Z0-9 ]+$/', $value)) throw new Exception('Description can only contain letters and numbers'); // Flemme de faire un regex

		$this->description = trim(htmlspecialchars($value));
    }

    public function setBudget($value)
    {
        if (empty($value)) throw new Exception('Budget is required');

        $value = trim(htmlspecialchars($value));
        if (strlen($value) < 1) throw new Exception('Budget must be at least 1 character');
		if (!preg_match('/^[0-9 ]+$/', $value)) throw new Exception('Budget can only contain numbers'); // Flemme de faire un regex
		$this->budget = trim(htmlspecialchars($value));
    }

    public function setSeason($value)
    {
        if (empty($value)) throw new Exception('Season is required');

        $value = trim(htmlspecialchars($value));
        if (strlen($value) < 1) throw new Exception('Budget must be at least 1 character');
		if (!preg_match('/^[A-Za-z]+$/', $value)) throw new Exception('Budget can only contain characters'); // Flemme de faire un regex
		if (!strtolower($value) == ('printemps' || 'ete' ||'automne' || 'hiver')) throw new Exception('Season must be either "printemps", "ete", "automne" or "hiver".'); // Je sais c'est moche

		$this->season = trim(htmlspecialchars($value));
    }

    // All the other functions
    public function findAll()
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `trips` ORDER BY created_at DESC;");

		return $queryExecute->fetchAll();
    }

    public function findById($value)
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `trips` WHERE id = :id;");

        $queryExecute->bindValue(':id', $value, PDO::PARAM_STR);

		return $queryExecute->fetchAll();
    }

    public function create()
    {
        $queryExecute = $this->db->prepare("INSERT INTO `trips`(`title`, `description`, `budget`, `season`) VALUES (':title',':description',':budget',':season')");

        $queryExecute->bindValue(':title', this->title, PDO::PARAM_STR);
        $queryExecute->bindValue(':description', this->description, PDO::PARAM_STR);
        $queryExecute->bindValue(':budget', this->budget, PDO::PARAM_STR);
        $queryExecute->bindValue(':season', this->season, PDO::PARAM_STR);

        $queryExecute->execute();
        return $this->id;

    }

    public function update()
    {
        $queryExecute = $this->db->prepare("UPDATE `trips` SET `title`=':title',`description`=':description',`budget`=':budget',`season`=':season' WHERE 1;");

        $queryExecute->bindValue(':title', this->title, PDO::PARAM_STR);
        $queryExecute->bindValue(':description', this->description, PDO::PARAM_STR);
        $queryExecute->bindValue(':budget', this->budget, PDO::PARAM_STR);
        $queryExecute->bindValue(':season', this->season, PDO::PARAM_STR);

        return $queryExecute->execute();
    }

    public function delete()
    {
        $queryExecute = $this->db->prepare("DELETE FROM `trips` WHERE `id` = :id;");

        $queryExecute->bindValue(':id', this->id, PDO::PARAM_STR);

        return $queryExecute->execute();
    }

}

?>
