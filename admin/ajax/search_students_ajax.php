<?php
include('../includes/config.php');

if (isset($_GET['query'])) {
    $search = mysqli_real_escape_string($con, trim($_GET['query']));
    
    if (empty($search)) {
        $sql = "SELECT * FROM `users` LIMIT 0";
    } else {
        $sql = "SELECT * FROM `users` WHERE `name` LIKE '%$search%' OR `reg_no` LIKE '%$search%' LIMIT 50";
    }

    $result = mysqli_query($con, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $i = 1;
        while ($usersRow = mysqli_fetch_assoc($result)) {
            // Session details fetch karein
            $id = $usersRow['session_id'];
            $session = mysqli_query($con, "SELECT * FROM `academic_session` WHERE `id`='$id'");
            $sessionRow = mysqli_fetch_assoc($session);
            
            // HTML Structure (Same as your main page)
            ?>
            <tr>
                <td data-label="Qty -" class="qty-cell"><span class="qty-badge"><?= $i++; ?></span></td>
                <td data-label="Reg No -"><?= $usersRow['reg_no']; ?></td>
                <td data-label="Name -"><strong><?= $usersRow['name']; ?></strong></td>
                <td data-label="Session/Sem -"><?= $sessionRow['session'] ?? 'N/A'; ?> - <?= $sessionRow['semester'] ?? 'N/A'; ?></td>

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
        echo "<tr><td colspan='6' class='text-center text-danger'>No students found matching '{$search}'</td></tr>";
    }
}
?>