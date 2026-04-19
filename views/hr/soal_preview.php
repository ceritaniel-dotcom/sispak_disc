<div class="container mt-4">

<h3 class="fw-bold mb-4">Preview Soal Sebelum di-Import</h3>

<form method="POST" action="index.php?url=hr/soal_import_save">

<table class="table table-bordered">

<tr>
<th>Nomor</th>
<th>D</th>
<th>I</th>
<th>S</th>
<th>C</th>
</tr>

<?php foreach($rows as $index => $r): ?>
<?php if($index == 0) continue; ?>

<tr>
<td><?= $r[0] ?></td>
<td><?= $r[1] ?></td>
<td><?= $r[2] ?></td>
<td><?= $r[3] ?></td>
<td><?= $r[4] ?></td>
</tr>

<?php endforeach ?>

</table>

<button class="btn btn-success">
Simpan ke Database
</button>

</form>

</div>