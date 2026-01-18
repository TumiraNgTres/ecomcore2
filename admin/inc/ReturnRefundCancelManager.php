<?php
/**
 * ReturnRefundCancelManager - OOP Module for Admin Panel
 * 
 * This class manages the return, refund, cancellation, and failed delivery requests
 * from an administrative perspective. It provides methods for viewing, filtering,
 * updating, and analyzing request data across all sellers.
 * 
 * @package     EComCore2
 * @subpackage  Admin
 * @author      System Generated
 * @version     1.0.0
 */

class ReturnRefundCancelManager
{
    /**
     * @var PDO Database connection instance
     */
    private $pdo;

    /**
     * @var array Valid request types
     */
    private const REQUEST_TYPES = [
        'Return/Refund',
        'Cancellation',
        'Failed Delivery'
    ];

    /**
     * @var array Valid request statuses
     */
    private const REQUEST_STATUSES = [
        'Under Review',
        'Returning',
        'Refunded',
        'Disputed',
        'Rejected/Cancelled'
    ];

    /**
     * @var array Valid solution options
     */
    private const SOLUTIONS = [
        'Refund',
        'Replace',
        'Repair',
        'Store Credit',
        'Partial Refund',
        'Order Cancellation'
    ];

    /**
     * Constructor - Initialize the manager with database connection
     * 
     * @param PDO $pdo The database connection instance
     * @throws InvalidArgumentException If PDO connection is invalid
     */
    public function __construct(PDO $pdo)
    {
        if (!$pdo instanceof PDO) {
            throw new InvalidArgumentException('Valid PDO connection required');
        }
        $this->pdo = $pdo;
    }

    /**
     * Get all requests with optional filtering
     * 
     * Retrieves return/refund/cancel requests with associated payment, order,
     * product, and seller information. Supports filtering by type, status,
     * priority, and search query.
     * 
     * @param array $filters Associative array of filters:
     *                       - 'type': Request type filter (default: 'All')
     *                       - 'status': Request status filter (default: 'All')
     *                       - 'priority': Priority filter ('Due in 1 day', 'Due in 2 days')
     *                       - 'search': Search query for request ID, payment ID, etc.
     *                       - 'seller_id': Filter by specific seller
     *                       - 'limit': Maximum records to return
     *                       - 'offset': Offset for pagination
     * @return array Array of request records with all associated data
     */
    public function getRequests(array $filters = []): array
    {
        $type = $filters['type'] ?? 'All';
        $status = $filters['status'] ?? 'All';
        $priority = $filters['priority'] ?? 'All';
        $search = $filters['search'] ?? '';
        $sellerId = $filters['seller_id'] ?? null;
        $limit = $filters['limit'] ?? null;
        $offset = $filters['offset'] ?? 0;

        $query = $this->buildSelectQuery($type, $status, $priority, $search, $sellerId);
        $params = $this->buildSelectParams($type, $status, $search, $sellerId);

        if ($limit !== null) {
            $query .= " LIMIT " . intval($offset) . ", " . intval($limit);
        }

        $statement = $this->pdo->prepare($query);
        $statement->execute($params);
        
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get a single request by ID
     * 
     * @param int $requestId The request ID to retrieve
     * @return array|null The request data or null if not found
     */
    public function getRequestById(int $requestId): ?array
    {
        $query = "SELECT rrc.*, 
                  tp.paid_amount, tp.payment_date, tp.customer_name, tp.customer_email,
                  tp.payment_status, tp.shipping_status, tp.delivery_status,
                  tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price,
                  tpr.p_featured_photo, tpr.p_name as product_display_name,
                  ts.seller_name, ts.seller_email, ts.seller_phone,
                  tc.cust_name as customer_display_name, tc.cust_phone
                  FROM tbl_return_refund_cancel rrc
                  LEFT JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
                  LEFT JOIN tbl_order tor ON rrc.payment_id = tor.payment_id AND rrc.product_id = tor.product_id
                  LEFT JOIN tbl_product tpr ON rrc.product_id = tpr.p_id
                  LEFT JOIN tbl_seller ts ON rrc.seller_id = ts.seller_id
                  LEFT JOIN tbl_customer tc ON rrc.customer_id = tc.cust_id
                  WHERE rrc.request_id = ?";
        
        $statement = $this->pdo->prepare($query);
        $statement->execute([$requestId]);
        
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    /**
     * Get request counts grouped by type and status
     * 
     * Provides summary counts for dashboard display.
     * 
     * @return array Associative array with counts by type and status
     */
    public function getRequestCounts(): array
    {
        $counts = [
            'total' => 0,
            'by_type' => [],
            'by_status' => [],
            'pending_review' => 0,
            'urgent' => 0
        ];

        // Total count
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM tbl_return_refund_cancel");
        $counts['total'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // By type
        foreach (self::REQUEST_TYPES as $type) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE request_type = ?");
            $stmt->execute([$type]);
            $counts['by_type'][$type] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
        }

        // By status
        foreach (self::REQUEST_STATUSES as $status) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM tbl_return_refund_cancel WHERE request_status = ?");
            $stmt->execute([$status]);
            $counts['by_status'][$status] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
        }

        // Pending review (Under Review status)
        $counts['pending_review'] = $counts['by_status']['Under Review'] ?? 0;

        // Urgent (due within 2 days)
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM tbl_return_refund_cancel 
                                   WHERE priority_due_date IS NOT NULL 
                                   AND priority_due_date <= DATE_ADD(NOW(), INTERVAL 2 DAY) 
                                   AND priority_due_date >= NOW()
                                   AND request_status NOT IN ('Refunded', 'Rejected/Cancelled')");
        $counts['urgent'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

        return $counts;
    }

    /**
     * Update request status
     * 
     * Updates the status of a request and optionally adds notes.
     * 
     * @param int $requestId The request ID to update
     * @param string $newStatus The new status value
     * @param string|null $notes Optional admin notes
     * @return bool True if update was successful
     * @throws InvalidArgumentException If status is invalid
     */
    public function updateStatus(int $requestId, string $newStatus, ?string $notes = null): bool
    {
        if (!in_array($newStatus, self::REQUEST_STATUSES)) {
            throw new InvalidArgumentException("Invalid status: $newStatus");
        }

        $query = "UPDATE tbl_return_refund_cancel SET request_status = ?";
        $params = [$newStatus];

        if ($notes !== null) {
            $query .= ", notes = CONCAT(IFNULL(notes, ''), ?)";
            $params[] = "\n[Admin " . date('Y-m-d H:i') . "]: " . $notes;
        }

        $query .= " WHERE request_id = ?";
        $params[] = $requestId;

        $statement = $this->pdo->prepare($query);
        return $statement->execute($params);
    }

    /**
     * Update request with full details
     * 
     * @param int $requestId The request ID to update
     * @param array $data Associative array of fields to update
     * @return bool True if update was successful
     */
    public function updateRequest(int $requestId, array $data): bool
    {
        $allowedFields = [
            'request_status', 'request_solution', 'priority_due_date',
            'forward_logistic', 'return_logistic', 'return_tracking_number',
            'evidence', 'notes'
        ];

        $updateFields = [];
        $params = [];

        foreach ($data as $field => $value) {
            if (in_array($field, $allowedFields)) {
                $updateFields[] = "$field = ?";
                $params[] = $value;
            }
        }

        if (empty($updateFields)) {
            return false;
        }

        $params[] = $requestId;
        $query = "UPDATE tbl_return_refund_cancel SET " . implode(', ', $updateFields) . " WHERE request_id = ?";

        $statement = $this->pdo->prepare($query);
        return $statement->execute($params);
    }

    /**
     * Delete a request
     * 
     * Removes a request and its associated evidence files.
     * 
     * @param int $requestId The request ID to delete
     * @param string|null $uploadDir Directory for evidence files (for cleanup)
     * @return bool True if deletion was successful
     */
    public function deleteRequest(int $requestId, ?string $uploadDir = null): bool
    {
        // Get evidence files before deletion for cleanup
        if ($uploadDir) {
            $request = $this->getRequestById($requestId);
            if ($request && $request['evidence']) {
                $this->cleanupEvidenceFiles($request['evidence'], $uploadDir);
            }
        }

        $statement = $this->pdo->prepare("DELETE FROM tbl_return_refund_cancel WHERE request_id = ?");
        return $statement->execute([$requestId]);
    }

    /**
     * Get available request types
     * 
     * @return array List of valid request types
     */
    public function getRequestTypes(): array
    {
        return self::REQUEST_TYPES;
    }

    /**
     * Get available request statuses
     * 
     * @return array List of valid request statuses
     */
    public function getRequestStatuses(): array
    {
        return self::REQUEST_STATUSES;
    }

    /**
     * Get available solutions
     * 
     * @return array List of valid solution options
     */
    public function getSolutions(): array
    {
        return self::SOLUTIONS;
    }

    /**
     * Parse evidence JSON to array
     * 
     * @param string|null $evidenceJson JSON string of evidence file paths
     * @return array Array of file paths
     */
    public function parseEvidence(?string $evidenceJson): array
    {
        if (empty($evidenceJson)) {
            return [];
        }

        $files = json_decode($evidenceJson, true);
        return is_array($files) ? $files : [];
    }

    /**
     * Get formatted status badge class
     * 
     * Returns Bootstrap CSS class for status badge display.
     * 
     * @param string $status The request status
     * @return string CSS class name
     */
    public function getStatusBadgeClass(string $status): string
    {
        $classes = [
            'Under Review' => 'warning',
            'Returning' => 'info',
            'Refunded' => 'success',
            'Disputed' => 'danger',
            'Rejected/Cancelled' => 'default'
        ];

        return $classes[$status] ?? 'default';
    }

    /**
     * Check if request is urgent (due within 2 days)
     * 
     * @param string|null $dueDate The priority due date
     * @return bool True if urgent
     */
    public function isUrgent(?string $dueDate): bool
    {
        if (empty($dueDate)) {
            return false;
        }

        $due = strtotime($dueDate);
        $now = time();
        $daysLeft = ($due - $now) / (60 * 60 * 24);

        return $daysLeft >= 0 && $daysLeft <= 2;
    }

    /**
     * Build the SELECT query for getting requests
     * 
     * @param string $type Request type filter
     * @param string $status Request status filter
     * @param string $priority Priority filter
     * @param string $search Search query
     * @param int|null $sellerId Optional seller filter
     * @return string SQL query string
     */
    private function buildSelectQuery(string $type, string $status, string $priority, string $search, ?int $sellerId): string
    {
        $query = "SELECT rrc.*, 
                  tp.paid_amount, tp.payment_date, tp.customer_name, tp.customer_email,
                  tor.product_name, tor.size, tor.color, tor.quantity, tor.unit_price,
                  tpr.p_featured_photo,
                  ts.seller_name
                  FROM tbl_return_refund_cancel rrc
                  LEFT JOIN tbl_payment tp ON rrc.payment_id = tp.payment_id
                  LEFT JOIN tbl_order tor ON rrc.payment_id = tor.payment_id AND rrc.product_id = tor.product_id
                  LEFT JOIN tbl_product tpr ON rrc.product_id = tpr.p_id
                  LEFT JOIN tbl_seller ts ON rrc.seller_id = ts.seller_id
                  WHERE 1=1";

        if ($type !== 'All') {
            $query .= " AND rrc.request_type = ?";
        }

        if ($status !== 'All') {
            $query .= " AND rrc.request_status = ?";
        }

        if ($sellerId !== null) {
            $query .= " AND rrc.seller_id = ?";
        }

        if ($priority === 'Due in 1 day') {
            $query .= " AND rrc.priority_due_date IS NOT NULL 
                       AND rrc.priority_due_date <= DATE_ADD(NOW(), INTERVAL 1 DAY) 
                       AND rrc.priority_due_date >= NOW()";
        } elseif ($priority === 'Due in 2 days') {
            $query .= " AND rrc.priority_due_date IS NOT NULL 
                       AND rrc.priority_due_date <= DATE_ADD(NOW(), INTERVAL 2 DAY) 
                       AND rrc.priority_due_date >= NOW()";
        }

        if (!empty($search)) {
            $query .= " AND (rrc.request_id LIKE ? OR rrc.payment_id LIKE ? 
                       OR rrc.return_tracking_number LIKE ? OR tp.customer_name LIKE ?
                       OR ts.seller_name LIKE ?)";
        }

        $query .= " ORDER BY rrc.created_at DESC";

        return $query;
    }

    /**
     * Build parameters array for the SELECT query
     * 
     * @param string $type Request type filter
     * @param string $status Request status filter
     * @param string $search Search query
     * @param int|null $sellerId Optional seller filter
     * @return array Parameters array
     */
    private function buildSelectParams(string $type, string $status, string $search, ?int $sellerId): array
    {
        $params = [];

        if ($type !== 'All') {
            $params[] = $type;
        }

        if ($status !== 'All') {
            $params[] = $status;
        }

        if ($sellerId !== null) {
            $params[] = $sellerId;
        }

        if (!empty($search)) {
            $searchParam = '%' . $search . '%';
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
        }

        return $params;
    }

    /**
     * Clean up evidence files when deleting a request
     * 
     * @param string $evidenceJson JSON string of file paths
     * @param string $uploadDir Base upload directory
     * @return void
     */
    private function cleanupEvidenceFiles(string $evidenceJson, string $uploadDir): void
    {
        $files = $this->parseEvidence($evidenceJson);
        
        foreach ($files as $file) {
            $filePath = rtrim($uploadDir, '/') . '/' . $file;
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }
    }
}
