<?php 
class communemodel
{
public $id;
public $nom;
public $coord;
public $couleur;

public $con;

public function __constuct(){
    $this->con = new PDO("mysql:host=localhost;dbname=dg","root","");
}

public function ajoutercommune(){
    $req=$this->con->prepare("INSERT INTO commune VALUES(null,:nom,:coord,:couleur)");
    $req->bindParam("nom",$this->nom);
    $req->bindParam("coord",$this->coord);
    $req->bindParam("couleur",$this->couleur);
    $sol=$req->execute();
    
    return $sol;
}

public function listecommune(){
    $req=$this->con->prepare("SELECT* FROM commune ");
    $req->execute();
    $res=$req->fetchAll();

    return $res;
}

public function modifiercommune(){
    $req=$this->con->prepare("UPDATE commune SET(nom=:nom,coord=:coord,couleur=:couleur)");
    $req->bindParam("nom",$this->nom);
    $req->bindParam("coord",$this->coord);
    $req->bindParam("couleur",$this->couleur);
    $sol=$req->execute();

    return $sol;

}

}

?>