<?php 
class ForumCategorie{
    

	private $id;
    private $categorie;
   

    public function findAll($pdo)
    {
        $sql = "SELECT * FROM forumcategorie";

        $stmt = $pdo->prepare($sql);
       

        $stmt->execute();

        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    public function findCategoryById($pdo, $id_categorie)
    {
        $sql = "SELECT * FROM forumcategorie WHERE id = :id_categorie";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_categorie', $id_categorie, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getCategory($pdo, $id){
        $sql = "SELECT id, categorie FROM forumcategorie WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        return  $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>