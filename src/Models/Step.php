<?php

namespace Models;

use Exception;
use PDO;

class Step extends Database
{
    private $id;
    private $trip_id;
    private $destination;
    private $duration;

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getTrip_id()
    {
        return $this->trip_id;
    }

    public function getDestination()
    {
        return $this->destination;
    }

    public function getDuration()
    {
        return $this->duration;
    }

    // Setters
    public function setTrip_id($value)
    {
        if (empty($value)) throw new Exception('Trip id is required');

        $value = trim(htmlspecialchars($value));
        if (strlen($value) < 1) throw new Exception('Trip id must be at least 1 character');
		if (!preg_match('/^[0-9 ]+$/', $value)) throw new Exception('Trip id can only contain numbers'); // Flemme de faire un regex
		$this->trip_id = trim(htmlspecialchars($value));
    }

    public function setDestination($value)
    {
        if (empty($value)) throw new Exception('Destination is required');

        $value = trim(htmlspecialchars($value));
		if (strlen($value) < 1 || strlen($value) > 120) throw new Exception('Destination must be between 1 and 120 characters');
		if (!preg_match('/^[a-zA-Z0-9 ]+$/', $value)) throw new Exception('Destination can only contain letters and numbers'); // Flemme de faire un regex

		$this->destination = trim(htmlspecialchars($value));
    }

    public function setDuration($value)
    {
        if (empty($value)) throw new Exception('Duration is required');

        $value = trim(htmlspecialchars($value));
        if (strlen($value) < 1 || strlen($value) > 50) throw new Exception('Duration must be between 1 and 50 characters');
		if (!preg_match('/^[a-zA-Z0-9 ]+$/', $value)) throw new Exception('Duration can only contain letters and numbers'); // Flemme de faire un regex
		$this->duration = trim(htmlspecialchars($value));
    }

    // All the other functions
    public function findAllByTripId($value)
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `steps` WHERE `trip_id` = :trip_id;");

        $queryExecute->bindValue(':trip_id', $value, PDO::PARAM_STR);

		return $queryExecute->fetchAll();
    }

    public function create()
    {
        $queryExecute = $this->db->prepare("INSERT INTO `steps`(`trip_id`, `destination`, `duration`) VALUES (':trip_id',':destination',':duration');");

        $queryExecute->bindValue(':trip_id', this->trip_id, PDO::PARAM_STR);
        $queryExecute->bindValue(':destination', this->destination, PDO::PARAM_STR);
        $queryExecute->bindValue(':duration', this->duration, PDO::PARAM_STR);

        return $queryExecute->execute();

    }

    public function deleteByTripId($value)
    {
        $queryExecute = $this->db->prepare("DELETE FROM `steps` WHERE `trip_id` = :trip_id;");

        $queryExecute->bindValue(':trip_id', this->trip_id, PDO::PARAM_STR);

        return $queryExecute->execute();
    }

}

?>
