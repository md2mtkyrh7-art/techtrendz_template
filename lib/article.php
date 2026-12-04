<?php

function getArticleById(PDO $pdo, int $id):array|bool
{
    $query = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $query->bindValue(":id", $id, PDO::PARAM_INT);
    $query->execute();
    return $query->fetch(PDO::FETCH_ASSOC);
}

function getArticles(PDO $pdo, ?int $limit = null, ?int $page = null): array
{
    $query = $pdo->prepare( "SELECT * FROM article ORDER BY id DESC LIMIT :limit");

    $query->bindValue(':limit', $limit ?? 3, PDO::PARAM_INT);

    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);




    /*
        @todo faire la requête de récupération des articles
        La requête sera différente selon les paramètres passés, commencer déjà juste avec la base en ignrorant les autre params
    */

    //$query->execute();
    //$result = $query->fetchAll(PDO::FETCH_ASSOC);
    //return $result;
}

function getTotalArticles(PDO $pdo):int|bool
{
    $query = $pdo->prepare("SELECT COUNT(*) FROM article");
    $query->execute();

    $result = $query->fetch(PDO::FETCH_ASSOC);
    return $result['total'];

    $query = $pdo->prepare("SELECT COUNT(*) AS total FROM article");
    $query->execute();

    $result = $query->fetch(PDO::FETCH_ASSOC);

    return (int) $result['total'];

    /*
        @todo récupérer le nombre total d'article (avec COUNT)
    */

    //$result = $query->fetch(PDO::FETCH_ASSOC);
    //return $result['total'];
}

function saveArticle(PDO $pdo, string $title, string $content, ?string $image, int $category_id, ?int $id = null): bool 
{
    if ($id === null) {
        $query = $pdo->prepare(
            "INSERT INTO article (title, content,image,category_id)
            VALUES (:title, :content, :image, :category_id)"
        );


        /*
            @todo si id est null, alors on fait une requête d'insection
        */
        //$query = ...
    } else {
        $query = $pdo->prepare(
            "UPDATE article
             SET title = :title,
                 content = :content,
                 image = :image,
                 category_id = :category_id
             WHERE id = :id"
        );

        $query->bindValue(':id', $id, PDO::PARAM_INT);


        /*
            @todo sinon, on fait un update
        */
        
        //$query = ...
        
        //$query->bindValue(':id', $id, $pdo::PARAM_INT);
    }

  $query->bindValue(':title', $title);
    $query->bindValue(':content', $content);
    $query->bindValue(':image', $image);
    $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);

    // @todo on bind toutes les valeurs communes
   

return $query->execute();

    //return $query->execute();  
}

function deleteArticle(PDO $pdo, int $id):bool
{

    $query = $pdo->prepare("DELETE FROM article WHERE id = :id");

    $query->bindValue(':id', $id, PDO::PARAM_INT);


    
    /*
        @todo Faire la requête de suppression
    */
    $query->execute();

 if ($query->rowCount() > 0) {
        return true;
    } else {
        return false;
    }
}


    /*
    $query->execute();
    if ($query->rowCount() > 0) {
        return true;
    } else {
        return false;
    }
    */
