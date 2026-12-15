<?php

require_once '../Includes/cnx.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['id_jeu']) || !is_numeric($_GET['id_jeu'])) {
    echo json_encode([]);
    exit;
}
$id_jeu = $_GET['id_jeu'];


$requete = $cnx->prepare(
    'SELECT participants.nom, participants.prenom
     FROM participants
     INNER JOIN jouer ON participants.id_participant = jouer.id_participant
     WHERE jouer.id_jeu = :id_jeu
     ORDER BY participants.nom, participants.prenom'
);
$requete->execute(['id_jeu' => $id_jeu]);
$inscrits = $requete->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($inscrits);