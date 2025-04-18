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
        private int $databaseId,
        private $imageData,
        private string $answerA,
        private string $answerB, 
        private string $answerC, 
        private string $answerD, 
        private string $goodAnswer) {}
    

    /**
     * Crée à partir de du flux binaire extrait de la base de données une balise HTML <img>
     */
    private function displayImage($width)
    {
        echo '<img src = "data:image/png;base64,' . base64_encode($this->imageData) . '" width = "'.$width.'"/>';
    }

    /**
     * Affiche la question sous un format HTML inteligible 
     */
    public function displayQuestion()
    {
        echo "À quoi correspond cette image ?";
        $this->displayImage(300);
    }


    /**
     * Affiche un questionnaire à choix multiple associé aux réponses possibles
     */
    public function displayAnswerForm()
    {
        echo '
        <form action="scripts/validateAnswer.php" method="GET"> 
            <fieldset>
                <legend>Choisissez une réponse :</legend>
                <div>
                    <input type="radio" id="answerA" name="answer" value="a"/>
                    <label for="answerA">'.$this->answerA.'</label>
                </div>
                  <div>
                    <input type="radio" id="answerB" name="answer" value="b"/>
                    <label for="answerB">'.$this->answerB.'</label>
                </div>
                  <div>
                    <input type="radio" id="answerC" name="answer" value="c"/>
                    <label for="answerC">'.$this->answerC.'</label>
                </div>
                  <div>
                    <input type="radio" id="answerD" name="answer" value="d"/>
                    <label for="answerD">'.$this->answerD.'</label>
                </div>
            </fieldset>
            <input type="submit" value="Valider" />
        </form>';
    }


    /**
     * @return int l'id de la question correspondante dans la base de données
     */
    public function getDatabaseId()
    {
        return $this->databaseId;
     }


    /**
     * @return string la bonne réponse de cet objet
     */
    public function getGoodAnswer()
    {
        return $this->goodAnswer;
     }

    /**
     * @return string la bonne réponse de cet objet
     */
    public function getGoodAnswerInTextForm()
    {
        switch ($this->goodAnswer) {
            case 'a':
                $answer = $this->answerA;
                break;
            case 'b':
                $answer = $this->answerB;
                break;
            case 'c':
                $answer = $this->answerC;
                break;
            case 'd':
                $answer = $this->answerD;
                break;
        };

        return $answer;
    }

    /**
     * Renvoie la question sous un format plus court, l'image réduite
     */
    public function getQuestion()
    {
        echo "À quoi correspond cette image ?";
        $this->displayImage(30);
    }
}