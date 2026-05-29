<?php

require_once 'app/model/user.model.php';

/* ==================== AVIS ==================== */

/**
 * Récupère tous les avis en attente de validation (idAdmin IS NULL)
 *
 * @return array
 */
function getAvisEnAttente(): array {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "SELECT idAvis, idUser, note, titre, contenu 
                FROM tblAvis 
                WHERE idAdmin IS NULL 
                ORDER BY idAvis DESC";
        
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute()) {
            error_log("Erreur SQL dans getAvisEnAttente: " . json_encode($stmt->errorInfo()));
            return [];
        }

        return $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Erreur PDO dans getAvisEnAttente: " . $e->getMessage());
        return [];
    }
}

/**
 * Valide un avis (met à jour idAdmin)
 *
 * @param int $idAvis
 * @param int $idAdmin
 * @return bool
 */
function validateAvis(int $idAvis, int $idAdmin): bool {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "UPDATE tblAvis SET idAdmin = :idAdmin WHERE idAvis = :idAvis";
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute([':idAvis' => $idAvis, ':idAdmin' => $idAdmin])) {
            error_log("Erreur SQL dans validateAvis: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans validateAvis: " . $e->getMessage());
        return false;
    }
}

/**
 * Supprime un avis (admin uniquement, sans vérification de propriété)
 *
 * @param int $idAvis
 * @return bool
 */
function deleteAvisAdmin(int $idAvis): bool {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "DELETE FROM tblAvis WHERE idAvis = :idAvis";
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute([':idAvis' => $idAvis])) {
            error_log("Erreur SQL dans deleteAvisAdmin: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans deleteAvisAdmin: " . $e->getMessage());
        return false;
    }
}

/**
 * Crée un avis en tant qu'admin (insère directement avec idAdmin)
 *
 * @param int $idAdmin
 * @param int $note
 * @param string $titre
 * @param string $contenu
 * @return bool
 */
function createAvisAdmin(int $idAdmin, int $note, string $titre, string $contenu): bool {
    try {
        // Validations
        if ($note < 1 || $note > 5) {
            error_log("Note invalide: $note");
            return false;
        }
        
        if (empty(trim($titre)) || empty(trim($contenu))) {
            error_log("Titre ou contenu vide");
            return false;
        }

        $pdo = getDatabaseConnexion();
        
        $sql = "INSERT INTO tblAvis (idUser, idAdmin, note, titre, contenu) 
                VALUES (:idAdmin, :idAdmin, :note, :titre, :contenu)";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            ':idAdmin' => $idAdmin,
            ':note' => $note,
            ':titre' => trim($titre),
            ':contenu' => trim($contenu)
        ]);
        
        if (!$result) {
            error_log("Erreur SQL dans createAvisAdmin: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans createAvisAdmin: " . $e->getMessage());
        return false;
    }
}

/* ==================== TEMPLES ==================== */

/**
 * Crée un nouveau temple
 *
 * @param array $data
 * @return bool
 */
function createTemple(array $data): bool {
    try {
        // Validations
        if (empty($data['nom']) || empty($data['ville']) || empty($data['miniDescription']) || 
            empty($data['description']) || empty($data['paragraphe1']) || empty($data['dateCreation'])) {
            error_log("Champs obligatoires manquants pour temple");
            return false;
        }

        $pdo = getDatabaseConnexion();
        
        $sql = "INSERT INTO tblTemples (nom, ville, province, dateCreation, miniDescription, description, 
                                       paragraphe1, paragraphe2, paragraphe3, paragraphe4, photo, afficher) 
                VALUES (:nom, :ville, :province, :dateCreation, :miniDescription, :description, 
                        :paragraphe1, :paragraphe2, :paragraphe3, :paragraphe4, :photo, :afficher)";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            ':nom' => trim($data['nom']),
            ':ville' => trim($data['ville']),
            ':province' => !empty($data['province']) ? trim($data['province']) : null,
            ':dateCreation' => !empty($data['dateCreation']) ? (int)$data['dateCreation'] : null,
            ':miniDescription' => trim($data['miniDescription']),
            ':description' => trim($data['description']),
            ':paragraphe1' => trim($data['paragraphe1']),
            ':paragraphe2' => !empty($data['paragraphe2']) ? trim($data['paragraphe2']) : null,
            ':paragraphe3' => !empty($data['paragraphe3']) ? trim($data['paragraphe3']) : null,
            ':paragraphe4' => !empty($data['paragraphe4']) ? trim($data['paragraphe4']) : null,
            ':photo' => trim($data['photo']),
            ':afficher' => isset($data['afficher']) ? 1 : 0
        ]);
        
        if (!$result) {
            error_log("Erreur SQL dans createTemple: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans createTemple: " . $e->getMessage());
        return false;
    }
}

/**
 * Supprime un temple
 *
 * @param int $idTemple
 * @return bool
 */
function deleteTemple(int $idTemple): bool {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "DELETE FROM tblTemples WHERE idTemple = :idTemple";
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute([':idTemple' => $idTemple])) {
            error_log("Erreur SQL dans deleteTemple: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans deleteTemple: " . $e->getMessage());
        return false;
    }
}

/**
 * Met à jour un temple existant
 *
 * @param int $idTemple
 * @param array $data
 * @return bool
 */
function updateTemple(int $idTemple, array $data): bool {
    try {
        // Validations
        if (empty($data['nom']) || empty($data['ville']) || empty($data['miniDescription'] ?? null) || 
            empty($data['description'] ?? null) || empty($data['paragraphe1'] ?? null)) {
            error_log("Champs obligatoires manquants pour temple");
            return false;
        }

        $pdo = getDatabaseConnexion();
        
        $sql = "UPDATE tblTemples SET nom = :nom, ville = :ville, province = :province, dateCreation = :dateCreation, 
                miniDescription = :miniDescription, description = :description, 
                paragraphe1 = :paragraphe1, paragraphe2 = :paragraphe2, paragraphe3 = :paragraphe3, 
                paragraphe4 = :paragraphe4, photo = :photo, afficher = :afficher 
                WHERE idTemple = :idTemple";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            ':idTemple' => $idTemple,
            ':nom' => trim($data['nom'] ?? ''),
            ':ville' => trim($data['ville'] ?? ''),
            ':province' => !empty($data['province']) ? trim($data['province']) : null,
            ':dateCreation' => !empty($data['dateCreation']) ? (int)$data['dateCreation'] : null,
            ':miniDescription' => trim($data['miniDescription'] ?? ''),
            ':description' => trim($data['description'] ?? ''),
            ':paragraphe1' => trim($data['paragraphe1'] ?? ''),
            ':paragraphe2' => !empty($data['paragraphe2']) ? trim($data['paragraphe2']) : null,
            ':paragraphe3' => !empty($data['paragraphe3']) ? trim($data['paragraphe3']) : null,
            ':paragraphe4' => !empty($data['paragraphe4']) ? trim($data['paragraphe4']) : null,
            ':photo' => trim($data['photo'] ?? ''),
            ':afficher' => isset($data['afficher']) ? 1 : 0
        ]);
        
        if (!$result) {
            error_log("Erreur SQL dans updateTemple: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans updateTemple: " . $e->getMessage());
        return false;
    }
}

/* ==================== ACTUALITES ==================== */

/**
 * Crée une nouvelle actualité
 *
 * @param array $data
 * @return bool
 */
function createActualite(array $data): bool {
    try {
        // Validations
        if (empty($data['nom']) || empty($data['photo']) || empty($data['miniDescription']) || 
            empty($data['description']) || empty($data['paragraphe1'])) {
            error_log("Champs obligatoires manquants pour actualité");
            return false;
        }

        $pdo = getDatabaseConnexion();
        
        $sql = "INSERT INTO tblActualites (nom, dateParution, photo, miniDescription, description, 
                                          paragraphe1, paragraphe2, paragraphe3, lien, afficher) 
                VALUES (:nom, NOW(), :photo, :miniDescription, :description, 
                        :paragraphe1, :paragraphe2, :paragraphe3, :lien, :afficher)";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            ':nom' => trim($data['nom']),
            ':photo' => trim($data['photo']),
            ':miniDescription' => trim($data['miniDescription']),
            ':description' => trim($data['description']),
            ':paragraphe1' => trim($data['paragraphe1']),
            ':paragraphe2' => !empty($data['paragraphe2']) ? trim($data['paragraphe2']) : null,
            ':paragraphe3' => !empty($data['paragraphe3']) ? trim($data['paragraphe3']) : null,
            ':lien' => !empty($data['lien']) ? trim($data['lien']) : null,
            ':afficher' => isset($data['afficher']) ? 1 : 0
        ]);
        
        if (!$result) {
            error_log("Erreur SQL dans createActualite: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans createActualite: " . $e->getMessage());
        return false;
    }
}

/**
 * Supprime une actualité
 *
 * @param int $idActualite
 * @return bool
 */
function deleteActualite(int $idActualite): bool {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "DELETE FROM tblActualites WHERE idActu = :idActualite";
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute([':idActualite' => $idActualite])) {
            error_log("Erreur SQL dans deleteActualite: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans deleteActualite: " . $e->getMessage());
        return false;
    }
}

/**
 * Met à jour une actualité existante
 *
 * @param int $idActualite
 * @param array $data
 * @return bool
 */
function updateActualite(int $idActualite, array $data): bool {
    try {
        // Validations
        if (empty($data['nom']) || empty($data['photo'] ?? null) || empty($data['miniDescription'] ?? null) || 
            empty($data['description'] ?? null) || empty($data['paragraphe1'] ?? null)) {
            error_log("Champs obligatoires manquants pour actualité");
            return false;
        }

        $pdo = getDatabaseConnexion();
        
        $sql = "UPDATE tblActualites SET nom = :nom, photo = :photo, miniDescription = :miniDescription, 
                description = :description, paragraphe1 = :paragraphe1, paragraphe2 = :paragraphe2, 
                paragraphe3 = :paragraphe3, lien = :lien, afficher = :afficher 
                WHERE idActu = :idActualite";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            ':idActualite' => $idActualite,
            ':nom' => trim($data['nom'] ?? ''),
            ':photo' => trim($data['photo'] ?? ''),
            ':miniDescription' => trim($data['miniDescription'] ?? ''),
            ':description' => trim($data['description'] ?? ''),
            ':paragraphe1' => trim($data['paragraphe1'] ?? ''),
            ':paragraphe2' => !empty($data['paragraphe2']) ? trim($data['paragraphe2']) : null,
            ':paragraphe3' => !empty($data['paragraphe3']) ? trim($data['paragraphe3']) : null,
            ':lien' => !empty($data['lien']) ? trim($data['lien']) : null,
            ':afficher' => isset($data['afficher']) ? 1 : 0
        ]);
        
        if (!$result) {
            error_log("Erreur SQL dans updateActualite: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans updateActualite: " . $e->getMessage());
        return false;
    }
}

/* ==================== ADMIN FUNCTIONS ==================== */

/**
 * Récupère TOUS les temples (pour l'admin) - avec statut afficher
 *
 * @return array
 */
function getAllTempleAdmin(): array {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "SELECT idTemple, nom, ville, province, dateCreation, miniDescription, description, paragraphe1, paragraphe2, paragraphe3, paragraphe4, photo, afficher FROM tblTemples ORDER BY idTemple ASC";
        
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute()) {
            error_log("Erreur SQL dans getAllTempleAdmin: " . json_encode($stmt->errorInfo()));
            return [];
        }

        return $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Erreur PDO dans getAllTempleAdmin: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupère TOUTES les actualités (pour l'admin) - avec statut afficher
 *
 * @return array
 */
function getAllActualitesAdmin(): array {
    try {
        $pdo = getDatabaseConnexion();
        
        $sql = "SELECT idActu, nom, dateParution, photo, miniDescription, description, paragraphe1, paragraphe2, paragraphe3, lien, afficher FROM tblActualites ORDER BY dateParution DESC";
        
        $stmt = $pdo->prepare($sql);
        
        if (!$stmt->execute()) {
            error_log("Erreur SQL dans getAllActualitesAdmin: " . json_encode($stmt->errorInfo()));
            return [];
        }

        return $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Erreur PDO dans getAllActualitesAdmin: " . $e->getMessage());
        return [];
    }
}
