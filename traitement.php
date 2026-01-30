<?php
require 'config_db.php';

function isMinor($dob) {
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;
    return $age < 18;
}

// Modifier la première ligne de la fonction pour accepter $prefix
function uploadFile($fileInfo, $prefix = 'doc_', $uploadDir = 'uploads/') {
    
    if ($fileInfo['error'] !== UPLOAD_ERR_OK) return null;

    $allowedExts = ['jpg', 'jpeg', 'png', 'pdf'];
    $fileExt = strtolower(pathinfo($fileInfo['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedExts)) die("Erreur: Format non supporté.");
    if ($fileInfo['size'] > 5 * 1024 * 1024) die("Erreur: Fichier trop volumineux.");

    // UTILISATION DU PREFIXE ICI (ex: 'logo_' ou 'doc_')
    $newFileName = uniqid($prefix, true) . '.' . $fileExt;
    
    if (move_uploaded_file($fileInfo['tmp_name'], $uploadDir . $newFileName)) {
        return $newFileName;
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // --- NOUVEAU : VÉRIFICATION STRICTE DU NOMBRE DE JOUEURS ---
        $playerCount = isset($_POST['players']) ? count($_POST['players']) : 0;
        
        if ($playerCount !== 10) {
            throw new Exception("يجب تسجيل 10 لاعبين بالضبط. العدد الحالي: " . $playerCount);
        }
        
        $pdo->beginTransaction();

        // 1. Équipe (AVEC LOGO)
        $logoPath = null;
        // Vérifier si un logo a été envoyé
        if (!empty($_FILES['logo_equipe']['name'])) {
            $logoPath = uploadFile($_FILES['logo_equipe'], 'logo_');
        }
        // Insertion dans la base de données (avec la colonne chemin_logo)
        $stmt = $pdo->prepare("INSERT INTO equipes (nom_equipe, chemin_logo) VALUES (?, ?)");
        $stmt->execute([$_POST['nom_equipe'], $logoPath]);
        $equipeId = $pdo->lastInsertId();

        // 2. Responsable
        $respDob = $_POST['resp_dob'];
        $respIsMinor = isMinor($respDob);
        $stmt = $pdo->prepare("INSERT INTO responsables (equipe_id, nom, prenom, date_naissance, est_mineur) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$equipeId, $_POST['resp_nom'], $_POST['resp_prenom'], $respDob, $respIsMinor ? 1 : 0]);
        $respId = $pdo->lastInsertId();

        // Docs Responsable
        if (!empty($_FILES['resp_engagement']['name'])) {
            $path = uploadFile($_FILES['resp_engagement']);
            $pdo->prepare("INSERT INTO documents (type_entite, entite_id, type_doc, chemin_fichier) VALUES ('responsable', ?, 'engagement', ?)")->execute([$respId, $path]);
        }
        $fileKey = $respIsMinor ? 'resp_parental' : 'resp_cin';
        $docType = $respIsMinor ? 'parental' : 'cin';
        if (!empty($_FILES[$fileKey]['name'])) {
            $path = uploadFile($_FILES[$fileKey]);
            $pdo->prepare("INSERT INTO documents (type_entite, entite_id, type_doc, chemin_fichier) VALUES ('responsable', ?, ?, ?)")->execute([$respId, $docType, $path]);
        }

        // 3. Joueurs
        if (isset($_POST['players']) && is_array($_POST['players'])) {
            foreach ($_POST['players'] as $index => $playerData) {
                $pDob = $playerData['dob'];
                $pIsMinor = isMinor($pDob);
                $stmt = $pdo->prepare("INSERT INTO joueurs (equipe_id, nom, prenom, date_naissance, est_mineur) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$equipeId, $playerData['nom'], $playerData['prenom'], $pDob, $pIsMinor ? 1 : 0]);
                $playerId = $pdo->lastInsertId();

                $fileKey = $pIsMinor ? 'parental' : 'cin';
                if (!empty($_FILES['players_files']['name'][$index][$fileKey])) {
                    $fileArray = [
                        'name'     => $_FILES['players_files']['name'][$index][$fileKey],
                        'type'     => $_FILES['players_files']['type'][$index][$fileKey],
                        'tmp_name' => $_FILES['players_files']['tmp_name'][$index][$fileKey],
                        'error'    => $_FILES['players_files']['error'][$index][$fileKey],
                        'size'     => $_FILES['players_files']['size'][$index][$fileKey]
                    ];
                    $path = uploadFile($fileArray);
                    if ($path) {
                        $pdo->prepare("INSERT INTO documents (type_entite, entite_id, type_doc, chemin_fichier) VALUES ('joueur', ?, ?, ?)")
                            ->execute([$playerId, $fileKey, $path]);
                    }
                }
            }
        }

        $pdo->commit();
        
        // ============================================
        // 🚀 REDIRECTION VERS LA PAGE DE SUCCÈS
        // ============================================
        header("Location: confirmation.php?status=success");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        
        // ============================================
        // ❌ REDIRECTION VERS LA PAGE D'ERREUR
        // ============================================
        // On encode le message d'erreur pour le passer dans l'URL proprement
        $errorMsg = urlencode($e->getMessage());
        header("Location: confirmation.php?status=error&message=" . $errorMsg);
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>