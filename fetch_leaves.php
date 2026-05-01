<?php
include('config.php');
$res = mysqli_query($conn, "SELECT leaves.*, users.username FROM leaves JOIN users ON leaves.user_id = users.id WHERE leaves.status = 'Pending'");

while($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
            <td>{$row['username']}</td>
            <td>{$row['reason']}</td>
            <td><span class='badge bg-warning'>Pending</span></td>
            <td>
                <a href='update_leave.php?id={$row['id']}&status=Approved' class='btn btn-sm btn-success'>Accept</a>
                <a href='update_leave.php?id={$row['id']}&status=Rejected' class='btn btn-sm btn-danger'>Reject</a>
            </td>
          </tr>";
}
?>