<?php
// classification/classify.php
// Handles saving feedback + classification to DB

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/gemini.php';

/**
 * Submit feedback: saves to DB and runs AI classification.
 * Returns ['success' => bool, 'category' => string, 'feedback_id' => int]
 */
function submitFeedback(int $studentId, string $content, bool $isAnonymous = false): array {
    global $conn;

    // 1. Sanitize
    $content     = trim($content);
    $isAnonymous = $isAnonymous ? 1 : 0;

    if (strlen($content) < 10) {
        return ['success' => false, 'error' => 'Feedback is too short (min 10 characters).'];
    }

    // 2. Insert feedback
    $stmt = $conn->prepare(
        "INSERT INTO feedback (student_id, content, is_anonymous) VALUES (?, ?, ?)"
    );
    $stmt->bind_param('isi', $studentId, $content, $isAnonymous);
    if (!$stmt->execute()) {
        return ['success' => false, 'error' => 'Failed to save feedback.'];
    }
    $feedbackId = $stmt->insert_id;
    $stmt->close();

    // 3. Classify via Gemini AI
    $category = classifyFeedbackWithGemini($content);

    // 4. Save classification
    $stmt2 = $conn->prepare(
        "INSERT INTO classification (feedback_id, category, classified_by) VALUES (?, ?, 'ai')"
    );
    $stmt2->bind_param('is', $feedbackId, $category);
    $stmt2->execute();
    $stmt2->close();

    return [
        'success'     => true,
        'category'    => $category,
        'feedback_id' => $feedbackId,
    ];
}

/**
 * Fetch paginated feedback with classification joined.
 * $filters: ['category' => ..., 'status' => ..., 'search' => ...]
 */
function getFeedbackList(array $filters = [], int $limit = 20, int $offset = 0): array {
    global $conn;

    $where  = ['1=1'];
    $params = [];
    $types  = '';

    if (!empty($filters['category'])) {
        $where[]  = 'c.category = ?';
        $params[] = $filters['category'];
        $types   .= 's';
    }
    if (!empty($filters['status'])) {
        $where[]  = 'f.status = ?';
        $params[] = $filters['status'];
        $types   .= 's';
    }
    if (!empty($filters['search'])) {
        $where[]  = 'f.content LIKE ?';
        $params[] = '%' . $filters['search'] . '%';
        $types   .= 's';
    }

    $sql = "SELECT f.*, c.category, u.name AS student_name
            FROM feedback f
            LEFT JOIN classification c ON c.feedback_id = f.id
            LEFT JOIN users u ON u.id = f.student_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY f.created_at DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $conn->prepare($sql);
    if ($types) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows   = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

/**
 * Get category counts for dashboard stats
 */
function getFeedbackStats(): array {
    global $conn;
    $sql = "SELECT c.category, COUNT(*) as total
            FROM classification c
            GROUP BY c.category";
    $result = $conn->query($sql);
    $stats  = ['complaint' => 0, 'suggestion' => 0, 'compliment' => 0, 'total' => 0];
    while ($row = $result->fetch_assoc()) {
        $stats[$row['category']] = (int)$row['total'];
        $stats['total']         += (int)$row['total'];
    }
    return $stats;
}
?>
