<?php

/**
 * Classe destinée à contenir tous les éléments constitutifs d'une fonction type QCM basée sur du texte
 * @method displayQuestion()  utilise les propriétés de l'objet pour afficher la question 
 * @method displayAnswerForm() utilise les propriétés de l'objet pour afficher un formulaire de réponse
 * @method getDatabaseId() retourne l'identifiant de la question dans la BDD
 * @method getGoodAnswer()  retourne la bonne réponse
 * @method getGoodAnswerInTextForm() retourne la bonne réponse sous la forme de la proposition correspondante
 * @method getQuestion() retourne la question sous forme d'une chaine de caractères
 */
class qcmTexte
{
    /**
     * Constructeur de la classe qcmTexte
     */
    public function __construct(
        private int $databaseId,
        private string $question, 
        private string $answerA, 
        private string $answerB, 
        private string $answerC, 
        private string $answerD, 
        private string $goodAnswer) {}

    /**
     * Affiche la question
     */
    public function displayQuestion()
    {
        echo $this->question;
        
    }

    /**
     * Affiche un questionnaire à choix multiple associé aux réponses possibles
     */
    public function displayAnswerForm()
    {
        #----------------------6A-----------------------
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
     * Renvoie la question
     */
    public function getQuestion()
    {
        return $this->question;
        
    }


    /**
     * @return string la réponse attendue sous sa forme textuelle, telle que proposée à l'utilisateur quand la question est posée
     */
    public function getGoodAnswerInTextForm()
    {
      switch($this->goodAnswer){
        case "a":
            return $this->answerA;
            break;
        case "b":
            return $this->answerB;
            break;
        case "c":
            return $this->answerC;
            break;
        case "d":
            return $this->answerD;
            break;
      }
    }

}