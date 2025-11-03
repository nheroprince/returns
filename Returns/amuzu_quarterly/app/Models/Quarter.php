<?php
/**
 * Quarter Model
 */

class Quarter extends Model {
    protected $table = 'quarters';
    
    /**
     * Get or create quarter for company
     */
    public function getOrCreate($companyId, $quarter, $year) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE company_id = ? AND quarter = ? AND year = ?");
        $stmt->execute([$companyId, $quarter, $year]);
        $quarterRecord = $stmt->fetch();
        
        if (!$quarterRecord) {
            $id = $this->create([
                'company_id' => $companyId,
                'quarter' => $quarter,
                'year' => $year,
                'status' => 'draft'
            ]);
            return $this->find($id);
        }
        
        return $quarterRecord;
    }
    
    /**
     * Submit quarter
     */
    public function submit($quarterId, $userId) {
        return $this->update($quarterId, [
            'status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
            'submitted_by' => $userId
        ]);
    }
    
    /**
     * Get quarters with company info
     */
    public function getWithCompany($filters = []) {
        $sql = "SELECT q.*, c.name as company_name, c.licence_no 
                FROM {$this->table} q 
                JOIN companies c ON q.company_id = c.id 
                WHERE 1=1";
        $params = [];
        
        if (isset($filters['company_id'])) {
            $sql .= " AND q.company_id = ?";
            $params[] = $filters['company_id'];
        }
        
        if (isset($filters['year'])) {
            $sql .= " AND q.year = ?";
            $params[] = $filters['year'];
        }
        
        if (isset($filters['quarter'])) {
            $sql .= " AND q.quarter = ?";
            $params[] = $filters['quarter'];
        }
        
        if (isset($filters['status'])) {
            $sql .= " AND q.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY q.year DESC, q.quarter DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}

