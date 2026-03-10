<?php
namespace Models;
use Core\Model;

class Item extends Model {
    
    // Get all items with category names
    public function getItems() {
        $this->db->query('SELECT i.*, c.name as category_name 
                          FROM items i 
                          JOIN categories c ON i.category_id = c.id 
                          ORDER BY i.created_at DESC');
        return $this->db->resultSet();
    }
    
    // Add Item
    public function addItem($data) {
        $this->db->query('INSERT INTO items (category_id, name, sku, barcode, quantity, min_stock_level, price, supplier)
                          VALUES (:category_id, :name, :sku, :barcode, :quantity, :min_stock_level, :price, :supplier)');
        // Bind values
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':barcode', !empty($data['barcode']) ? $data['barcode'] : null);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':min_stock_level', $data['min_stock_level']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':supplier', $data['supplier']);

        if($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }
    
    // Update Item
    public function updateItem($data) {
        $this->db->query('UPDATE items SET category_id = :category_id, name = :name, sku = :sku, barcode = :barcode, 
                          quantity = :quantity, min_stock_level = :min_stock_level, price = :price, supplier = :supplier 
                          WHERE id = :id');
        // Bind values
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':barcode', !empty($data['barcode']) ? $data['barcode'] : null);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':min_stock_level', $data['min_stock_level']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':supplier', $data['supplier']);

        return $this->db->execute();
    }
    
    // Delete Item
    public function deleteItem($id) {
        $this->db->query('DELETE FROM items WHERE id = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }

    // Get Item by ID
    public function getItemById($id) {
        $this->db->query('SELECT * FROM items WHERE id = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->single();
    }

    // Get Item by Barcode or SKU
    public function searchItemByCode($code) {
        $this->db->query('SELECT i.*, c.name as category_name 
                          FROM items i 
                          JOIN categories c ON i.category_id = c.id 
                          WHERE i.barcode = :code OR i.sku = :code');
        $this->db->bind(':code', $code);
        
        return $this->db->single();
    }

    // Advanced search
    public function search($term, $category_id = null) {
        $query = 'SELECT i.*, c.name as category_name FROM items i JOIN categories c ON i.category_id = c.id WHERE (i.name LIKE :term OR i.sku LIKE :term OR i.barcode LIKE :term)';
        
        if($category_id) {
            $query .= ' AND i.category_id = :category_id';
        }
        
        $this->db->query($query);
        $this->db->bind(':term', '%' . $term . '%');
        if($category_id) {
            $this->db->bind(':category_id', $category_id);
        }
        
        return $this->db->resultSet();
    }

    // Get Low Stock Items
    public function getLowStockItems() {
        $this->db->query('SELECT * FROM items WHERE quantity <= min_stock_level ORDER BY quantity ASC');
        return $this->db->resultSet();
    }

    // Total Items count
    public function getTotalCount() {
        $this->db->query('SELECT count(*) as count FROM items');
        $row = $this->db->single();
        return $row->count;
    }

    // Update Quantity
    public function updateQuantity($id, $qty_change) {
        $this->db->query('UPDATE items SET quantity = quantity + :qty WHERE id = :id');
        $this->db->bind(':qty', $qty_change);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
