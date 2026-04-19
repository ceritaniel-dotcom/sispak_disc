<div class="container-fluid px-4 mt-10">

<h2>Edit Rule Pakar</h2>

<form method="POST" action="index.php?url=hr/rule_update">

<input type="hidden" name="id" value="<?= $rule['id_rule'] ?>">

<input class="form-control mb-2" name="kode_posisi" value="<?= $rule['kode_posisi'] ?>" required>
<input class="form-control mb-2" name="nama_posisi" value="<?= $rule['nama_posisi'] ?>" required>

<input class="form-control mb-2" type="number" step="0.01" name="bobot_d" value="<?= $rule['bobot_d'] ?>" required>
<input class="form-control mb-2" type="number" step="0.01" name="bobot_i" value="<?= $rule['bobot_i'] ?>" required>
<input class="form-control mb-2" type="number" step="0.01" name="bobot_s" value="<?= $rule['bobot_s'] ?>" required>
<input class="form-control mb-2" type="number" step="0.01" name="bobot_c" value="<?= $rule['bobot_c'] ?>" required>

<textarea 
    class="form-control mb-3" 
    name="deskripsi" 
    rows="10"
><?= htmlspecialchars($rule['deskripsi']) ?></textarea>

<button class="btn btn-success">Update</button>

</form>

</div>
