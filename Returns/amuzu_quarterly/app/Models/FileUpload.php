<?php
/**
 * File Upload Model
 */

class FileUpload extends Model {
    protected $table = 'file_uploads';
    
    /**
     * Save file upload record
     */
    public function saveUpload($scheduleType, $scheduleId, $originalFilename, $storedFilename, $filePath, $fileSize, $mimeType) {
        return $this->create([
            'schedule_type' => $scheduleType,
            'schedule_id' => $scheduleId,
            'original_filename' => $originalFilename,
            'stored_filename' => $storedFilename,
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'uploaded_by' => Auth::userId()
        ]);
    }
    
    /**
     * Get uploads for a schedule
     */
    public function getBySchedule($scheduleType, $scheduleId) {
        return $this->findAll([
            'schedule_type' => $scheduleType,
            'schedule_id' => $scheduleId
        ], 'uploaded_at DESC');
    }
    
    /**
     * Delete file and record
     */
    public function deleteWithFile($id) {
        $upload = $this->find($id);
        if ($upload && file_exists($upload['file_path'])) {
            unlink($upload['file_path']);
        }
        return $this->delete($id);
    }
}

