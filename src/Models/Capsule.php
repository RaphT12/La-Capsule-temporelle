<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database
{
    
    private $id;
    private $titre;
    private $auteur;
    private $destinataire;
    private $dateOuverture;
    private $Idtheme;
    private $Message;
    private $Dateajd;

    function setDateajd($values){
        if($values == 'ouvert' || $values == 'fermee'){
            $this->Dateajd = $values;
        }else{
            $this->Dateajd = "";
        }
    }

    function setId($values)
    {
        if($values == ""){
            throw new Exception("Id invalide");
        }
        $sql = "SELECT `id_capsule` FROM `capsule` WHERE `id_capsule` = :id";
        $query = $this->db->prepare($sql);
        $query->execute([':id' => $values]);
        
        if (!$query->fetch()) {
            throw new Exception("Id invalide");
        }

        $this->id = $values;
    }

    function setTitre($values){
        if($values == ''){
            throw new Exception("Le titre est obligatoire");
        }else if(mb_strlen($values) >= 100){
            throw new Exception("Le titre doit contenire moins de 100 caracteres");
        }else{
            $this->titre = htmlspecialchars($values);
        }
    }

    function setAuteur($values){
        if($values == ''){
            throw new Exception("L'auteur est obligatoire");
        }else if(mb_strlen($values) >= 50){
            throw new Exception("L'auteur doit contenire moins de 50 caracteres");
        }else{
            $this->auteur = htmlspecialchars($values);
        }
    }

    function setDestinataire($values){
        if($values == ''){
            throw new Exception("Le destinataire est obligatoire");
        }else if(mb_strlen($values) >= 50){
            throw new Exception("Le destinataire doit contenire moins de 50 caracteres");
        }else{
            $this->destinataire = htmlspecialchars($values);
        }
    }

    function setDateOuverture($values)
    {
        date_default_timezone_set('Europe/Paris');
        $dateajd = date("Y-m-d");
        if(empty($values)){
            throw new Exception("La date est obligatoir");
        }else if($values <= $dateajd){
            throw new Exception("La date doit être supérieur à la date d'aujourd'hui");
        }else{
            $this->dateOuverture = $values;
        }
    }

    function setIdTheme($values){
        if($values == ''){
            throw new Exception("Le theme est obligatoire");
        }else{
            $this->Idtheme = $values;
        }
    }

    function setText($values){
        if($values == ''){
            throw new Exception("Le message est obligatoire");
        }else{
            $this->Message = htmlspecialchars($values);
        }
    }

	function getAll()
    {
        $sql = "SELECT * FROM `capsule` JOIN `theme` ON `capsule`.`id_theme` = `theme`.`id_theme`";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute();
        return $QueryExecute->fetchAll();
    }

    function getAllById()
    {
        $sql = "SELECT * FROM `capsule` JOIN `theme` ON `capsule`.`id_theme` = `theme`.`id_theme` WHERE `id_capsule` = :id_capsule";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute(['id_capsule' => $this->id]);
        return $QueryExecute->fetch();
    }

    function creatCapsule()
    {
        $sql = "INSERT INTO `capsule` (`titre`, `message`, `auteur`, `date_ouverture`, `destinataire`, `id_theme`)
                VALUES (:titre, :message, :auteur, :date_ouverture, :destinataire, :id_theme)";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute([
            ':titre' => $this->titre,
            ':message' => $this->Message,
            ':auteur' => $this->auteur,
            ':date_ouverture' => $this->dateOuverture,
            ':destinataire' => $this->destinataire,
            ':id_theme' => $this->Idtheme,
        ]);
    }

    function getWithFiltre()
    {
        $sql = "SELECT * FROM `capsule` JOIN `theme` ON `capsule`.`id_theme` = `theme`.`id_theme` WHERE 1=1";
        $param = [];

        if($this->destinataire != ""){
            $sql .=" AND `destinataire` = :destinataire";
            $param['destinataire'] = $this->destinataire;
        }

        if($this->Dateajd != ""){
            if($this->Dateajd == "fermee")
                $sql .= " AND `date_ouverture` > CURDATE()";
            elseif($this->Dateajd == "ouvert"){
                $sql .= " AND `date_ouverture` < CURDATE()";
            }
        }

        $queryExecute = $this->db->prepare($sql);
        $queryExecute->execute($param);
        return $queryExecute ->fetchAll();
    }
}
