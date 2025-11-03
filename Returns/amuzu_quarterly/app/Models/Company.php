<?php
/**
 * Company Model
 */

class Company extends Model {
    protected $table = 'companies';
    
    /**
     * Get all active companies
     */
    public function getAllActive() {
        return $this->findAll(['is_active' => 1], 'name ASC');
    }
    
    /**
     * Get company with its quarters
     */
    public function getWithQuarters($companyId) {
        $company = $this->find($companyId);
        if (!$company) {
            return null;
        }
        
        $stmt = $this->db->prepare("SELECT * FROM quarters WHERE company_id = ? ORDER BY year DESC, quarter DESC");
        $stmt->execute([$companyId]);
        $company['quarters'] = $stmt->fetchAll();
        
        return $company;
    }
}

