<?php
/**
 * @var User $users
 */

use App\Models\User;

?>

<table class="table">
    <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Name</th>
        <th scope="col">Email</th>
        <th scope="col">Role</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($users as $user) {
        echo "<tr>";
        echo "<th scope='row'>" . $user['id'] . "</th>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
    }
    ?>
    </tbody>
</table>