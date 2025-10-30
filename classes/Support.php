<?php
/**
 * Support Class
 */

class Support {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create support ticket
     */
    public function createTicket($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO support_tickets (user_id, name, email, subject, message, status, priority)
                VALUES (?, ?, ?, ?, ?, 'open', ?)
            ");
            
            $stmt->execute([
                $data['user_id'] ?? null,
                $data['name'],
                $data['email'],
                $data['subject'],
                $data['message'],
                $data['priority'] ?? 'medium'
            ]);
            
            $ticketId = $this->db->lastInsertId();
            
            logActivity('ticket_created', 'ticket', $ticketId);
            
            // Send notification email to admin
            $adminEmail = getSetting('site_email', 'admin@digitalpro.com');
            $subject = "New Support Ticket: {$data['subject']}";
            $body = "
                <h2>New Support Ticket</h2>
                <p><strong>From:</strong> {$data['name']} ({$data['email']})</p>
                <p><strong>Subject:</strong> {$data['subject']}</p>
                <p><strong>Message:</strong></p>
                <p>{$data['message']}</p>
            ";
            sendEmail($adminEmail, $subject, $body);
            
            return ['success' => true, 'message' => 'Ticket submitted successfully', 'ticket_id' => $ticketId];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to submit ticket'];
        }
    }
    
    /**
     * Get ticket by ID
     */
    public function getTicketById($id, $userId = null) {
        $sql = "SELECT * FROM support_tickets WHERE id = ?";
        $params = [$id];
        
        if ($userId) {
            $sql .= " AND user_id = ?";
            $params[] = $userId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $ticket = $stmt->fetch();
        
        if ($ticket) {
            // Get replies
            $stmt = $this->db->prepare("
                SELECT r.*, u.name as user_name
                FROM ticket_replies r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.ticket_id = ?
                ORDER BY r.created_at ASC
            ");
            $stmt->execute([$id]);
            $ticket['replies'] = $stmt->fetchAll();
        }
        
        return $ticket;
    }
    
    /**
     * Get user tickets
     */
    public function getUserTickets($userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM support_tickets
            WHERE user_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all tickets (admin)
     */
    public function getAllTickets($page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        $where = $status ? "WHERE st.status = ?" : "";
        
        // Get total count
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM support_tickets st $where");
        if ($status) {
            $stmt->execute([$status]);
        } else {
            $stmt->execute();
        }
        $total = $stmt->fetchColumn();
        
        // Get tickets with user info
        $sql = "
            SELECT st.*, u.name as user_name, u.email as user_email
            FROM support_tickets st
            LEFT JOIN users u ON st.user_id = u.id
            $where
            ORDER BY st.created_at DESC
            LIMIT ? OFFSET ?
        ";
        $stmt = $this->db->prepare($sql);
        
        if ($status) {
            $stmt->execute([$status, $limit, $offset]);
        } else {
            $stmt->execute([$limit, $offset]);
        }
        
        $tickets = $stmt->fetchAll();
        
        // Override with ticket's name/email if user not found
        foreach ($tickets as &$ticket) {
            if (!$ticket['user_name']) {
                $ticket['user_name'] = $ticket['name'];
            }
            if (!$ticket['user_email']) {
                $ticket['user_email'] = $ticket['email'];
            }
        }
        
        return [
            'tickets' => $tickets,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ];
    }
    
    /**
     * Add reply to ticket
     */
    public function addReply($ticketId, $message, $userId, $isAdmin = false) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO ticket_replies (ticket_id, user_id, message, is_admin)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$ticketId, $userId, $message, $isAdmin]);
            
            // Update ticket status
            if ($isAdmin) {
                $stmt = $this->db->prepare("UPDATE support_tickets SET status = 'in_progress' WHERE id = ?");
                $stmt->execute([$ticketId]);
            }
            
            logActivity('ticket_reply_added', 'ticket', $ticketId);
            
            return ['success' => true, 'message' => 'Reply added successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add reply'];
        }
    }
    
    /**
     * Update ticket status (admin)
     */
    public function updateTicketStatus($ticketId, $status) {
        $stmt = $this->db->prepare("UPDATE support_tickets SET status = ? WHERE id = ?");
        $stmt->execute([$status, $ticketId]);
        
        logActivity('ticket_status_updated', 'ticket', $ticketId);
        
        return ['success' => true, 'message' => 'Ticket status updated'];
    }
    
    /**
     * Get all FAQs
     */
    public function getAllFAQs($activeOnly = true) {
        $where = $activeOnly ? "WHERE status = 'active'" : "";
        
        $stmt = $this->db->prepare("
            SELECT * FROM faqs
            $where
            ORDER BY display_order ASC, id ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Create FAQ (admin)
     */
    public function createFAQ($question, $answer, $category = '', $order = 0) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO faqs (question, answer, category, display_order)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$question, $answer, $category, $order]);
            
            logActivity('faq_created', 'faq', $this->db->lastInsertId());
            
            return ['success' => true, 'message' => 'FAQ created successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to create FAQ'];
        }
    }
    
    /**
     * Update FAQ (admin)
     */
    public function updateFAQ($id, $question, $answer, $category = '', $order = 0, $status = 'active') {
        try {
            $stmt = $this->db->prepare("
                UPDATE faqs SET question = ?, answer = ?, category = ?, display_order = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$question, $answer, $category, $order, $status, $id]);
            
            logActivity('faq_updated', 'faq', $id);
            
            return ['success' => true, 'message' => 'FAQ updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update FAQ'];
        }
    }
    
    /**
     * Delete FAQ (admin)
     */
    public function deleteFAQ($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM faqs WHERE id = ?");
            $stmt->execute([$id]);
            
            logActivity('faq_deleted', 'faq', $id);
            
            return ['success' => true, 'message' => 'FAQ deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete FAQ'];
        }
    }
}

