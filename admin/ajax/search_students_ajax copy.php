<?php
include('../includes/config.php');

// GET parameters receive karein
$search = isset($_GET['query']) ? mysqli_real_escape_string($con, trim($_GET['query'])) : '';
$session_id = isset($_GET['session_id']) ? mysqli_real_escape_string($con, trim($_GET['session_id'])) : '';
$department_id = isset($_GET['department_id']) ? mysqli_real_escape_string($con, trim($_GET['department_id'])) : '';

// Pagination variables
$limit = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) { $page = 1; }
$offset = ($page - 1) * $limit;

// JSON response tayyar karein
$response = [
    'table_html' => '',
    'pagination_html' => ''
];

// CONDITION 1: Agar sab kuch empty hai
if (empty($search) && empty($session_id) && empty($department_id)) {
    ob_start();
    ?>
    <tr>
        <td colspan='6' class='p-0'>
            <div class='d-flex align-items-center justify-content-center text-center' style='min-height: 220px;'>
                <div class='px-3'>
                    <i class='bi bi-search text-muted opacity-50 mb-3' style='font-size: 2.5rem;'></i>
                    <h6 class='text-muted fw-bold mb-1'>Search to View Data</h6>
                    <p class='text-muted small mb-0'>Please search or apply filters to see student records.</p>
                </div>
            </div>
        </td>
    </tr>
    <?php
    $response['table_html'] = ob_get_clean();
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// CONDITION 2: Dynamic Query Banayein
$where_clauses = [];

if (!empty($search)) {
    $where_clauses[] = "(`name` LIKE '%$search%' OR `reg_no` LIKE '%$search%')";
}
if (!empty($session_id)) {
    $where_clauses[] = "`session_id` = '$session_id'";
}
if (!empty($department_id)) {
    $where_clauses[] = "`department_id` = '$department_id'"; 
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

// -- PAGING CALCULATION --
$countQuery = mysqli_query($con, "SELECT COUNT(id) AS total FROM `users` $where_sql");
$countRow = mysqli_fetch_assoc($countQuery);
$total_records = $countRow['total'];
$total_pages = ceil($total_records / $limit);

// Final Database Query
$sql = "SELECT * FROM `users` $where_sql ORDER BY reg_no ASC LIMIT $offset, $limit";
$result = mysqli_query($con, $sql);


// -- GENERATE TABLE HTML --
ob_start(); // Output buffering start
if (mysqli_num_rows($result) > 0) {
    $i = $offset + 1;
    while ($usersRow = mysqli_fetch_assoc($result)) {
        $id = $usersRow['session_id'];
        $session = mysqli_query($con, "SELECT * FROM `academic_session` WHERE `id`='$id'");
        $sessionRow = mysqli_fetch_assoc($session);
        ?>
        <tr>
            <td data-label="Qty -" class="qty-cell"><span class="qty-badge"><?= $i++; ?></span></td>
            <td data-label="Reg No -"><?= htmlspecialchars($usersRow['reg_no']); ?></td>
            <td data-label="Name -"><strong><?= htmlspecialchars($usersRow['name']); ?></strong></td>
            <td data-label="Session/Sem -"><?= htmlspecialchars($sessionRow['session'] ?? 'N/A'); ?> - <?= htmlspecialchars($sessionRow['semester'] ?? 'N/A'); ?></td>
            <td data-label="Status -" class="status-cell">
                <?php if ($usersRow['status'] == 1): ?>
                    <span class='badge bg-success status-badge'>Active</span>
                <?php else: ?>
                    <span class='badge bg-danger status-badge'>Inactive</span>
                <?php endif; ?>
            </td>
            <td data-label="Action -">
                <button class="btn btn-sm btn-outline-primary toggle-status me-1" data-id="<?= $usersRow['id']; ?>" data-status="<?= $usersRow['status']; ?>"><i class="bi <?= ($usersRow['status'] == 1) ? 'bi-toggle-on text-success' : 'bi-toggle-off text-danger'; ?>"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1 view-student" data-bs-toggle="modal" data-bs-target="#viewStudentModal" data-id="<?= $usersRow['id']; ?>"><i class="bi bi-eye"></i></button>
                <a href="edit_students.php?user_id=<?= $usersRow['id']; ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                <a href="delete.php?user_id=<?= $usersRow['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                <?php if (empty($usersRow['qr_code'])): ?>
                    <a href="generate_qr.php?user_id=<?= $usersRow['id']; ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-qr-code"></i></a>
                <?php else: ?>
                    <a href="download_qr.php?user_id=<?= $usersRow['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                <?php endif; ?>
            </td>
        </tr>
        <?php
    }
} else {
    ?>
    <tr>
        <td colspan='6' class='p-0'>
            <div class='d-flex align-items-center justify-content-center text-center' style='min-height: 220px;'>
                <div class='px-3'>
                    <i class='bi bi-people text-secondary opacity-50 mb-3' style='font-size: 2.5rem;'></i>
                    <h6 class='text-muted fw-bold mb-1'>No Students Found</h6>
                    <p class='text-muted small mb-0'>No records match your search or selected filters.</p>
                </div>
            </div>
        </td>
    </tr>
    <?php
}
$response['table_html'] = ob_get_clean(); // HTML ko array me save kiya


// -- GENERATE PAGINATION HTML --
ob_start();
if ($total_pages > 1) {
    ?>
    <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center mb-0">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                <a class="page-link ajax-page-link" href="#" data-page="<?= $page - 1; ?>">Previous</a>
            </li>
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <li class="page-item <?= ($page == $p) ? 'active' : ''; ?>">
                    <a class="page-link ajax-page-link" href="#" data-page="<?= $p; ?>"><?= $p; ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
                <a class="page-link ajax-page-link" href="#" data-page="<?= $page + 1; ?>">Next</a>
            </li>
        </ul>
    </nav>
    <?php
}
$response['pagination_html'] = ob_get_clean();

// Print final JSON
header('Content-Type: application/json');
echo json_encode($response);
?>