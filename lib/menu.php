<?php
class Menu{
    
    private string $nom;
    private array $composants = [];
    
    public function __construct($nom){
        $this->nom = $nom;
    }
    
    public function ajouterComposant($composant){
        $this->composants[] = $composant;
    }
    
    public function creerItemLien($page, $texte){
        return [
            'page' => $page,
            'texte' => $texte
        ];
    }
    
    public function creerMenu($pageActive, $nomParametre){
        $code = "<ul>";
        
        foreach($this->composants as $composant){
            $classe = $composant['page'] === $pageActive ? " class='actif'" : "";
            $code .= "<li" . $classe . "><a href='index.php?" . $nomParametre . "=" . $composant['page'] . "'>" . $composant['texte'] . "</a></li>";
        }
        
        $code .= "</ul>";
        return $code;
    }
}
