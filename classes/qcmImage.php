<?php

/**
 * Classe destinée à contenir tous les éléments constitutifs d'une fonction type QCM avec image
 * @method displayImage() encore l'image et crée la balise html <img> correspondante
 * @method displayQuestion() utilise les propriétés de l'objet pour afficher la question et créer un formulaire HTML de réponse
 * @method displayAnswerForm() utilise les propriétés de l'objet pour afficher un formulaire de réponse
 * @method getDatabaseId() retourne l'identifiant de la question dans la BDD
 * @method getGoodAnswer()  retourne la bonne réponse
 * @method getGoodAnswerInTextForm() retourne la bonne réponse sous la forme de la proposition correspondante
 * @method getQuestion() retourne la question sous forme d'une chaine de caractères
 */
class qcmImage
{


    // --------------------7C : Compléter le constructeur, écrire les méthodes-------------------


    /**
     * Constructeur de la classe qcmTexte
     */
    public function __construct(
        private $imageData, ) {}
    

    /**
     * Crée à partir de du flux binaire extrait de la base de données une balise HTML <img>
     */
    private function displayImage()
    {
        echo '<img src = "data:image/png;base64,' . base64_encode($this->imageData) . '" width = "400px"/>';
    }

    /**
     * Affiche la question sous un format HTML inteligible 
     */
    public function displayQuestion()
    {
     }


    /**
     * Affiche un questionnaire à choix multiple associé aux réponses possibles
     */
    public function displayAnswerForm()
    {
      }


    /**
     * @return int l'id de la question correspondante dans la base de données
     */
    public function getDatabaseId()
    {
     }


    /**
     * @return string la bonne réponse de cet objet
     */
    public function getGoodAnswer()
    {
     }

    /**
     * @return string la bonne réponse de cet objet
     */
    public function getGoodAnswerInTextForm()
    {
    }

    /**
     * Renvoie la question sous un format plus court, l'image réduite
     */
    public function getQuestion()
    {
          
    }



}