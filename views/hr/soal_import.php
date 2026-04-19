<div class="container mt-4">

<style>

.upload-area{
border:2px dashed #0d6efd;
padding:40px;
text-align:center;
border-radius:10px;
cursor:pointer;
transition:0.3s;
}

.upload-area:hover{
background:#f8fbff;
}

.upload-area.dragover{
background:#e8f1ff;
}

#fileElem{
display:none;
}

</style>

<h3 class="fw-bold mb-4">Import Soal DISC dari Excel</h3>

<div class="card shadow">
<div class="card-body">

<form method="POST"
      action="index.php?url=hr/soal_import_process"
      enctype="multipart/form-data">

<div class="upload-area" id="drop-area">

<p class="mb-2 fw-semibold">
Drag & Drop Excel File Here
</p>

<p class="text-muted small">
or click to select file
</p>

<input type="file"
       id="fileElem"
       name="file_excel"
       accept=".xlsx,.xls"
       required>

<p id="file-name" class="mt-2 text-success"></p>

</div>

<button type="submit" class="btn btn-success mt-3">
Import Soal
</button>

<a href="index.php?url=hr/soal_index" class="btn btn-secondary mt-3">
Kembali
</a>

</form>

</div>
</div>

</div>

<script>

let dropArea = document.getElementById('drop-area');
let fileInput = document.getElementById('fileElem');
let fileName = document.getElementById('file-name');

/* klik area */
dropArea.addEventListener('click', ()=>{
fileInput.click();
});

/* drag over */
dropArea.addEventListener('dragover', e=>{
e.preventDefault();
dropArea.classList.add('dragover');
});

/* drag leave */
dropArea.addEventListener('dragleave', ()=>{
dropArea.classList.remove('dragover');
});

/* drop file */
dropArea.addEventListener('drop', e=>{
e.preventDefault();

dropArea.classList.remove('dragover');

let files = e.dataTransfer.files;

fileInput.files = files;

fileName.innerText = files[0].name;
});

/* pilih file manual */
fileInput.addEventListener('change', ()=>{
fileName.innerText = fileInput.files[0].name;
});

</script>