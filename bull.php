<?php
require('fpdf/fpdf.php');
include_once "Traitement/requete.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$donnees = getDonneesCompletesEtudiant($id);

$etudiant         = $donnees['etudiant'];          
$notes_par_module = $donnees['notes_par_module'];  
$moyenne_generale = $donnees['moyenne_generale'];  
$statut           = $donnees['statut'];           


$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(20, 20, 20);

$largeur = 170;

// TITRE
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell($largeur, 10, 'BULLETIN DE NOTES', 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell($largeur, 6, 'Annee scolaire ' . date('Y'), 0, 1, 'C');
$pdf->Ln(5);

//  INFORMATIONS DE L'ETUDIANT 
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell($largeur, 8, "INFORMATIONS DE L'ETUDIANT", 0, 1);

$pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
$pdf->Ln(3);

$pdf->SetFont('Arial', '', 10);

$moitie = $largeur / 2;

$pdf->Cell($moitie, 7, 'Matricule : ' . $etudiant['matricule'], 0, 0);
$pdf->Cell($moitie, 7, 'Date      : ' . date('d/m/Y'), 0, 1);

$pdf->Cell($moitie, 7, 'Prenom    : ' . ($etudiant['prenom']), 0, 0);
$pdf->Cell($moitie, 7, 'Nom       : ' . ($etudiant['nom']), 0, 1);

$pdf->Cell($moitie, 7, 'Classe    : ' . ($etudiant['nom_classe']), 0, 0);
$pdf->Cell($moitie, 7, 'Niveau    : ' . ($etudiant['nom_niveau']), 0, 1);

$pdf->Ln(5);

// ---- TABLEAU DES NOTES ----
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell($largeur, 8, 'RELEVE DE NOTES', 0, 1);
$pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
$pdf->Ln(3);

// Largeurs des colonnes du tableau
$col_module  = 80;   
$col_devoir  = 30;   
$col_examen  = 30;   
$col_moyenne = 30;  

// En-tête du tableau (fond gris)
$pdf->SetFillColor(200, 200, 200);  // gris clair
$pdf->SetFont('Arial', 'B', 10);

$pdf->Cell($col_module,  8, 'Module',  1, 0, 'C', true);
$pdf->Cell($col_devoir,  8, 'Devoir',  1, 0, 'C', true);
$pdf->Cell($col_examen,  8, 'Examen',  1, 0, 'C', true);
$pdf->Cell($col_moyenne, 8, 'Moyenne', 1, 1, 'C', true);

// Lignes du tableau : une ligne par module
$pdf->SetFont('Arial', '', 10);

foreach ($notes_par_module as $module) {

    // On cherche la note de Devoir et la note d'Examen dans le tableau de notes
    $note_devoir = '-';
    $note_examen = '-';

    foreach ($module['notes'] as $n) {
        if ($n['type'] == 'Devoir') $note_devoir = number_format($n['note'],2) . '/20';
        if ($n['type'] == 'Examen') $note_examen = number_format($n['note'],2) . '/20';
    }

    $moyenne_module = $module['moyenne'];

    // On affiche la ligne
    $pdf->Cell($col_module,  7, ($module['nom_module']), 1, 0, 'L');
    $pdf->Cell($col_devoir,  7, $note_devoir, 1, 0, 'C');
    $pdf->Cell($col_examen,  7, $note_examen, 1, 0, 'C');
    $pdf->Cell($col_moyenne, 7, number_format($moyenne_module, 2). '/20', 1, 1, 'C');
}

//  LIGNE MOYENNE GENERALE 
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(220, 220, 220);  // gris un peu plus foncé
$col_label = $col_module + $col_devoir + $col_examen;

$pdf->Cell($col_label,   8, 'MOYENNE GENERALE', 1, 0, 'R', true);
$pdf->Cell($col_moyenne, 8, number_format($moyenne_generale, 2) . '/20', 1, 1, 'C', true);
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell($largeur, 8, 'Decision : ' . ($statut), 0, 1, 'C');

$pdf->Output('I', 'bulletin_' . $etudiant['matricule'] . '.pdf');