<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>DISC Expert System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="public/assets/fontawesome/css/all.min.css" rel="stylesheet">

<style>

/* RESET */
body {
    margin: 200;
    background: #f1f5f9;
    /* overflow: hidden; */
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(135deg, #000000, #434343);
    padding-top: 20px;
}

.sidebar a {
    color: #ffffff;
    display: block;
    padding: 12px 18px;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #334155;
    padding-left: 24px;
}

/* CONTENT */
.content-wrapper {
    margin-left: 250px;
     /* margin-right: -50px; */
    padding: 30px;
}

/* CARD */
.card {
    border-radius: 12px;
}

</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<body>
