<?php
/**
 * Gestion de l'upload de fichiers
 */
class Uploader {
    
    private $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
    private $allowedDocumentTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    private $maxFileSize = 5 * 1024 * 1024; // 5MB
    
    public function uploadPhoto($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        // Vérification du type
        if (!in_array($file['type'], $this->allowedImageTypes)) {
            return null;
        }
        
        // Vérification de la taille
        if ($file['size'] > $this->maxFileSize) {
            return null;
        }
        
        // Générer un nom unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('photo_', true) . '.' . $extension;
        $destination = PHOTOS_PATH . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return '/public/assets/uploads/photos/' . $filename;
        }
        
        return null;
    }
    
    public function uploadDocuments($files) {
        $uploadedFiles = [];
        
        if (!is_array($files['name'])) {
            return $uploadedFiles;
        }
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                // Vérification du type
                if (!in_array($files['type'][$i], $this->allowedDocumentTypes)) {
                    continue;
                }
                
                // Vérification de la taille
                if ($files['size'][$i] > $this->maxFileSize) {
                    continue;
                }
                
                // Générer un nom unique
                $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $filename = uniqid('doc_', true) . '.' . $extension;
                $destination = DOCUMENTS_PATH . $filename;
                
                if (move_uploaded_file($files['tmp_name'][$i], $destination)) {
                    $uploadedFiles[] = [
                        'name' => $files['name'][$i],
                        'path' => '/public/assets/uploads/documents/' . $filename
                    ];
                }
            }
        }
        
        return $uploadedFiles;
    }
}
?>