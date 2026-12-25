<?php

require __DIR__ . '/../database.php';

$err = [];
$Titre = "";
$Categorie = "";
$Description = "";
$Difficulte = "";
$Formateur_id = "";

if($_SERVER['REQUEST_METHOD']== 'POST'){
    $Titre =trim($_POST ["titre"]??"");
    $Categorie =trim($_POST ["categorie"]??"");
    $Description =trim($_POST ["description"]??"");
    $Difficulte =trim($_POST ["difficulte"]??"");
    $Formateur_id =trim($_POST ["formateur_id"]??"");



if ($Titre == ""){
    $err [] = "Le champ titre est requis pour créer un sujet.";
}elseif(strlen($Titre) < 3){
        $err[]="Le titre doit contenir au moins 3 caractères.";
}
if($Categorie == ""){
    $err [] = "La catégorie renseignée n'est pas reconnue.";
}
if($Difficulte == ""){
    $err [] = "Veuillez renseigner un niveau de difficulté valide";
}
if($Formateur_id == ""){
    $err [] = "Aucun formateur correspondant n'a été trouvé."   ;
}
if(empty($err)){

$sql ="INSERT INTO Sujets(Titre, Categorie, Description, Difficulte, Formateur_id)
VALUES(:Titre , :Categorie , :Description , :Difficulte , :Formateur_id)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':Titre' => $Titre,
    ':Categorie' => $Categorie ,
    ':Description' => $Description ,
    ':Difficulte' => $Difficulte,
    ':Formateur_id' => $Formateur_id
]
);

header("Location: index.php ");
exit;
}

}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if(COUNT($err)!== 0): ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($err as $e):?>
        <li><?= $e ?></li>
        <?php endforeach; ?>
 
    </ul>
</div>
<?php endif;?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front" >Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd" >Base de données</option>
                    <option value="outils"  >Outils</option>
                    <option value="soft_skills"  >Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte" required>
                    <option value="">— Choisir —</option>
                    <option value="1" >1 · Facile</option>
                    <option value="2" >2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id" required>
                <option value="">— Choisir un formateur —</option>
                <option value="1" >Soufiane Boushaba</option>
                <option value="2">Hakim Alloui</option>
                <option value="3">Sihame Rahimi</option>
                <option value="4">Haitam Aboujad</option>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
