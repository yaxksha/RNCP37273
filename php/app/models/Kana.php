<?php

class Kana
{
    private $id;
    private $kana;
    private $romaji;
    private $categorie;
    private $type;

    public function findAll(PDO $pdo)
    {
        $sql = "SELECT * FROM kana ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategorieAndType(PDO $pdo, string $categorie, string $type)
    {
        $sql = "SELECT * FROM kana WHERE categorie = :categorie AND type = :type ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'categorie' => $categorie,
            'type' => $type
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByType(PDO $pdo, string $type)
    {
        $sql = "SELECT * FROM kana WHERE type = :type ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['type' => $type]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategorie(PDO $pdo, string $categorie)
    {
        $sql = "SELECT * FROM kana WHERE categorie = :categorie ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['categorie' => $categorie]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

        public function getByTypeAndCategory($pdo, $type, $category)
        {
            $sql = "SELECT * FROM kana WHERE type = :type AND categorie = :category";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':type' => $type,
                ':category' => $category
            ]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function sendResultat($pdo, $userId, $typeKana, $mode,$bonnes, $total, $reponses, $categorieQuiz){
         $stmt = $pdo->prepare("
             INSERT INTO quiz_resultats (user_id, type_kana, mode, score, total_questions, reponses, categorie)
             VALUES (:user_id, :type, :mode, :score, :total, :reponses, :categorie)
         ");

         $stmt->execute([
             'user_id' => $userId,
             'type' => $typeKana,
             'mode' => $mode,
             'score' => $bonnes,
             'total' => $total,
             'reponses' => json_encode($reponses),
             'categorie' => $categorieQuiz,  
         ]);
         }
}
