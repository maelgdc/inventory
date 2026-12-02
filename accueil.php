<?php
$machines = getData();
?>

<div class="container">
    <h1>Inventory</h1>
    <table class="table table-striped table-hover table-bordered w-50">
        <thead>
            <th>Nom</th>
            <th>OS</th>
            <th>CPU</th>
        </thead>
        <tbody>
            <?php foreach ($machines as $machine) { ?>
                <tr>
                    <td><?= htmlspecialchars(trim($machine['nom'], "\"'"), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(trim($machine['os'], "\"'"), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(trim($machine['cpu'], "\"'"), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>