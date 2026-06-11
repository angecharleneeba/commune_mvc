<?php 
require "models\commune.php";


class commune
{
public function enregistrement(){
    $communes = new communemodel();

    if (isset($_POST['btn_ajouter'])) {
        $communes->nom = $_POST['sai_nom'];
        $communes->coord= $_POST['sai_coord'];
        $communes->couleur = $_POST['sai_couleur'];

        $sol=$communes->ajoutermodel();
        if ($sol==true) {
            echo"succes";
        }else {
            echo"echec";
        }
    }
    include "views/commune/enregistrement-commune.php";
    
}

public function modifier(){
    $communes = new communemodel();

    if (isset($_POST['btn_modifier'])) {
        $communes->nom = $_POST['sai_nom'];
        $communes->coord= $_POST['sai_coord'];
        $communes->couleur = $_POST['sai_couleur'];

        $sol = $communes->modifiermodel();
        if ($sol==true) {
            echo"succes";
        }else {
            echo"echec";
        }
    }
    include "views/commune/modifier-commune.php";
    
}

public function liste(){
$communes = new communemodel();
$res = $communes->listemodel();

include "views/commune/liste-commune.php";

}

}



?>