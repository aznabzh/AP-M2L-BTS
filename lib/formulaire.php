<?php
class Formulaire{
    
    private string $codeHTML = "";
    
    public function __construct($action){
        $this->codeHTML = "<form method='post' action='" . $action . "'>";
    }
    
    public function ajouterComposantLigne($composant){
        $this->codeHTML .= "<div class='ligne'>" . $composant . "</div>";
    }
    
    public function creerLabel($texte, $for = ''){
        return "<label for='" . $for . "'>" . $texte . "</label>";
    }
    
    public function creerInputTexte($name, $type, $value = '', $placeholder = ''){
        return "<input type='" . $type . "' name='" . $name . "' value='" . $value . "' placeholder='" . $placeholder . "' />";
    }
    
    public function creerInputSubmit($name, $value){
        return "<input type='submit' name='" . $name . "' value='" . $value . "' />";
    }
    
    public function fermerFormulaire(){
        return $this->codeHTML . "</form>";
    }
}
