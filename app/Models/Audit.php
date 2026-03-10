<?php
namespace Models;
use Core\Model;

class Audit extends Model {
    
    // Log an action
    public function log($action, $table_name, $record_id, $old_values = null, $new_values = null) {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
        
        $this->db->query('INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address) 
                          VALUES (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address)');
        
        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':action', $action);
        $this->db->bind(':table_name', $table_name);
        $this->db->bind(':record_id', $record_id);
        $this->db->bind(':old_values', $old_values ? json_encode($old_values) : null);
        $this->db->bind(':new_values', $new_values ? json_encode($new_values) : null);
        $this->db->bind(':ip_address', $ip_address);
        
        return $this->db->execute();
    }
    
    // Get latest logs
    public function getLatestLogs($limit = 50) {
        $this->db->query('SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, \PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
