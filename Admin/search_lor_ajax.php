<?php
require 'db.php';
$obj = new db();

$search = $_GET['q'] ?? '';

if (!empty($search)) {

    $data = $obj->search_lor_by_student($search);

    if (count($data) > 0) {

        echo "<table class='data-table'>
                <tr>
                    <th>LOR ID</th>
                    <th>Student ID</th>
                    <th>Status</th>
                </tr>";

        foreach ($data as $row) {
            echo "<tr>
                    <td>{$row['lor_id']}</td>
                    <td>{$row['stud_id']}</td>
                    <td>{$row['status']}</td>
                  </tr>";
        }

        echo "</table>";

    } else {
        echo "<p class='no-data'>No records found</p>";
    }
}
?>