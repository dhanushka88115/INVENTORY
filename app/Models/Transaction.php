<?php
namespace Models;
use Core\Model;

class Transaction extends Model {
    
    // Create new transaction
    public function createTransaction($data, $items) {
        try {
            $this->db->query("START TRANSACTION");
            $this->db->execute();

            // Insert transaction
            $this->db->query('INSERT INTO transactions (user_id, type, total_items, total_price, reference_no) 
                              VALUES (:user_id, :type, :total_items, :total_price, :reference_no)');
            $this->db->bind(':user_id', $data['user_id']);
            $this->db->bind(':type', $data['type']); // 'issue', 'receive', 'adjustment'
            $this->db->bind(':total_items', $data['total_items']);
            $this->db->bind(':total_price', $data['total_price']);
            $this->db->bind(':reference_no', $data['reference_no']);
            $this->db->execute();

            $transaction_id = $this->db->lastInsertId();

            // Insert items
            foreach($items as $item) {
                // Determine qty change
                $qty_change = $item['quantity'];
                if($data['type'] == 'issue') {
                    $qty_change = -$item['quantity']; // decrease stock
                } else if($data['type'] == 'receive') {
                    $qty_change = $item['quantity']; // increase stock
                }

                // Verify stock if issue
                if($data['type'] == 'issue') {
                    $this->db->query('SELECT quantity FROM items WHERE id = :id');
                    $this->db->bind(':id', $item['item_id']);
                    $currentStock = $this->db->single()->quantity;
                    if($currentStock < $item['quantity']) {
                        throw new \Exception("Insufficient stock for item ID: " . $item['item_id']);
                    }
                }

                $this->db->query('INSERT INTO transaction_items (transaction_id, item_id, quantity, price) 
                                  VALUES (:transaction_id, :item_id, :quantity, :price)');
                $this->db->bind(':transaction_id', $transaction_id);
                $this->db->bind(':item_id', $item['item_id']);
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':price', $item['price']);
                $this->db->execute();

                // Update Item quantity
                $this->db->query('UPDATE items SET quantity = quantity + :qty WHERE id = :id');
                $this->db->bind(':qty', $qty_change);
                $this->db->bind(':id', $item['item_id']);
                $this->db->execute();
            }

            $this->db->query("COMMIT");
            $this->db->execute();
            return $transaction_id;

        } catch (\Exception $e) {
            $this->db->query("ROLLBACK");
            $this->db->execute();
            return false;
        }
    }

    // Get recent transactions
    public function getRecentTransactions($limit = 10) {
        $this->db->query('SELECT t.*, u.username as user_name 
                          FROM transactions t 
                          JOIN users u ON t.user_id = u.id 
                          ORDER BY t.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, \PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    // Get transaction details
    public function getTransactionById($id) {
        $this->db->query('SELECT t.*, u.username as user_name 
                          FROM transactions t 
                          JOIN users u ON t.user_id = u.id 
                          WHERE t.id = :id');
        $this->db->bind(':id', $id);
        
        $transaction = $this->db->single();

        if($transaction) {
            $this->db->query('SELECT ti.*, i.name as item_name 
                              FROM transaction_items ti 
                              JOIN items i ON ti.item_id = i.id 
                              WHERE ti.transaction_id = :id');
            $this->db->bind(':id', $id);
            $transaction->items = $this->db->resultSet();
        }

        return $transaction;
    }

    // Stats
    public function getTotalIssuedItems() {
        $this->db->query('SELECT SUM(total_items) as count FROM transactions WHERE type = "issue"');
        $row = $this->db->single();
        return $row->count ?? 0;
    }
}
