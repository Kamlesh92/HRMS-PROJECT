<?php
include('config.php');
$res = mysqli_query($conn, "SELECT * FROM users WHERE role='employee'");
while($row = mysqli_fetch_assoc($res)) {
    $status = ($row['is_online'] == 1) ? '<span class="status-dot online"></span>Online' : '<span class="status-dot offline"></span>Offline';
    echo "<tr>
            <td>
                <div class='fw-bold'>{$row['username']}</div>
                <small class='text-muted'>{$row['email']}</small>
            </td>
            <td>{$row['department']}</td>
            <td>{$status}</td>
            <td>" . ($row['last_login'] ? date('h:i A', strtotime($row['last_login'])) : 'Never') . "</td>
          </tr>";
}
?>